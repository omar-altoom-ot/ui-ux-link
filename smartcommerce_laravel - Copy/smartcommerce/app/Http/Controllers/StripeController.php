<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderService;
use App\Services\StripeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StripeController extends Controller
{
    public function retry(Request $request, Order $order, StripeService $stripe)
    {
        abort_unless($order->user_id === $request->user()->id, 404);
        abort_unless($order->payment_method === 'card' && $order->payment_status === 'pending' && $order->status === 'new', 422);
        return redirect()->away($stripe->create($order));
    }

    public function webhook(Request $request, StripeService $stripe, OrderService $orders)
    {
        $secret = config('services.stripe.webhook_secret');
        abort_unless($secret, 503);
        $parts = explode(',', $request->header('Stripe-Signature', ''));
        $timestamp = null;
        $signatures = [];
        foreach ($parts as $part) {
            [$name, $value] = array_pad(explode('=', $part, 2), 2, '');
            if ($name === 't') $timestamp = $value;
            if ($name === 'v1') $signatures[] = $value;
        }
        abort_unless(ctype_digit((string) $timestamp) && abs(time() - (int) $timestamp) <= 300, 400);
        $expected = hash_hmac('sha256', $timestamp.'.'.$request->getContent(), $secret);
        abort_unless(collect($signatures)->contains(fn ($signature) => hash_equals($expected, $signature)), 400);
        $event = $request->json()->all();
        if (! in_array($event['type'] ?? '', ['checkout.session.completed', 'checkout.session.expired', 'checkout.session.async_payment_succeeded', 'checkout.session.async_payment_failed'], true)) {
            return response()->json(['received' => true]);
        }
        $session = $event['data']['object'] ?? [];
        DB::transaction(function () use ($session, $event, $stripe, $orders) {
            $order = Order::whereKey($session['client_reference_id'] ?? null)->lockForUpdate()->first();
            if (! $order) return;
            abort_unless($order->payment_method === 'card' && $order->stripe_session_id === ($session['id'] ?? null), 400);
            if ($order->payment_status !== 'pending') return;
            if (in_array($event['type'], ['checkout.session.expired', 'checkout.session.async_payment_failed'], true)) {
                $orders->cancel($order);
                $order->refresh()->update(['payment_status' => 'failed']);
                return;
            }
            if (($session['payment_status'] ?? '') !== 'paid') return;
            abort_unless(($session['amount_total'] ?? -1) === $stripe->amount($order)
                && ($session['currency'] ?? '') === strtolower($order->stripe_currency ?? $order->currency), 400);
            $order->update(['payment_status' => 'paid']);
        });
        return response()->json(['received' => true]);
    }
}
