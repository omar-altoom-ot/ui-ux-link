<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:180'],
            'category' => ['nullable', 'integer', 'exists:categories,id'],
            'max_price' => ['nullable', 'numeric', 'min:0'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'sort' => ['nullable', 'in:latest,price_asc,price_desc,name,popular'],
            'in_stock' => ['nullable', 'boolean'],
        ]);

        $products = Product::with('category')
            ->withAvg(['reviews as approved_reviews_avg_rating' => fn ($q) => $q->where('is_approved', true)], 'rating')
            ->withCount(['reviews as approved_reviews_count' => fn ($q) => $q->where('is_approved', true)])
            ->where('is_active', true);

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $products->where(function ($query) use ($search) {
                $query->where('name', 'like', '%'.$search.'%')
                    ->orWhere('detail', 'like', '%'.$search.'%');
            });
        }
        if ($request->filled('category')) {
            $products->where('category_id', $request->integer('category'));
        }
        if ($request->filled('max_price')) {
            $products->where('price', '<=', $request->input('max_price'));
        }
        if ($request->filled('min_price')) {
            $products->where('price', '>=', $request->input('min_price'));
        }
        if ($request->boolean('in_stock')) {
            $products->where('stock', '>', 0);
        }

        match ($request->input('sort', 'latest')) {
            'price_asc' => $products->orderBy('price')->orderBy('id'),
            'price_desc' => $products->orderByDesc('price')->orderBy('id'),
            'name' => $products->orderBy('name')->orderBy('id'),
            'popular' => $products->withCount('orderItems')->orderByDesc('order_items_count')->orderByDesc('id'),
            default => $products->orderByDesc('id'),
        };

        $activeCategory = $request->filled('category')
            ? Category::find($request->integer('category'))
            : null;

        return view('user.browse', [
            'categories' => Category::withCount(['products' => fn ($query) => $query->where('is_active', true)])->orderBy('name')->get(),
            'products' => $products->paginate(12)->withQueryString(),
            'activeCategory' => $activeCategory,
        ]);
    }

    public function category(Request $request, Category $category)
    {
        $request->merge(['category' => $category->id]);

        return $this->index($request)->with('activeCategory', $category);
    }

    public function search(Request $request)
    {
        return $this->index($request);
    }

    public function show(Request $request, $id)
    {
        $product = Product::with('category')
            ->where('is_active', true)
            ->findOrFail($id);

        $reviews = $product->approvedReviews()
            ->with('user')
            ->latest()
            ->limit(8)
            ->get();

        $ownReview = $request->user()
            ? $product->reviews()->where('user_id', $request->user()->id)->first()
            : null;

        $related = Product::with('category')
            ->withAvg(['reviews as approved_reviews_avg_rating' => fn ($q) => $q->where('is_approved', true)], 'rating')
            ->withCount(['reviews as approved_reviews_count' => fn ($q) => $q->where('is_approved', true)])
            ->active()
            ->inStock()
            ->whereKeyNot($product->id)
            ->when($product->category_id, fn ($query) => $query->where('category_id', $product->category_id))
            ->latest('id')
            ->limit(4)
            ->get();

        if ($related->count() < 4) {
            $related = $related->merge(
                Product::with('category')
                    ->withAvg(['reviews as approved_reviews_avg_rating' => fn ($q) => $q->where('is_approved', true)], 'rating')
                    ->withCount(['reviews as approved_reviews_count' => fn ($q) => $q->where('is_approved', true)])
                    ->active()
                    ->inStock()
                    ->whereKeyNot($product->id)
                    ->whereNotIn('id', $related->pluck('id'))
                    ->latest('id')
                    ->limit(4 - $related->count())
                    ->get()
            );
        }

        return view('user.product', [
            'product' => $product,
            'reviews' => $reviews,
            'ownReview' => $ownReview,
            'related' => $related,
        ]);
    }
}
