<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = Cart::firstOrCreate(['user_id' => $request->user()->id]);
        $cartItems = $cart->items()->with('product.category')->get();
        $subtotal = (int) round($cartItems->sum(fn ($item) => $item->product->priceInCents() * $item->quantity));

        return view('user.cart', compact('cartItems', 'subtotal'));
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:999'],
        ]);
        $cart = Cart::firstOrCreate(['user_id' => $request->user()->id]);
        $cart->addProducts([$data['product_id'] => (int) $data['quantity']]);

        return back()->with('success', 'Added to your basket.');
    }

    public function remove(Request $request, $id)
    {
        DB::transaction(function () use ($request, $id) {
            $cart = $request->user()->cart()->lockForUpdate()->firstOrFail();
            $cart->items()->findOrFail($id)->delete();
        });

        return back()->with('success', 'Item removed from your basket.');
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:999']]);
        DB::transaction(function () use ($request, $id, $data) {
            $cart = $request->user()->cart()->lockForUpdate()->firstOrFail();
            $item = $cart->items()->with('product')->findOrFail($id);
            if (! $item->product->is_active || $data['quantity'] > $item->product->stock) {
                throw ValidationException::withMessages(['quantity' => 'The requested quantity is unavailable.']);
            }
            $item->update($data);
        });

        return back()->with('success', 'Quantity updated.');
    }

    public function clear(Request $request)
    {
        DB::transaction(function () use ($request) {
            $cart = $request->user()->cart()->lockForUpdate()->first();
            $cart?->items()->delete();
        });

        return back()->with('success', 'Your basket is now empty.');
    }
}
