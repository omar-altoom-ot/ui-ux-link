@extends('layouts.user')

@section('title', 'Your account')
@section('meta_description', 'Your SmartCommerce account overview.')

@section('content')
    <div class="container">
        <header class="account-hero">
            <div class="account-hero-copy">
                <span class="avatar avatar-xl">{{ auth()->user()->displayInitials() }}</span>
                <div>
                    <span class="eyebrow">Your account</span>
                    <h1>Hello, {{ auth()->user()->name }}.</h1>
                    <p>{{ auth()->user()->location ?: 'Add a delivery area to make checkout faster.' }}</p>
                </div>
            </div>
            <div class="account-hero-actions">
                <a class="button button-ghost button-sm" href="{{ route('profile') }}">@include('components.icon', ['name' => 'settings', 'size' => 16]) Edit profile</a>
                <a class="button button-primary button-sm" href="{{ route('browse') }}">Shop again</a>
            </div>
        </header>

        @include('components.account-nav')

        <div class="stat-grid">
            <a class="stat-card" href="{{ route('orders') }}">
                <span class="stat-icon">@include('components.icon', ['name' => 'receipt', 'size' => 21])</span>
                <strong>{{ number_format($stats['orders']) }}</strong>
                <span>Total orders</span>
            </a>
            <a class="stat-card" href="{{ route('orders') }}">
                <span class="stat-icon">@include('components.icon', ['name' => 'truck', 'size' => 21])</span>
                <strong>{{ number_format($stats['active_orders']) }}</strong>
                <span>On the way</span>
            </a>
            <a class="stat-card" href="{{ route('wishlist') }}">
                <span class="stat-icon">@include('components.icon', ['name' => 'heart', 'size' => 21])</span>
                <strong>{{ number_format($stats['wishlist']) }}</strong>
                <span>Saved items</span>
            </a>
            <a class="stat-card" href="{{ route('history') }}">
                <span class="stat-icon">@include('components.icon', ['name' => 'spark', 'size' => 21])</span>
                <strong>{{ number_format($stats['lists']) }}</strong>
                <span>Smart lists</span>
            </a>
        </div>

        <div class="dashboard-grid">
            <section class="panel" aria-labelledby="recent-orders-title">
                <div class="panel-head">
                    <div>
                        <h2 id="recent-orders-title">Recent orders</h2>
                        <p>Your latest shops and their current status.</p>
                    </div>
                    <a class="text-link" href="{{ route('orders') }}">All orders</a>
                </div>

                @if($recentOrders->isEmpty())
                    @include('components.empty-state', [
                        'icon' => 'receipt',
                        'title' => 'No orders yet',
                        'text' => 'Your first basket is waiting. Browse the market or build a smart list.',
                        'actionUrl' => route('browse'),
                        'actionLabel' => 'Start shopping',
                    ])
                @else
                    <ul class="order-row-list">
                        @foreach($recentOrders as $order)
                            <li class="order-row">
                                <div class="order-row-main">
                                    <span class="order-row-number">{{ $order->order_number }}</span>
                                    <span class="order-row-meta">{{ $order->created_at->format('j M Y') }} · {{ $order->items_count }} {{ \Illuminate\Support\Str::plural('item', $order->items_count) }}</span>
                                </div>
                                @include('components.status-badge', ['status' => $order->status, 'label' => $order->statusLabel()])
                                <span class="order-row-total">{{ number_format((float) $order->total, 2) }} {{ $order->currency }}</span>
                                <a class="icon-link" href="{{ route('orders.details', $order->id) }}" aria-label="View order {{ $order->order_number }}">@include('components.icon', ['name' => 'chevron-right', 'size' => 17])</a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            <aside class="dashboard-aside">
                <div class="panel">
                    <div class="panel-head">
                        <div>
                            <h2>Wishlist</h2>
                            <p>Saved for later.</p>
                        </div>
                        <a class="text-link" href="{{ route('wishlist') }}">View all</a>
                    </div>

                    @if($wishlistPreview->isEmpty())
                        <p class="muted">Nothing saved yet. Tap the heart on any product to keep it here.</p>
                    @else
                        <ul class="wishlist-mini">
                            @foreach($wishlistPreview as $item)
                                @if($item->product)
                                    <li>
                                        <a href="{{ route('product', $item->product->id) }}">
                                            <img src="{{ $item->product->imageUrl() }}" alt="" width="64" height="64">
                                            <span>
                                                <strong>{{ $item->product->name }}</strong>
                                                <span>{{ number_format((float) $item->product->price, 2) }} {{ $store['currency'] }}</span>
                                            </span>
                                        </a>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    @endif
                </div>

                <div class="panel dashboard-smart">
                    <span class="panel-icon">@include('components.icon', ['name' => 'spark', 'size' => 20])</span>
                    <h2>Plan the week</h2>
                    <p>Describe a meal or a shop and we will match it to real, in-stock products.</p>
                    <a class="button button-secondary button-block" href="{{ route('home') }}#smart-list-title">Build a smart list</a>
                </div>
            </aside>
        </div>
    </div>
@endsection
