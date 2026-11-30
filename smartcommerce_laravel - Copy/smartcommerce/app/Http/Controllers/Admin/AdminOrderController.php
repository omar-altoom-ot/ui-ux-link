<?php

namespace App\Http\Controllers\Admin;

use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;

class AdminOrderController extends AdminController
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:190'],
            'status' => ['nullable', 'in:new,preparing,out_for_delivery,delivered,cancelled'],
        ]);

        $orders = Order::with(['user'])->withCount('items')->latest();

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $orders->where(function ($query) use ($search) {
                $query->where('order_number', 'like', '%'.$search.'%')
                    ->orWhere('contact_email', 'like', '%'.$search.'%')
                    ->orWhere('phone', 'like', '%'.$search.'%')
                    ->orWhere('first_name', 'like', '%'.$search.'%')
                    ->orWhere('last_name', 'like', '%'.$search.'%');
            });
        }

        if ($request->filled('status')) {
            $orders->where('status', $request->status);
        }

        return $this->page('admin.orders.index', [
            'orders' => $orders->paginate(15)->withQueryString(),
            'statusCounts' => Order::query()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
        ]);
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.product']);

        return $this->page('admin.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order, OrderService $orders)
    {
        $data = $request->validate([
            'status' => ['required', 'in:preparing,out_for_delivery,delivered,cancelled'],
            'payment_status' => ['nullable', 'in:pending,paid,failed,refunded'],
        ]);

        $orders->transition($order, $data['status'], $data['payment_status'] ?? null);

        return response()->json($this->savedData('Order status updated.'));
    }
}
