<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\StoreSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PurchaseFlowTest extends TestCase
{
    use RefreshDatabase;

    private function customer(): User
    {
        return User::factory()->create();
    }

    private function admin(): User
    {
        $admin = User::factory()->create();
        $admin->role = 'admin';
        $admin->save();

        return $admin;
    }

    private function product(array $attributes = []): Product
    {
        return Product::create(array_merge([
            'name' => 'Flow rice', 'slug' => 'flow-rice-'.uniqid(),
            'price' => '2.50', 'stock' => 10,
        ], $attributes));
    }

    private function checkoutPayload(User $customer): array
    {
        return [
            'email' => $customer->email,
            'phone' => '0790000000',
            'first_name' => 'Flow',
            'last_name' => 'Customer',
            'address' => 'Street 1',
            'city' => 'Amman',
            'payment_method' => 'cod',
        ];
    }

    public function test_customer_can_complete_and_cancel_a_purchase(): void
    {
        $customer = $this->customer();
        $product = $this->product();

        $this->actingAs($customer)
            ->post('/cart/add', ['product_id' => $product->id, 'quantity' => 3])
            ->assertRedirect();

        $this->get('/cart')->assertOk()->assertSee($product->name);
        $this->get('/checkout')->assertOk()->assertSee($product->name);
        $this->post('/checkout', $this->checkoutPayload($customer))->assertRedirect('/confirmation');

        $order = $customer->orders()->firstOrFail();
        $this->assertSame('new', $order->status);
        $this->assertSame(7, $product->fresh()->stock);

        $this->get('/confirmation')->assertOk()->assertSee($order->order_number);
        $this->get('/orders/'.$order->id)->assertOk()->assertSee($order->order_number);

        $this->patch('/orders/'.$order->id.'/cancel')->assertRedirect();
        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame(10, $product->fresh()->stock);

        $this->patch('/orders/'.$order->id.'/cancel')->assertSessionHasErrors('status');
        $this->assertSame(10, $product->fresh()->stock);
    }

    public function test_failed_stripe_checkout_returns_to_the_saved_order(): void
    {
        config(['services.stripe.secret' => 'test', 'services.stripe.webhook_secret' => 'test']);
        \Illuminate\Support\Facades\Http::fake(['api.stripe.com/*' => \Illuminate\Support\Facades\Http::response([], 503)]);
        $customer = $this->customer();
        $product = $this->product();
        $this->actingAs($customer)->post('/cart/add', ['product_id' => $product->id, 'quantity' => 1]);

        $response = $this->from('/checkout')->post('/checkout', [
            ...$this->checkoutPayload($customer),
            'payment_method' => 'card',
        ]);

        $order = $customer->orders()->sole();
        $response->assertRedirect(route('orders.details', $order->id))->assertSessionHasErrors('payment_method');
        $this->get(route('orders.details', $order->id))->assertOk()->assertSee('Awaiting payment')
            ->assertSee('Continue payment')->assertDontSee('Delivery progress')->assertDontSee('Order received');
        $order->update(['payment_status' => 'paid']);
        $this->get(route('orders.details', $order->id))->assertOk()->assertSee('Delivery progress')
            ->assertDontSee('Continue payment');
    }

    public function test_customer_cannot_cancel_after_the_store_starts_preparing(): void
    {
        $customer = $this->customer();
        $product = $this->product();
        $this->actingAs($customer)->post('/cart/add', ['product_id' => $product->id, 'quantity' => 1]);
        $this->post('/checkout', $this->checkoutPayload($customer));
        $order = Order::firstOrFail();

        $this->actingAs($this->admin())->patch('/admin/orders/'.$order->id, ['status' => 'preparing'])->assertRedirect();

        $this->actingAs($customer)->patch('/orders/'.$order->id.'/cancel')->assertSessionHasErrors('order');
        $this->assertSame('preparing', $order->fresh()->status);
        $this->assertSame(9, $product->fresh()->stock);
    }

    public function test_admin_progresses_an_order_to_delivery_and_payment_is_marked_paid(): void
    {
        $customer = $this->customer();
        $product = $this->product();
        $this->actingAs($customer)->post('/cart/add', ['product_id' => $product->id, 'quantity' => 2]);
        $this->post('/checkout', $this->checkoutPayload($customer));
        $order = Order::firstOrFail();

        $admin = $this->admin();
        $this->actingAs($admin);

        $this->patch('/admin/orders/'.$order->id, ['status' => 'preparing'])->assertRedirect();
        $this->patch('/admin/orders/'.$order->id, ['status' => 'out_for_delivery'])->assertRedirect();
        $this->patch('/admin/orders/'.$order->id, ['status' => 'delivered'])->assertRedirect();

        $order->refresh();
        $this->assertSame('delivered', $order->status);
        $this->assertSame('paid', $order->payment_status);

        $this->patch('/admin/orders/'.$order->id, ['status' => 'cancelled'])->assertSessionHasErrors('status');
        $this->assertSame('delivered', $order->fresh()->status);

        $this->actingAs($customer)->get('/orders/'.$order->id)->assertOk()->assertSee('Delivered');
        $this->getJson('/orders/'.$order->id)->assertOk()->assertJson(['status' => 'delivered', 'payment_status' => 'paid']);
    }

    public function test_cancelling_a_paid_order_cannot_leave_it_marked_as_paid(): void
    {
        $customer = $this->customer();
        $product = $this->product();
        $this->actingAs($customer)->post('/cart/add', ['product_id' => $product->id, 'quantity' => 1]);
        $this->post('/checkout', $this->checkoutPayload($customer));
        $order = Order::firstOrFail();
        $order->update(['payment_status' => 'paid']);

        $this->actingAs($this->admin())->patch('/admin/orders/'.$order->id, [
            'status' => 'cancelled',
            'payment_status' => 'paid',
        ])->assertRedirect();

        $order->refresh();
        $this->assertSame('cancelled', $order->status);
        $this->assertSame('refunded', $order->payment_status);
        $this->assertSame(10, $product->fresh()->stock);
    }

    public function test_admin_can_move_a_new_order_straight_to_cancelled_once(): void
    {
        $customer = $this->customer();
        $product = $this->product();
        $this->actingAs($customer)->post('/cart/add', ['product_id' => $product->id, 'quantity' => 4]);
        $this->post('/checkout', $this->checkoutPayload($customer));
        $order = Order::firstOrFail();

        $admin = $this->admin();
        $this->actingAs($admin)->patch('/admin/orders/'.$order->id, ['status' => 'cancelled'])->assertRedirect();
        $this->assertSame(10, $product->fresh()->stock);

        $this->patch('/admin/orders/'.$order->id, ['status' => 'cancelled'])->assertSessionHasErrors('status');
        $this->assertSame(10, $product->fresh()->stock);
    }

    public function test_store_tax_and_delivery_settings_are_applied_at_checkout(): void
    {
        StoreSetting::putMany([
            'tax_rate' => '10',
            'delivery_fee' => '2.50',
            'free_delivery_threshold' => '100',
        ]);

        $customer = $this->customer();
        $product = $this->product(['price' => '10.00']);
        $this->actingAs($customer)->post('/cart/add', ['product_id' => $product->id, 'quantity' => 2]);

        $this->get('/checkout')->assertOk()->assertViewHas('totals', function (array $totals) {
            return $totals['subtotal'] === 2000
                && $totals['tax'] === 200
                && $totals['delivery'] === 250
                && $totals['total'] === 2450;
        });

        $this->post('/checkout', $this->checkoutPayload($customer))->assertRedirect('/confirmation');
        $order = Order::firstOrFail();
        $this->assertSame('20.00', $order->subtotal);
        $this->assertSame('2.00', $order->tax_amount);
        $this->assertSame('2.50', $order->delivery_fee);
        $this->assertSame('24.50', $order->total);
    }

    public function test_free_delivery_threshold_removes_the_delivery_charge(): void
    {
        StoreSetting::putMany([
            'tax_rate' => '0',
            'delivery_fee' => '2.50',
            'free_delivery_threshold' => '20',
        ]);

        $customer = $this->customer();
        $product = $this->product(['price' => '10.00']);
        $this->actingAs($customer)->post('/cart/add', ['product_id' => $product->id, 'quantity' => 2]);

        $this->get('/checkout')->assertOk()->assertViewHas('totals', function (array $totals) {
            return $totals['subtotal'] === 2000
                && $totals['delivery'] === 0
                && $totals['total'] === 2000;
        });
    }

    public function test_inactive_or_out_of_stock_products_cannot_be_purchased(): void
    {
        $customer = $this->customer();
        $inactive = $this->product(['name' => 'Hidden flow item', 'is_active' => false]);
        $empty = $this->product(['name' => 'Empty flow item', 'stock' => 0]);

        $this->actingAs($customer)->post('/cart/add', ['product_id' => $inactive->id, 'quantity' => 1])->assertSessionHasErrors('cart');
        $this->actingAs($customer)->post('/cart/add', ['product_id' => $empty->id, 'quantity' => 1])->assertSessionHasErrors('cart');
        $this->actingAs($customer)->post('/wishlist', ['product_id' => $inactive->id])->assertNotFound();

        $this->get('/product/'.$inactive->id)->assertNotFound();
        $this->get('/product/'.$empty->id)->assertOk();
    }
}
