<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\SmartList;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class CommerceTest extends TestCase
{
    use RefreshDatabase;

    private function product(array $attributes = [])
    {
        return Product::create(array_merge([
            'name' => 'Rice 1kg', 'slug' => 'rice-'.uniqid(), 'price' => '1.25', 'stock' => 10,
        ], $attributes));
    }

    private function customer()
    {
        return User::factory()->create();
    }

    private function admin()
    {
        $admin = $this->customer();
        $admin->role = 'admin';
        $admin->save();

        return $admin;
    }

    private function checkoutData()
    {
        return [
            'email' => 'customer@example.com', 'phone' => '0790000000',
            'first_name' => 'Test', 'last_name' => 'Customer', 'address' => 'Street 1',
            'city' => 'Amman', 'payment_method' => 'cod',
        ];
    }

    public function test_customer_cannot_access_admin_or_register_as_admin(): void
    {
        $this->post('/register', [
            'name' => 'Customer', 'email' => 'new@example.com', 'password' => 'password123',
            'password_confirmation' => 'password123', 'role' => 'admin',
        ])->assertRedirect();
        $this->assertDatabaseHas('users', ['email' => 'new@example.com', 'role' => 'customer']);
        $this->get('/admin')->assertForbidden();
        $this->patch('/profile', ['name' => 'Updated', 'email' => 'new@example.com', 'role' => 'admin'])->assertRedirect();
        $this->assertDatabaseHas('users', ['name' => 'Updated', 'role' => 'customer']);
    }

    public function test_admin_login_rejects_customer_credentials(): void
    {
        User::factory()->create(['email' => 'customer@example.com']);
        $this->post('/admin/login', ['email' => 'customer@example.com', 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_catalog_filters_and_hides_inactive_products(): void
    {
        $category = Category::create(['name' => 'Dairy', 'slug' => 'dairy']);
        $this->product(['name' => 'Visible milk', 'category_id' => $category->id]);
        $hidden = $this->product(['name' => 'Hidden milk', 'is_active' => false]);
        $this->get('/browse?search=milk&category='.$category->id)->assertOk()->assertSee('Visible milk')->assertDontSee('Hidden milk');
        $this->get('/product/'.$hidden->id)->assertNotFound();
    }

    public function test_cart_merges_items_and_rejects_overstock_and_other_users_items(): void
    {
        $product = $this->product(['stock' => 3]);
        $user = $this->customer();
        $this->actingAs($user)->post('/cart/add', ['product_id' => $product->id, 'quantity' => 2])->assertRedirect();
        $this->post('/cart/add', ['product_id' => $product->id, 'quantity' => 1])->assertRedirect();
        $item = $user->cart->items()->first();
        $this->assertSame(3, $item->quantity);
        $this->post('/cart/add', ['product_id' => $product->id, 'quantity' => 1])->assertSessionHasErrors('cart');
        $this->actingAs($this->customer())->delete('/cart/remove/'.$item->id)->assertNotFound();
        $this->assertDatabaseHas('cart_items', ['id' => $item->id, 'quantity' => 3]);
    }

    public function test_checkout_uses_current_prices_and_preserves_snapshots(): void
    {
        $product = $this->product();
        $user = $this->customer();
        $this->actingAs($user)->post('/cart/add', ['product_id' => $product->id, 'quantity' => 2]);
        $product->update(['price' => '2.10']);
        $this->post('/checkout', [...$this->checkoutData(), 'total' => 0, 'payment_status' => 'paid'])->assertRedirect('/confirmation');
        $order = $user->orders()->firstOrFail();
        $this->assertSame('4.20', $order->total);
        $this->assertSame('pending', $order->payment_status);
        $this->assertSame(8, $product->fresh()->stock);
        $this->assertDatabaseCount('cart_items', 0);
        $product->update(['name' => 'Changed', 'price' => 99]);
        $product->delete();
        $item = $order->items()->first();
        $this->assertSame('Rice 1kg', $item->product_name);
        $this->assertSame('2.10', $item->unit_price);
        $this->assertNull($item->product_id);
        $this->get('/orders/'.$order->id)->assertOk()->assertSee('Rice 1kg')->assertSee('4.20');
        $this->getJson('/orders/'.$order->id)->assertOk()->assertJson(['status' => 'new', 'payment_status' => 'pending']);
        $this->get('/confirmation')->assertOk()->assertSee($order->order_number);
        $this->actingAs($this->customer())->get('/orders/'.$order->id)->assertNotFound();
    }

    public function test_checkout_rolls_back_when_stock_changes_and_rejects_card(): void
    {
        $product = $this->product();
        $user = $this->customer();
        $this->actingAs($user)->post('/cart/add', ['product_id' => $product->id, 'quantity' => 2]);
        $this->post('/checkout', [...$this->checkoutData(), 'payment_method' => 'card'])->assertSessionHasErrors('payment_method');
        $product->update(['stock' => 1]);
        $this->post('/checkout', $this->checkoutData())->assertSessionHasErrors('cart');
        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('cart_items', 1);
        $this->assertSame(1, $product->fresh()->stock);
    }

    public function test_order_cancellation_restores_stock_only_once(): void
    {
        $product = $this->product();
        $this->actingAs($this->customer())->post('/cart/add', ['product_id' => $product->id, 'quantity' => 2]);
        $this->post('/checkout', $this->checkoutData());
        $order = Order::first();
        $this->actingAs($this->admin())->patch('/admin/orders/'.$order->id, ['status' => 'cancelled'])->assertRedirect();
        $this->get('/admin/orders')->assertOk()->assertSee($order->order_number);
        $this->assertSame(10, $product->fresh()->stock);
        $this->patch('/admin/orders/'.$order->id, ['status' => 'cancelled'])->assertSessionHasErrors('status');
        $this->assertSame(10, $product->fresh()->stock);
    }

    public function test_wishlist_is_unique_and_owned_by_user(): void
    {
        $product = $this->product();
        $user = $this->customer();
        $this->actingAs($user)->post('/wishlist', ['product_id' => $product->id]);
        $this->post('/wishlist', ['product_id' => $product->id]);
        $this->assertDatabaseCount('wishlist_items', 1);
        $this->get('/wishlist')->assertOk()->assertSee($product->name);
        $id = $user->wishlistItems()->first()->id;
        $this->actingAs($this->customer())->delete('/wishlist/'.$id)->assertNotFound();
    }

    public function test_ai_cannot_introduce_unknown_products_and_guest_lists_are_private(): void
    {
        config(['services.gemini.key' => 'test-key', 'services.gemini.model' => 'test-model']);
        $product = $this->product();
        Http::preventStrayRequests();
        Http::fake(['generativelanguage.googleapis.com/*' => Http::response([
            'candidates' => [['content' => ['parts' => [['text' => json_encode([
                'question' => '', 'items' => [
                    ['product_id' => $product->id, 'name' => 'Rice', 'detail' => 'For dinner', 'quantity' => 2],
                    ['product_id' => 9999, 'name' => 'Invented', 'detail' => '', 'quantity' => 1],
                ],
            ])]]]]],
        ])]);
        $owner = $this->customer();
        $this->actingAs($owner)->post('/smart-list', ['prompt' => 'Rice for dinner', 'servings' => 4])->assertRedirect();
        $list = SmartList::firstOrFail();
        $this->get('/results/'.$list->id)->assertOk()->assertSee('Rice 1kg')->assertDontSee('Invented');
        $this->assertNull($list->items()->where('name', 'Invented')->first()->product_id);
        $this->actingAs($this->customer())->get('/results/'.$list->id)->assertNotFound();
        $this->actingAs($owner)->withSession(['smart_list_id' => $list->id])
            ->post('/smart-lists/'.$list->id.'/choose', ['items' => [['id' => $list->items()->first()->id, 'quantity' => 2]]])->assertRedirect('/cart');
        $this->assertDatabaseHas('cart_items', ['product_id' => $product->id, 'quantity' => 2]);
        $this->assertNotNull($list->fresh()->user_id);
    }

    public function test_ai_failure_does_not_create_a_list(): void
    {
        config(['services.gemini.key' => 'test-key', 'services.gemini.model' => 'test-model']);
        $this->product();
        Http::fake(['generativelanguage.googleapis.com/*' => Http::response([], 503)]);
        $this->actingAs($this->customer())->post('/smart-list', ['prompt' => 'Rice'])->assertSessionHasErrors('prompt');
        $this->assertDatabaseCount('smart_lists', 0);
    }

    public function test_recipe_question_is_shown_before_creating_results(): void
    {
        config(['services.gemini.key' => 'test-key', 'services.gemini.model' => 'test-model']);
        $this->product();
        Http::fake(['generativelanguage.googleapis.com/*' => Http::response([
            'candidates' => [['content' => ['parts' => [['text' => json_encode([
                'question' => 'How many people?', 'items' => [],
            ])]]]]],
        ])]);
        $this->actingAs($this->customer())->post('/smart-list', ['prompt' => 'Mansaf'])->assertRedirect('/')->assertSessionHas('question', 'How many people?');
        $this->get('/')->assertOk()->assertSee('How many people?')->assertSee('value="Mansaf"', false);
        $this->assertDatabaseCount('smart_lists', 0);
    }

    public function test_password_reset_requires_valid_token_and_changes_password(): void
    {
        $user = $this->customer();
        $token = Password::createToken($user);
        $this->get('/reset-password/'.$token.'?email='.urlencode($user->email))->assertOk();
        $data = ['email' => $user->email, 'token' => 'invalid', 'password' => 'new-password123', 'password_confirmation' => 'new-password123'];
        $this->post('/reset-password', $data)->assertSessionHasErrors('email');
        $this->post('/reset-password', [...$data, 'token' => $token])->assertRedirect('/login');
        $this->assertTrue(Hash::check('new-password123', $user->fresh()->password));
    }

    public function test_admin_views_render_with_real_records(): void
    {
        $this->product();
        $this->actingAs($this->admin());
        foreach (['/admin', '/admin/products', '/admin/categories', '/admin/orders', '/admin/customers', '/admin/profile'] as $url) {
            $this->get($url)->assertOk();
        }
    }
}
