<?php

namespace App\Http\Controllers\Admin;

use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;

class AdminActivityController extends AdminController
{
    public function index()
    {
        return $this->page('admin.notifications', [
            'newOrders' => Order::with('user')->where('status', 'new')->latest()->limit(8)->get(),
            'pendingReviews' => Review::with(['product', 'user'])->where('is_approved', false)->latest()->limit(8)->get(),
            'unreadMessages' => ContactMessage::where('is_read', false)->latest()->limit(8)->get(),
            'lowStock' => Product::with('category')->where('is_active', true)->where('stock', '<=', 5)->orderBy('stock')->limit(8)->get(),
        ]);
    }
}
