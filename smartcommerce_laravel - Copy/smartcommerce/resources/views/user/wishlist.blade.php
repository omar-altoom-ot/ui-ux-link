@extends('layouts.user')

@section('title', 'Your wishlist')
@section('meta_description', 'Products you have saved for later at SmartCommerce.')

@section('content')
    <div class="container">
        @include('components.breadcrumbs', ['items' => [['label' => 'My account', 'url' => route('dashboard')], ['label' => 'Wishlist']]])

        <header class="page-head page-head-split">
            <div>
                <span class="eyebrow">Saved for later</span>
                <h1>Your wishlist</h1>
                <p>{{ $items->count() }} {{ \Illuminate\Support\Str::plural('product', $items->count()) }} kept aside. Add them to the basket whenever you are ready.</p>
            </div>
            <a class="button button-ghost button-sm" href="{{ route('browse') }}">Find more products @include('components.icon', ['name' => 'arrow-right', 'size' => 16])</a>
        </header>

        @include('components.account-nav')

        <div class="account-panel-wrap">
            @if($items->isEmpty())
                @include('components.empty-state', [
                    'icon' => 'heart',
                    'title' => 'Your wishlist is empty',
                    'text' => 'Tap the heart on any product to keep it here while you decide.',
                    'actionUrl' => route('browse'),
                    'actionLabel' => 'Browse the market',
                    'secondaryUrl' => route('recommendations'),
                    'secondaryLabel' => 'See recommendations',
                ])
            @else
                <div class="wishlist-grid">
                    @foreach($items as $item)
                        @php($product = $item->product)
                        @if($product)
                            <article class="wishlist-card">
                                <a class="wishlist-media" href="{{ route('product', $product->id) }}">
                                    <img src="{{ $product->imageUrl() }}" alt="" loading="lazy" width="280" height="220">
                                </a>
                                <div class="wishlist-body">
                                    <span class="product-category">{{ $product->category?->name ?? 'The market' }}</span>
                                    <h2><a href="{{ route('product', $product->id) }}">{{ $product->name }}</a></h2>
                                    <div class="wishlist-meta">
                                        <strong>{{ number_format((float) $product->price, 2) }} {{ $store['currency'] }}</strong>
                                        <span class="{{ $product->stock > 0 ? 'stock-inline' : 'stock-inline is-out' }}">{{ $product->stock > 0 ? 'In stock' : 'Sold out' }}</span>
                                    </div>
                                    <div class="wishlist-actions">
                                        @can('place-orders')
                                            <form method="post" action="{{ route('cart.add') }}">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                <input type="hidden" name="quantity" value="1">
                                                <button class="button button-primary button-sm" type="submit" @disabled($product->stock < 1)>Add to basket</button>
                                            </form>
                                        @endcan
                                        <form method="post" action="{{ route('wishlist.destroy', $item->id) }}">
                                            @csrf
                                            @method('delete')
                                            <button class="button button-ghost button-sm" type="submit">Remove</button>
                                        </form>
                                    </div>
                                </div>
                            </article>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
