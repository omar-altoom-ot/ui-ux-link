<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Deterministic catalogue matcher used when no AI provider is configured.
 *
 * This is intentionally labelled as a demo in the UI: it never pretends to be
 * an AI response and it only ever returns real catalogue products.
 */
class LocalSmartListService
{
    public function makeList(string $prompt, Collection $products, ?int $servings = null): array
    {
        $haystack = Str::lower($prompt);
        $tokens = collect(preg_split('/[^\p{L}\p{N}]+/u', $haystack, -1, PREG_SPLIT_NO_EMPTY))
            ->filter(fn ($token) => mb_strlen($token) >= 2)
            ->unique()
            ->values();

        $scored = $products->map(function ($product) use ($tokens) {
            $name = Str::lower($product->name);
            $detail = Str::lower((string) $product->detail);
            $category = Str::lower((string) $product->category?->name);
            $score = 0;

            foreach ($tokens as $token) {
                if (str_contains($name, $token)) {
                    $score += 6;
                }
                if (str_contains($detail, $token)) {
                    $score += 2;
                }
                if ($category !== '' && str_contains($category, $token)) {
                    $score += 1;
                }
            }

            return ['product' => $product, 'score' => $score];
        })->sortByDesc('score')->values();

        $matches = $scored->where('score', '>', 0)->take(10)->pluck('product');

        if ($matches->isEmpty()) {
            // A useful starter basket: one product from each category, then fill up.
            $matches = $products->groupBy('category_id')->map->first()->take(8)->values();
            if ($matches->count() < 6) {
                $matches = $products->take(8);
            }
        }

        $quantity = $servings && $servings > 4 ? 2 : 1;

        $items = $matches->take(20)->map(fn ($product) => [
            'product_id' => $product->id,
            'name' => $product->name,
            'detail' => $product->detail ?: 'A catalogue match for your request.',
            'quantity' => min($quantity, max(1, $product->stock)),
        ])->values()->all();

        return [
            'question' => '',
            'items' => $items,
        ];
    }
}
