@extends('layouts.user')

@section('title', 'Your basket')
@section('meta_description', 'Review the items in your SmartCommerce basket before checkout.')

@section('content')
    <div class="container">
        @include('components.breadcrumbs', ['items' => [['label' => 'Basket']]])

        <header class="page-head page-head-split">
            <div>
                <span class="eyebrow">Almost yours</span>
                <h1>Your basket</h1>
                <p>{{ $cartItems->sum('quantity') }} {{ \Illuminate\Support\Str::plural('item', $cartItems->sum('quantity')) }} ready for review. Stock is confirmed again at checkout.</p>
            </div>
            @if($cartItems->isNotEmpty())
                <form method="post" action="{{ route('cart.clear') }}" onsubmit="return confirm('Empty your whole basket?')">
                    @csrf
                    @method('delete')
                    <button class="button button-ghost button-sm" type="submit">@include('components.icon', ['name' => 'trash', 'size' => 16]) Empty basket</button>
                </form>
            @endif
        </header>

        @if($cartItems->isEmpty())
            @include('components.empty-state', [
                'icon' => 'bag',
                'title' => 'Your basket is empty',
                'text' => 'Start with the aisles you know, or let Discover suggest something for the week.',
                'actionUrl' => route('browse'),
                'actionLabel' => 'Shop the market',
                'secondaryUrl' => route('recommendations'),
                'secondaryLabel' => 'Open Discover',
            ])
        @else
            <div class="cart-layout">
                <section class="cart-lines panel" aria-labelledby="basket-items-title">
                    <div class="panel-head">
                        <div>
                            <h2 id="basket-items-title">Items in your basket</h2>
                            <p>Change quantities or remove anything you no longer need.</p>
                        </div>
                    </div>

                    <ul class="cart-line-list">
                        @foreach($cartItems as $item)
                            @php($product = $item->product)
                            @php($lineTotal = $product->priceInCents() * $item->quantity)
                            <li class="cart-line">
                                <a class="cart-line-media" href="{{ route('product', $product->id) }}">
                                    <img src="{{ $product->imageUrl() }}" alt="" width="120" height="120">
                                </a>
                                <div class="cart-line-body">
                                    <div class="cart-line-head">
                                        <div>
                                            <span class="product-category">{{ $product->category?->name ?? 'The market' }}</span>
                                            <h3><a href="{{ route('product', $product->id) }}">{{ $product->name }}</a></h3>
                                        </div>
                                        <span class="cart-line-price">{{ number_format($lineTotal / 100, 2) }} {{ $store['currency'] }}</span>
                                    </div>
                                    <p class="cart-line-unit">{{ number_format((float) $product->price, 2) }} {{ $store['currency'] }} each</p>
                                    @if($product->isLowStock())
                                        <p class="cart-line-stock">@include('components.icon', ['name' => 'clock', 'size' => 14]) Only {{ $product->stock }} left in stock</p>
                                    @endif
                                    <div class="cart-line-actions">
                                        <form method="post" action="{{ route('cart.update', $item->id) }}" class="cart-quantity-form">
                                            @csrf
                                            @method('patch')
                                            <div class="quantity-stepper quantity-stepper-sm" data-quantity>
                                                <button type="button" data-quantity-down aria-label="Decrease quantity for {{ $product->name }}">@include('components.icon', ['name' => 'minus', 'size' => 15])</button>
                                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ max(1, $product->stock) }}" inputmode="numeric" aria-label="Quantity for {{ $product->name }}">
                                                <button type="button" data-quantity-up aria-label="Increase quantity for {{ $product->name }}">@include('components.icon', ['name' => 'plus', 'size' => 15])</button>
                                            </div>
                                            <button class="text-button" type="submit">Update</button>
                                        </form>
                                        <form method="post" action="{{ route('cart.remove', $item->id) }}">
                                            @csrf
                                            @method('delete')
                                            <button class="text-button text-button-danger" type="submit">Remove</button>
                                        </form>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </section>

                <aside class="cart-summary panel" aria-labelledby="basket-summary-title">
                    <div class="panel-head">
                        <div>
                            <h2 id="basket-summary-title">Order summary</h2>
                            <p>Delivery and tax are calculated at checkout.</p>
                        </div>
                    </div>

                    <dl class="summary-list">
                        <div><dt>Subtotal</dt><dd>{{ number_format($subtotal / 100, 2) }} {{ $store['currency'] }}</dd></div>
                        <div><dt>Delivery</dt><dd>Calculated at checkout</dd></div>
                        <div><dt>Tax</dt><dd>Calculated at checkout</dd></div>
                    </dl>

                    <div class="summary-total">
                        <span>Estimated total</span>
                        <strong>{{ number_format($subtotal / 100, 2) }} {{ $store['currency'] }}</strong>
                    </div>

                    <a class="button button-primary button-block" href="{{ route('checkout') }}">Continue to checkout @include('components.icon', ['name' => 'arrow-right', 'size' => 16])</a>
                    <a class="button button-ghost button-block" href="{{ route('browse') }}">Keep shopping</a>

                    <div class="summary-assurance">
                        <span>@include('components.icon', ['name' => 'shield', 'size' => 17]) Secure checkout</span>
                        <span>@include('components.icon', ['name' => 'card', 'size' => 17]) Cash on delivery only</span>
                    </div>
                </aside>
            </div>
        @endif
    </div>
@endsection
