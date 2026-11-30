<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;

class AdminCustomerController extends AdminController
{
    public function index(Request $request)
    {
        $request->validate(['search' => ['nullable', 'string', 'max:190']]);

        $customers = User::query()
            ->where('role', 'customer')
            ->withCount('orders')
            ->withSum(['orders as paid_total' => fn ($query) => $query->where('payment_status', 'paid')], 'total')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->toString();
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%')
                        ->orWhere('phone', 'like', '%'.$search.'%');
                });
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return $this->page('admin.customers.index', compact('customers'));
    }

    public function show(User $customer)
    {
        abort_unless($customer->role === 'customer', 404);

        $customer->loadCount(['orders', 'wishlistItems', 'reviews']);
        $orders = $customer->orders()->withCount('items')->latest()->paginate(10);
        $spent = (float) $customer->orders()->where('payment_status', 'paid')->sum('total');

        return $this->page('admin.customers.show', compact('customer', 'orders', 'spent'));
    }
}
