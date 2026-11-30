<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class StripeService
{
    public function syncPayment(Order $order): void
    {
        if ($order->payment_method !== 'card' || $order->payment_status !== 'pending' || ! $order->stripe_session_id) {
            return;
        }

        try {
            $session = Http::withToken(config('services.stripe.secret'))->timeout(10)
                ->get('https://api.stripe.com/v1/checkout/sessions/'.rawurlencode($order->stripe_session_id))
                ->throw()->json();
        } catch (\Illuminate\Http\Client\HttpClientException $exception) {
            logger()->warning('Unable to refresh Stripe payment.', ['order_id' => $order->id]);
            return;
        }

        if (($session['payment_status'] ?? null) !== 'paid'
            || (string) ($session['client_reference_id'] ?? '') !== (string) $order->id
            || ($session['amount_total'] ?? null) !== $this->amount($order)
            || ($session['currency'] ?? '') !== strtolower($order->stripe_currency ?? $order->currency)) {
            return;
        }

        Order::whereKey($order->id)->where('payment_status', 'pending')
            ->where('stripe_session_id', $order->stripe_session_id)->where('status', '!=', 'cancelled')
            ->update(['payment_status' => 'paid']);
        $order->refresh()->load('items');
    }

    public function amount(Order $order): int
    {
        if ($order->stripe_amount !== null) {
            return (int) $order->stripe_amount;
        }
        // Store amounts have two decimal places. JOD uses three at Stripe.
        $factor = match (strtoupper($order->currency)) {
            'JOD', 'BHD', 'KWD', 'OMR', 'TND' => 1000,
            'JPY', 'KRW', 'VND', 'CLP', 'XAF', 'XOF', 'XPF', 'RWF', 'UGX', 'VUV', 'PYG', 'GNF', 'KMF', 'DJF', 'BIF' => 1,
            default => 100,
        };
        return (int) round((float) $order->total * $factor);
    }

    public function create(Order $order): string
    {
        try {
            if ($order->stripe_session_id) {
                $session = Http::withToken(config('services.stripe.secret'))->timeout(20)
                    ->get('https://api.stripe.com/v1/checkout/sessions/'.rawurlencode($order->stripe_session_id))
                    ->throw()->json();

                if ($session['status'] === 'open' && ! empty($session['url'])) {
                    return $session['url'];
                }

                throw ValidationException::withMessages(['payment_method' => $session['status'] === 'complete'
                    ? 'Checkout is complete. Refresh this page to check payment confirmation.'
                    : 'This payment session has expired. Refresh this page to check your order status.']);
            }

            if ($order->stripe_amount === null) {
                $order->stripe_amount = strtoupper($order->currency) === 'JOD'
                    ? (int) round((float) $order->total / (float) config('services.stripe.jod_per_usd') * 100)
                    : $this->amount($order);
                $order->stripe_currency = strtoupper($order->currency) === 'JOD' ? 'USD' : strtoupper($order->currency);
                $order->save();
            }

            $session = Http::withToken(config('services.stripe.secret'))
                ->asForm()->timeout(20)->withHeaders(['Idempotency-Key' => 'checkout-usd-'.$order->id])
                ->post('https://api.stripe.com/v1/checkout/sessions', [
                    'mode' => 'payment',
                    'client_reference_id' => (string) $order->id,
                    'customer_email' => $order->contact_email,
                    'success_url' => route('orders.details', $order->id),
                    'cancel_url' => route('orders.details', $order->id),
                    'line_items' => [[
                        'quantity' => 1,
                        'price_data' => [
                            'currency' => strtolower($order->stripe_currency),
                            'unit_amount' => $this->amount($order),
                            'product_data' => ['name' => 'Order '.$order->order_number],
                        ],
                    ]],
                ])->throw()->json();
            $order->stripe_session_id = $session['id'];
            $order->save();
            return $session['url'];
        } catch (ValidationException $exception) {
            throw $exception;
        } catch (\Throwable $exception) {
            if ($exception instanceof \Illuminate\Http\Client\RequestException
                && $exception->response->json('error.param') === 'line_items[0][price_data][currency]') {
                throw ValidationException::withMessages([
                    'payment_method' => 'Stripe rejected the order currency ('.strtoupper($order->currency).'). Please contact the store to configure a supported payment currency.',
                ]);
            }

            logger()->warning('Unable to start Stripe Checkout.', [
                'order_id' => $order->id,
                'exception_type' => $exception::class,
                'stripe_error_code' => $exception instanceof \Illuminate\Http\Client\RequestException
                    ? $exception->response->json('error.code') : null,
                'http_status' => $exception instanceof \Illuminate\Http\Client\RequestException
                    ? $exception->response->status() : null,
                'stripe_error_type' => $exception instanceof \Illuminate\Http\Client\RequestException
                    ? $exception->response->json('error.type') : null,
                'stripe_error_param' => $exception instanceof \Illuminate\Http\Client\RequestException
                    ? $exception->response->json('error.param') : null,
            ]);
            throw ValidationException::withMessages(['payment_method' => 'Unable to open Stripe Checkout. Your order is saved. Select Continue payment to try again.']);
        }
    }
}
