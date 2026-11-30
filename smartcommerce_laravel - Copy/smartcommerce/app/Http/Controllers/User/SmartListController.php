<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use App\Models\SmartList;
use App\Services\GeminiService;
use App\Services\LocalSmartListService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\ValidationException;

class SmartListController extends Controller
{
    public function store(Request $request, GeminiService $gemini, LocalSmartListService $localMatcher)
    {
        $request->validate([
            'prompt' => ['required', 'string', 'max:1000'],
            'servings' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $products = Product::with('category')
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->limit(min(100, (int) config('services.gemini.max_catalog', 100)))
            ->get()
            ->keyBy('id');

        if ($products->isEmpty()) {
            return back()->withInput()->withErrors(['prompt' => 'No products are available right now.']);
        }

        $isAi = $gemini->isConfigured();
        $day = now('Asia/Amman');
        $usageKey = 'smart-list:'.$request->user()->id.':'.$day->toDateString();
        Cache::lock($usageKey.':lock', 10)->block(5, function () use ($usageKey, $day) {
            $used = (int) Cache::get($usageKey, 0);
            if ($used >= 3) {
                throw ValidationException::withMessages([
                    'prompt' => 'You have used your 3 daily requests. Try again tomorrow (Amman time).',
                ]);
            }
            Cache::put($usageKey, $used + 1, $day->copy()->addDay()->startOfDay());
        });
        $result = $isAi
            ? $gemini->makeList($request->prompt, $products, $request->filled('servings') ? $request->integer('servings') : null)
            : $localMatcher->makeList($request->prompt, $products, $request->filled('servings') ? $request->integer('servings') : null);

        if (! empty($result['question'])) {
            return redirect()->route('home')->withInput()->with('question', $result['question']);
        }

        $list = DB::transaction(function () use ($request, $result, $products, $isAi) {
            $list = SmartList::create([
                'user_id' => $request->user()?->id,
                'prompt' => $request->prompt,
                'source' => $isAi ? 'ai' : 'demo',
            ]);
            foreach ($result['items'] as $item) {
                $product = $products->get($item['product_id']);
                // Only IDs sent in our catalog can become purchasable results.
                $list->items()->create([
                    'product_id' => $product?->id,
                    'name' => $item['name'],
                    'detail' => $item['detail'],
                    'unit_price' => $product?->price,
                    'quantity' => $product ? min($item['quantity'], $product->stock) : $item['quantity'],
                ]);
            }

            return $list;
        });

        $request->session()->put('smart_list_id', $list->id);

        return redirect()->route('results', $list->id);
    }

    public function results(Request $request, $id = null)
    {
        $id = $id ?? $request->session()->get('smart_list_id');
        if (! $id) {
            return redirect()->route('home');
        }
        $list = SmartList::with('items.product')->findOrFail($id);
        $this->checkOwner($request, $list);
        $results = $list->items->filter(fn ($item) => $item->product && $item->product->is_active && $item->product->stock > 0)->groupBy('name');

        return view('user.results', compact('list', 'results'));
    }

    public function choose(Request $request, SmartList $list)
    {
        $this->checkOwner($request, $list);
        $data = $request->validate([
            'items' => ['required', 'array', 'max:100'],
            'items.*.id' => ['nullable', 'integer'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:999'],
        ]);
        $cart = Cart::firstOrCreate(['user_id' => $request->user()->id]);
        DB::transaction(function () use ($list, $data, $cart, $request) {
            $quantities = [];
            $selected = [];
            foreach ($data['items'] as $choice) {
                if (empty($choice['id'])) {
                    continue;
                }
                $item = $list->items()->findOrFail($choice['id']);
                abort_unless($item->product_id, 422);
                $quantities[$item->product_id] = ($quantities[$item->product_id] ?? 0) + $choice['quantity'];
                $selected[] = $item->id;
            }
            if (! $selected) {
                throw ValidationException::withMessages(['items' => 'Choose at least one product.']);
            }
            $cart->addProducts($quantities);
            $list->items()->update(['is_selected' => false]);
            $list->items()->whereIn('id', $selected)->update(['is_selected' => true]);
            if (! $list->user_id) {
                $list->update(['user_id' => $request->user()->id]);
            }
        });

        return redirect()->route('cart')->with('success', 'Your choices were added to the cart.');
    }

    private function checkOwner(Request $request, SmartList $list)
    {
        $owned = $list->user_id && $list->user_id === $request->user()?->id;
        $guest = ! $list->user_id && (int) $request->session()->get('smart_list_id') === $list->id;
        abort_unless($owned || $guest, 404);
    }
}
