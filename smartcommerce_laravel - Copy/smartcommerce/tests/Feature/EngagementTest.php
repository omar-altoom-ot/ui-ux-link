<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EngagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $admin = User::factory()->create();
        $admin->role = 'admin';
        $admin->save();

        return $admin;
    }

    private function customer(): User
    {
        return User::factory()->create();
    }

    private function product(array $attributes = []): Product
    {
        return Product::create(array_merge([
            'name' => 'Olive oil',
            'slug' => 'olive-oil-'.uniqid(),
            'price' => '5.50',
            'stock' => 10,
        ], $attributes));
    }

    public function test_public_storefront_pages_render_with_demo_catalogue(): void
    {
        $this->seed(DemoSeeder::class);

        $category = Category::firstOrFail();
        $product = Product::where('is_active', true)->firstOrFail();

        $pages = [
            '/',
            '/browse',
            '/browse?search=rice&sort=price_asc',
            '/categories',
            '/category/'.$category->slug,
            '/products?sort=name',
            '/product/'.$product->id,
            '/recommendations',
            '/contact',
            '/privacy',
            '/terms',
        ];

        foreach ($pages as $url) {
            $this->get($url)->assertOk();
        }

        $this->get('/product/999999')->assertNotFound();
        $this->get('/results')->assertRedirect('/');
    }

    public function test_customer_account_pages_render_for_the_signed_in_shopper(): void
    {
        $this->seed(DemoSeeder::class);
        $shopper = User::where('email', 'demo.customer@example.test')->firstOrFail();
        $order = $shopper->orders()->firstOrFail();

        $customer = $this->customer();
        $this->actingAs($customer);

        foreach (['/dashboard', '/orders', '/wishlist', '/notifications', '/history', '/profile', '/cart'] as $url) {
            $this->get($url)->assertOk();
        }

        $this->get('/checkout')->assertRedirect('/cart');
        $this->get('/confirmation')->assertRedirect('/orders');

        $this->actingAs($shopper)->get('/orders/'.$order->id)->assertOk()->assertSee($order->order_number);
    }

    public function test_guest_account_pages_redirect_to_login(): void
    {
        foreach (['/dashboard', '/orders', '/wishlist', '/history', '/profile', '/notifications', '/cart', '/checkout'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
    }

    public function test_contact_message_is_stored_and_managed_by_an_admin(): void
    {
        $payload = [
            'name' => 'Salma Q',
            'email' => 'salma@example.test',
            'subject' => 'Delivery question',
            'message' => 'Can you deliver to the fifth circle on Saturday morning?',
        ];

        $this->post('/contact', $payload)->assertRedirect()->assertSessionHas('success');
        $this->assertDatabaseHas('contact_messages', [
            'email' => 'salma@example.test',
            'is_read' => false,
        ]);

        $this->post('/contact', [...$payload, 'message' => 'short'])->assertSessionHasErrors('message');

        $message = ContactMessage::firstOrFail();
        $admin = $this->admin();

        $this->actingAs($admin)->get('/admin/messages')->assertOk()->assertSee('Delivery question');
        $this->patch('/admin/messages/'.$message->id.'/toggle')->assertRedirect();
        $this->assertTrue($message->fresh()->is_read);

        $this->delete('/admin/messages/'.$message->id)->assertRedirect();
        $this->assertDatabaseMissing('contact_messages', ['id' => $message->id]);
    }

    public function test_review_submission_is_pending_until_approved(): void
    {
        $product = $this->product();
        $customer = $this->customer();

        $this->actingAs($customer)->post('/products/'.$product->id.'/reviews', [
            'rating' => 5,
            'title' => 'Great olive oil',
            'body' => 'A really lovely everyday oil for cooking and salads.',
        ])->assertRedirect()->assertSessionHas('success');

        $review = Review::firstOrFail();
        $this->assertFalse($review->is_approved);
        $this->get('/product/'.$product->id)->assertOk()->assertDontSee('class="review-card"', false);

        $this->actingAs($customer)->post('/products/'.$product->id.'/reviews', [
            'rating' => 4,
            'title' => 'Updated title',
            'body' => 'Changing my review after using the bottle for a week.',
        ])->assertRedirect();

        $this->assertDatabaseCount('reviews', 1);
        $this->assertSame(4, $review->fresh()->rating);

        $this->actingAs($this->admin())->patch('/admin/reviews/'.$review->id.'/toggle')->assertRedirect();

        $this->assertTrue($review->fresh()->is_approved);
        $this->get('/product/'.$product->id)->assertOk()->assertSee('class="review-card"', false)->assertSee('Updated title');
        $this->get('/admin/reviews?status=approved')->assertOk()->assertSee('Updated title');
    }

    public function test_admin_can_update_store_settings_and_the_storefront_reflects_them(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get('/admin/settings')->assertOk();

        $payload = [
            'name' => 'Green Basket',
            'tagline' => 'A calmer weekly shop.',
            'email' => 'hello@greenbasket.test',
            'phone' => '+962 7 9000 0000',
            'address' => 'Rainbow Street, Amman',
            'support_hours' => 'Every day, 8:00 - 20:00',
            'announcement' => 'Free delivery in Amman this week.',
            'currency' => 'USD',
            'tax_rate' => '5',
            'delivery_fee' => '2.50',
            'free_delivery_threshold' => '30',
            'order_prefix' => 'GB',
        ];

        $this->patch('/admin/settings', $payload)->assertRedirect()->assertSessionHas('success');

        $this->assertDatabaseHas('store_settings', ['key' => 'name', 'value' => 'Green Basket']);
        $this->assertDatabaseHas('store_settings', ['key' => 'currency', 'value' => 'USD']);

        $this->get('/')->assertOk()->assertSee('Green Basket')->assertSee('Free delivery in Amman this week.');
        $this->get('/admin/settings')->assertOk()->assertSee('Green Basket');
    }

    public function test_admin_can_create_update_and_delete_products_and_categories(): void
    {
        $admin = $this->admin();
        $category = Category::create(['name' => 'Pantry', 'slug' => 'pantry']);

        $this->actingAs($admin)->post('/admin/products', [
            'name' => 'Steel cut oats',
            'category_id' => $category->id,
            'price' => '7.50',
            'stock' => 12,
            'detail' => 'Whole grain oats for a slow breakfast.',
            'is_active' => '1',
            'is_featured' => '1',
        ])->assertRedirect('/admin/products')->assertSessionHas('success');

        $product = Product::where('name', 'Steel cut oats')->firstOrFail();
        $this->assertSame('7.50', $product->price);
        $this->assertTrue($product->is_featured);

        $this->get('/admin/products/'.$product->id.'/edit')->assertOk()->assertSee('Steel cut oats');

        $this->patch('/admin/products/'.$product->id, [
            'name' => 'Organic steel cut oats',
            'category_id' => $category->id,
            'price' => '8.25',
            'stock' => 4,
            'is_active' => '1',
            'is_featured' => '0',
        ])->assertRedirect('/admin/products');

        $product->refresh();
        $this->assertSame('Organic steel cut oats', $product->name);
        $this->assertSame('8.25', $product->price);
        $this->assertSame(4, $product->stock);
        $this->assertFalse($product->is_featured);

        $this->delete('/admin/products/'.$product->id)->assertRedirect('/admin/products');
        $this->assertDatabaseMissing('products', ['id' => $product->id]);

        $this->post('/admin/categories', [
            'name' => 'Frozen goods',
            'description' => 'Freezer favourites.',
        ])->assertRedirect()->assertSessionHas('success');

        $created = Category::where('name', 'Frozen goods')->firstOrFail();
        $this->assertSame('frozen-goods', $created->slug);

        $this->patch('/admin/categories/'.$created->id, [
            'name' => 'Frozen pantry',
            'description' => 'Updated freezer section.',
        ])->assertRedirect('/admin/categories');

        $this->assertSame('frozen-pantry', $created->fresh()->slug);
        $this->delete('/admin/categories/'.$created->id)->assertRedirect();
        $this->assertDatabaseMissing('categories', ['id' => $created->id]);
    }

    public function test_all_admin_pages_render_with_demo_records(): void
    {
        $this->seed(DemoSeeder::class);

        $admin = User::where('email', 'demo.admin@example.test')->firstOrFail();
        $product = Product::firstOrFail();
        $category = Category::firstOrFail();
        $order = Order::firstOrFail();
        $customer = User::where('email', 'demo.customer@example.test')->firstOrFail();
        $review = Review::firstOrFail();

        ContactMessage::create([
            'name' => 'Preview customer',
            'email' => 'preview@example.test',
            'subject' => 'Preview message',
            'message' => 'A message so the admin inbox has a real row to render.',
        ]);

        $this->actingAs($admin);

        $pages = [
            '/admin',
            '/admin/products',
            '/admin/products?status=active&search=rice',
            '/admin/products/create',
            '/admin/products/'.$product->id.'/edit',
            '/admin/categories',
            '/admin/categories/'.$category->id.'/edit',
            '/admin/orders',
            '/admin/orders?status=new',
            '/admin/orders/'.$order->id,
            '/admin/customers',
            '/admin/customers?search=demo',
            '/admin/customers/'.$customer->id,
            '/admin/reviews',
            '/admin/reviews?status=pending',
            '/admin/messages',
            '/admin/messages?status=unread',
            '/admin/settings',
            '/admin/notifications',
            '/admin/profile',
        ];

        foreach ($pages as $url) {
            $this->get($url)->assertOk();
        }

        $this->patch('/admin/reviews/'.$review->id.'/toggle')->assertRedirect();
    }

    public function test_non_admin_cannot_reach_admin_screens_or_mutate_settings(): void
    {
        $customer = $this->customer();

        $this->actingAs($customer)->get('/admin/settings')->assertForbidden();
        $this->actingAs($customer)->patch('/admin/settings', ['name' => 'Hijacked'])->assertForbidden();
        $this->actingAs($customer)->get('/admin/products/create')->assertForbidden();
    }
}
