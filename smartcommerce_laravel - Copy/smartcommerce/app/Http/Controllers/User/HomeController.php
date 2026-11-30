<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Services\GeminiService;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(GeminiService $gemini)
    {
        $rated = fn ($query) => $query
            ->with('category')
            ->withAvg(['reviews as approved_reviews_avg_rating' => fn ($q) => $q->where('is_approved', true)], 'rating')
            ->withCount(['reviews as approved_reviews_count' => fn ($q) => $q->where('is_approved', true)]);

        $featured = $rated(Product::query()->active()->inStock()->where('is_featured', true))
            ->latest('id')
            ->limit(8)
            ->get();

        if ($featured->isEmpty()) {
            $featured = $rated(Product::query()->active()->inStock())->latest('id')->limit(8)->get();
        }

        $newArrivals = $rated(Product::query()->active()->inStock())->latest('id')->limit(4)->get();

        $categories = Category::query()
            ->withCount(['products as active_products_count' => fn ($query) => $query->where('is_active', true)])
            ->whereHas('activeProducts')
            ->orderBy('name')
            ->get();

        $stats = [
            'products' => Product::query()->active()->count(),
            'categories' => $categories->count(),
            'orders' => Order::query()->where('payment_status', 'paid')->count(),
        ];

        return view('user.index', [
            'featured' => $featured,
            'newArrivals' => $newArrivals,
            'categories' => $categories,
            'stats' => $stats,
            'aiConfigured' => $gemini->isConfigured(),
        ]);
    }

    public function recommendations(Request $request)
    {
        $recommendations = Product::with('category')
            ->withAvg(['reviews as approved_reviews_avg_rating' => fn ($q) => $q->where('is_approved', true)], 'rating')
            ->withCount(['reviews as approved_reviews_count' => fn ($q) => $q->where('is_approved', true)])
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->latest('id')
            ->paginate(12);

        return view('user.recommendations', [
            'recommendations' => $recommendations,
            'categories' => Category::has('products')->orderBy('name')->get(),
        ]);
    }
}
