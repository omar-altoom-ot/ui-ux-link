<?php

namespace App\Http\Controllers\Admin;

use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Support\Carbon;

class AdminDashboardController extends AdminController
{
    public function index()
    {
        $paidOrders = Order::query()->where('payment_status', 'paid');
        $sales = (float) (clone $paidOrders)->sum('total');
        $paidCount = (clone $paidOrders)->count();

        $start = now()->subDays(6)->startOfDay();
        $weekOrders = Order::query()
            ->where('created_at', '>=', $start)
            ->get(['created_at', 'total', 'payment_status', 'status']);

        $chart = collect(range(6, 0))->map(function (int $daysAgo) use ($weekOrders) {
            $date = now()->subDays($daysAgo)->startOfDay();
            $dayOrders = $weekOrders->filter(fn ($order) => $order->created_at?->isSameDay($date));

            return [
                'label' => $date->format('D'),
                'date' => $date->format('M j'),
                'orders' => $dayOrders->count(),
                'revenue' => (float) $dayOrders->where('payment_status', 'paid')->sum('total'),
            ];
        });

        $maxRevenue = max(1, (float) $chart->max('revenue'));

        return $this->page('admin.index', [
            'orderCount' => Order::count(),
            'newOrderCount' => Order::where('status', 'new')->count(),
            'sales' => $sales,
            'averageOrder' => $paidCount > 0 ? $sales / $paidCount : 0,
            'customerCount' => User::where('role', 'customer')->count(),
            'lowStock' => Product::with('category')->where('is_active', true)->where('stock', '<=', 5)->orderBy('stock')->limit(6)->get(),
            'lowStockCount' => Product::where('is_active', true)->where('stock', '<=', 5)->count(),
            'pendingReviewCount' => Review::where('is_approved', false)->count(),
            'unreadMessageCount' => ContactMessage::where('is_read', false)->count(),
            'recentOrders' => Order::with('user')->withCount('items')->latest()->limit(6)->get(),
            'pendingReviews' => Review::with(['product', 'user'])->where('is_approved', false)->latest()->limit(4)->get(),
            'messages' => ContactMessage::where('is_read', false)->latest()->limit(4)->get(),
            'topProducts' => OrderItem::query()
                ->selectRaw('product_name, sum(quantity) as sold, sum(line_total) as revenue')
                ->groupBy('product_name')
                ->orderByDesc('sold')
                ->limit(5)
                ->get(),
            'chart' => $chart,
            'maxRevenue' => $maxRevenue,
        ]);
    }
}
