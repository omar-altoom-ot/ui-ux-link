<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\StoreSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        $cart = Cart::firstOrCreate(['user_id' => $request->user()->id]);
        $cartItems = $cart->items()->with('product.category')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart')->withErrors(['cart' => 'Your cart is empty.']);
        }

        $subtotal = (int) round($cartItems->sum(fn ($item) => $item->product->priceInCents() * $item->quantity));
        $totals = $this->totals($subtotal);

        return view('user.checkout', compact('cartItems', 'subtotal', 'totals'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['required', 'string', 'max:40'],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:30'],
            // Enable card only after connecting a payment provider.
            'payment_method' => ['required', config('services.stripe.secret') && config('services.stripe.webhook_secret') ? 'in:cod,card' : 'in:cod'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $order = DB::transaction(function () use ($request, $data) {
            $cart = $request->user()->cart()->lockForUpdate()->first();
            $items = $cart?->items()->orderBy('product_id')->get();

            if (! $items || $items->isEmpty()) {
                throw ValidationException::withMessages(['cart' => 'Your cart is empty.']);
            }

            $products = Product::whereIn('id', $items->pluck('product_id'))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $subtotal = 0;
            foreach ($items as $item) {
                $product = $products->get($item->product_id);
                if (! $product || ! $product->is_active || $item->quantity > $product->stock) {
                    throw ValidationException::withMessages(['cart' => 'Some items are unavailable. Please review your cart.']);
                }
                $subtotal += $product->priceInCents() * $item->quantity;
            }

            if ($subtotal > 9999999999) {
                throw ValidationException::withMessages(['cart' => 'The order total is too large.']);
            }

            $totals = $this->totals($subtotal);
            $settings = StoreSetting::values();

            $order = Order::create([
                'user_id' => $request->user()->id,
                'order_number' => ($settings['order_prefix'] ?: 'SC').'-'.Str::upper((string) Str::ulid()),
                'contact_email' => $data['email'],
                'phone' => $data['phone'],
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'address' => $data['address'],
                'city' => $data['city'],
                'postal_code' => $data['postal_code'] ?? null,
                'payment_method' => $data['payment_method'],
                'payment_status' => 'pending',
                'status' => 'new',
                'subtotal' => $totals['subtotal'] / 100,
                'tax_amount' => $totals['tax'] / 100,
                'delivery_fee' => $totals['delivery'] / 100,
                'total' => $totals['total'] / 100,
                'currency' => $settings['currency'] ?: 'JOD',
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($items as $item) {
                $product = $products[$item->product_id];
                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_price' => $product->price,
                    'quantity' => $item->quantity,
                    'line_total' => $product->priceInCents() * $item->quantity / 100,
                ]);
                $product->decrement('stock', $item->quantity);
            }

            $cart->items()->delete();

            return $order;
        });

        $request->session()->put('last_order_id', $order->id);

        if ($order->payment_method === 'card') {
            try {
                $paymentUrl = app(\App\Services\StripeService::class)->create($order);
            } catch (ValidationException $exception) {
                return redirect()->route('orders.details', $order->id)->withErrors($exception->errors());
            }

            return redirect()->away($paymentUrl);
        }

        return redirect()->route('confirmation');
    }

    public function confirmation(Request $request)
    {
        $orderId = $request->session()->get('last_order_id');

        if (! $orderId) {
            return redirect()->route('orders')->with('status', 'Choose an order below to view its details.');
        }

        $order = $request->user()->orders()->with('items')->findOrFail($orderId);

        return view('user.confirmation', compact('order'));
    }

    /**
     * @return array{subtotal:int,tax:int,delivery:int,total:int,free_delivery:bool,tax_rate:float,currency:string}
     */
    private function totals(int $subtotalCents): array
    {
        $settings = StoreSetting::values();
        $taxRate = max(0, (float) ($settings['tax_rate'] ?? 0));
        $tax = (int) round($subtotalCents * $taxRate / 100);
        $deliveryFee = max(0, (float) ($settings['delivery_fee'] ?? 0));
        $threshold = max(0, (float) ($settings['free_delivery_threshold'] ?? 0));
        $delivery = $deliveryFee > 0 && ($threshold <= 0 || $subtotalCents / 100 >= $threshold)
            ? 0
            : (int) round($deliveryFee * 100);

        return [
            'subtotal' => $subtotalCents,
            'tax' => $tax,
            'delivery' => $delivery,
            'total' => $subtotalCents + $tax + $delivery,
            'free_delivery' => $delivery === 0 && $deliveryFee > 0,
            'tax_rate' => $taxRate,
            'currency' => $settings['currency'] ?: 'JOD',
        ];
    }
}
