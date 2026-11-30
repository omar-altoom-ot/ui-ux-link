<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $orders = $request->user()->orders()
            ->withCount('items')
            ->latest()
            ->limit(20)
            ->get();

        $updates = $orders->map(function ($order) {
            [$title, $description, $icon] = match ($order->status) {
                'new' => ['Order received', 'We received your order and will confirm it shortly.', 'receipt'],
                'preparing' => ['Your order is being prepared', 'The store is picking and packing your items.', 'box'],
                'out_for_delivery' => ['Your order is on the way', 'Your order has left the store.', 'truck'],
                'delivered' => ['Order delivered', 'Your order has arrived. Enjoy your shop!', 'check'],
                'cancelled' => ['Order cancelled', 'This order was cancelled and its items were returned to stock.', 'ban'],
                default => ['Order updated', 'There is an update on your order.', 'info'],
            };

            return [
                'order' => $order,
                'title' => $title,
                'description' => $description,
                'icon' => $icon,
                'date' => $order->updated_at,
            ];
        });

        return view('user.notifications', compact('updates'));
    }
}
