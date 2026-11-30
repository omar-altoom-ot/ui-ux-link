<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $stats = [
            'orders' => $user->orders()->count(),
            'active_orders' => $user->orders()->whereIn('status', ['new', 'preparing', 'out_for_delivery'])->count(),
            'wishlist' => $user->wishlistItems()->count(),
            'lists' => $user->smartLists()->count(),
        ];

        $recentOrders = $user->orders()->withCount('items')->latest()->limit(3)->get();
        $wishlistPreview = $user->wishlistItems()->with('product.category')->latest()->limit(4)->get();

        return view('user.dashboard', compact('stats', 'recentOrders', 'wishlistPreview'));
    }

    public function history(Request $request)
    {
        return view('user.history', [
            'history' => $request->user()->smartLists()->withCount('items')->latest()->paginate(12),
        ]);
    }
}
