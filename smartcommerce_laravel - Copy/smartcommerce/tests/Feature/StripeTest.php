<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Services\StripeService;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class StripeTest extends TestCase
{
    public function test_checkout_sends_server_total_and_idempotency_key(): void
    {
        config(['services.stripe.secret' => 'sk_test_fake']);
        Http::fake(['api.stripe.com/*' => Http::response(['id' => 'cs_test', 'url' => 'https://checkout.stripe.com/test'])]);
        $order = \Mockery::mock(Order::class)->makePartial();
        $order->forceFill([
            'id' => 42, 'order_number' => 'SC-42', 'total' => '12.34',
            'currency' => 'JOD', 'contact_email' => 'test@example.test', 'created_at' => now(),
        ]);
        $order->shouldReceive('save')->twice()->andReturn(true);
        $this->assertSame('https://checkout.stripe.com/test', app(StripeService::class)->create($order));
        Http::assertSent(fn ($request) => $request['line_items'][0]['price_data']['unit_amount'] === 1740
            && $request['line_items'][0]['price_data']['currency'] === 'usd'
            && $request->hasHeader('Idempotency-Key', 'checkout-usd-42'));
        $this->assertSame('cs_test', $order->stripe_session_id);
    }

    public function test_webhook_rejects_invalid_signature(): void
    {
        config(['services.stripe.webhook_secret' => 'whsec_test']);
        $this->postJson('/stripe/webhook', ['type' => 'checkout.session.completed'])
            ->assertStatus(400);
    }
}
