<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class ShareStorefrontData
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $wishlistIds = $user ? $user->wishlistItems()->pluck('product_id')->all() : [];
        $cartQuantity = $user
            ? (int) ($user->cart()->withSum('items as quantity_sum', 'quantity')->first()?->quantity_sum ?? 0)
            : 0;

        View::share([
            'cartCount' => $cartQuantity,
            'wishlistCount' => count($wishlistIds),
            'wishlistProductIds' => $wishlistIds,
        ]);

        return $next($request);
    }
}
