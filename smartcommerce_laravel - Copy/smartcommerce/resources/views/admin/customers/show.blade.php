@extends('layouts.admin')

@section('title', $customer->name)

@section('content')
    <div class="admin-page-head">
        <div>
            <span class="eyebrow">Customer</span>
            <h1>{{ $customer->name }}</h1>
            <p>Joined {{ $customer->created_at->format('j F Y') }} · {{ $customer->email }}</p>
        </div>
        <a class="button button-ghost button-sm" href="{{ route('admin.customers') }}">@include('components.icon', ['name' => 'arrow-left', 'size' => 16]) All customers</a>
    </div>

    <div class="customer-hero">
        <span class="avatar avatar-xl">{{ $customer->displayInitials() }}</span>
        <div class="customer-hero-body">
            <strong>{{ $customer->name }}</strong>
            <span>{{ $customer->email }}</span>
            <span>{{ $customer->phone ?: 'No phone number' }} · {{ $customer->location ?: 'No delivery area' }}</span>
        </div>
        <a class="button button-secondary button-sm" href="mailto:{{ $customer->email }}">@include('components.icon', ['name' => 'mail', 'size' => 16]) Email customer</a>
    </div>

    <div class="metric-grid metric-grid-sm">
        <article class="metric-card"><div><span>Orders</span><strong>{{ number_format($customer->orders_count) }}</strong><small>Lifetime orders</small></div></article>
        <article class="metric-card"><div><span>Paid total</span><strong>{{ number_format($spent, 2) }} <em>{{ $store['currency'] }}</em></strong><small>Completed payments</small></div></article>
        <article class="metric-card"><div><span>Wishlist</span><strong>{{ number_format($customer->wishlist_items_count) }}</strong><small>Saved products</small></div></article>
        <article class="metric-card"><div><span>Reviews</span><strong>{{ number_format($customer->reviews_count) }}</strong><small>Written reviews</small></div></article>
    </div>

    <section class="admin-card admin-card-flush" aria-labelledby="customer-orders-title">
        <div class="admin-card-head admin-card-head-padded">
            <div>
                <h2 id="customer-orders-title">Order history</h2>
                <p>All orders placed by this customer.</p>
            </div>
        </div>

        @if($orders->isEmpty())
            <div class="admin-empty">
                @include('components.empty-state', [
                    'icon' => 'receipt',
                    'title' => 'No orders yet',
                    'text' => 'This customer has not completed a checkout.',
                ])
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr><th scope="col">Order</th><th scope="col">Placed</th><th scope="col">Items</th><th scope="col">Total</th><th scope="col">Status</th><th scope="col">Payment</th><th scope="col"><span class="sr-only">View</span></th></tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr>
                                <td><a class="table-link" href="{{ route('admin.orders.show', $order) }}">{{ $order->order_number }}</a></td>
                                <td>{{ $order->created_at->format('j M Y, H:i') }}</td>
                                <td>{{ $order->items_count }}</td>
                                <td>{{ number_format((float) $order->total, 2) }} {{ $order->currency }}</td>
                                <td>@include('components.status-badge', ['status' => $order->status, 'label' => $order->statusLabel()])</td>
                                <td>@include('components.status-badge', ['status' => $order->payment_status, 'label' => $order->paymentLabel()])</td>
                                <td><a class="icon-link" href="{{ route('admin.orders.show', $order) }}" aria-label="View order {{ $order->order_number }}">@include('components.icon', ['name' => 'chevron-right', 'size' => 16])</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $orders->links() }}
        @endif
    </section>
@endsection
