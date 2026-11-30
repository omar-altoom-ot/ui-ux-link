<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    /**
     * @var array<string, array<int, string>>
     */
    public const TRANSITIONS = [
        'new' => ['preparing', 'cancelled'],
        'preparing' => ['out_for_delivery', 'delivered', 'cancelled'],
        'out_for_delivery' => ['delivered'],
        'delivered' => [],
        'cancelled' => [],
    ];

    /**
     * Apply an admin status transition with stock restoration on cancellation.
     */
    public function transition(Order $order, string $status, ?string $paymentStatus = null): Order
    {
        return DB::transaction(function () use ($order, $status, $paymentStatus) {
            $locked = Order::query()->lockForUpdate()->findOrFail($order->id);

            if ($locked->payment_method === 'card' && ($locked->payment_status !== 'paid' || $status === 'cancelled' || $paymentStatus)) {
                throw ValidationException::withMessages(['status' => 'Card orders require confirmed payment. Manage refunds in Stripe.']);
            }

            if (! in_array($status, self::TRANSITIONS[$locked->status] ?? [], true)) {
                throw ValidationException::withMessages(['status' => 'This order status change is not allowed.']);
            }

            if ($status === 'cancelled') {
                $this->restoreStock($locked);
                if ($locked->payment_status === 'paid') {
                    $locked->payment_status = 'refunded';
                }
            }

            $locked->status = $status;

            if ($status === 'delivered' && $locked->payment_method === 'cod') {
                $locked->payment_status = 'paid';
            }

            if ($paymentStatus) {
                $locked->payment_status = $paymentStatus;
            }

            // A cancelled order can never remain marked as paid.
            if ($status === 'cancelled' && $locked->payment_status === 'paid') {
                $locked->payment_status = 'refunded';
            }

            $locked->save();

            return $locked;
        });
    }

    /**
     * Cancel an order once and restore its stock exactly once.
     */
    public function cancel(Order $order, bool $customerInitiated = false): Order
    {
        return DB::transaction(function () use ($order, $customerInitiated) {
            $locked = Order::query()->lockForUpdate()->findOrFail($order->id);

            if ($locked->status === 'cancelled') {
                throw ValidationException::withMessages(['status' => 'This order is already cancelled.']);
            }

            if ($customerInitiated && $locked->status !== 'new') {
                throw ValidationException::withMessages(['order' => 'This order can no longer be cancelled online. Please contact the store.']);
            }

            if ($customerInitiated && $locked->payment_method === 'card') {
                throw ValidationException::withMessages(['order' => 'Contact the store to cancel a card order. Unpaid payment sessions expire automatically.']);
            }

            $this->restoreStock($locked);

            $locked->status = 'cancelled';
            if ($locked->payment_status === 'paid') {
                $locked->payment_status = 'refunded';
            }
            $locked->save();

            return $locked;
        });
    }

    private function restoreStock(Order $order): void
    {
        foreach ($order->items()->orderBy('product_id')->get() as $item) {
            if ($item->product_id) {
                Product::whereKey($item->product_id)->increment('stock', $item->quantity);
            }
        }
    }
}
