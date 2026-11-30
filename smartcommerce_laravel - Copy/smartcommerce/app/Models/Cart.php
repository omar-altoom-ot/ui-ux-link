<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class Cart extends Model
{
    protected $fillable = ['user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(CartItem::class);
    }

    public function addProducts(array $quantities)
    {
        DB::transaction(function () use ($quantities) {
            // Lock the cart so two requests cannot overwrite each other.
            self::whereKey($this->id)->lockForUpdate()->firstOrFail();
            foreach ($quantities as $productId => $quantity) {
                $product = Product::findOrFail($productId);
                $item = $this->items()->where('product_id', $productId)->first();
                $quantity += $item?->quantity ?? 0;
                if (! $product->is_active || $quantity < 1 || $quantity > min($product->stock, 999)) {
                    throw ValidationException::withMessages(['cart' => "Not enough stock for {$product->name}."]);
                }
                $this->items()->updateOrCreate(['product_id' => $productId], ['quantity' => $quantity]);
            }
        });
    }
}
