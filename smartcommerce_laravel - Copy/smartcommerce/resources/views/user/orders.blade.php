@extends('layouts.user')

@section('title', 'Your orders')
@section('meta_description', 'Track current deliveries and revisit past SmartCommerce orders.')

@section('content')
    <div class="container">
        @include('components.breadcrumbs', ['items' => [['label' => 'My account', 'url' => route('dashboard')], ['label' => 'Orders']]])

        <header class="page-head">
            <span class="eyebrow">From basket to door</span>
            <h1>Your orders</h1>
            <p>Track a delivery, check what you bought, or reorder a favourite.</p>
        </header>

        @include('components.account-nav')

        <div class="account-panel-wrap">
            <div class="order-filters" role="navigation" aria-label="Filter orders by status">
                <a class="chip-tab {{ ! request('status') ? 'is-active' : '' }}" href="{{ route('orders') }}">All <span>{{ $statusCounts->sum() }}</span></a>
                @foreach(['new' => 'Received', 'preparing' => 'Preparing', 'out_for_delivery' => 'On the way', 'delivered' => 'Delivered', 'cancelled' => 'Cancelled'] as $status => $label)
                    <a class="chip-tab {{ request('status') === $status ? 'is-active' : '' }}" href="{{ route('orders', ['status' => $status]) }}">{{ $label }} <span>{{ $statusCounts[$status] ?? 0 }}</span></a>
                @endforeach
            </div>

            @if($orders->isEmpty())
                @include('components.empty-state', [
                    'icon' => 'receipt',
                    'title' => request('status') ? 'No orders with this status' : 'You have not ordered yet',
                    'text' => request('status') ? 'Try another status or view all of your orders.' : 'When you place an order it will appear here with live status updates.',
                    'actionUrl' => request('status') ? route('orders') : route('browse'),
                    'actionLabel' => request('status') ? 'View all orders' : 'Start shopping',
                ])
            @else
                <div class="order-card-list">
                    @foreach($orders as $order)
                        <article class="order-card">
                            <header class="order-card-head">
                                <div>
                                    <span class="order-row-number">{{ $order->order_number }}</span>
                                    <span class="order-row-meta">Placed {{ $order->created_at->format('j M Y, H:i') }}</span>
                                </div>
                                @include('components.status-badge', ['status' => $order->status, 'label' => $order->statusLabel()])
                            </header>

                            <div class="order-card-body">
                                <dl class="order-card-facts">
                                    <div><dt>Items</dt><dd>{{ $order->items_count }}</dd></div>
                                    <div><dt>Total</dt><dd>{{ number_format((float) $order->total, 2) }} {{ $order->currency }}</dd></div>
                                    <div><dt>Payment</dt><dd>{{ $order->paymentMethodLabel() }}</dd></div>
                                    <div><dt>Deliver to</dt><dd>{{ $order->city }}</dd></div>
                                </dl>
                                <div class="order-card-actions">
                                    <a class="button button-secondary button-sm" href="{{ route('orders.details', $order->id) }}">View details</a>
                                    @if($order->canCancel())
                                        <form method="post" action="{{ route('orders.cancel', $order) }}" onsubmit="return confirm('Cancel this order? Items will be returned to stock.')">
                                            @csrf
                                            @method('patch')
                                            <button class="button button-ghost button-sm" type="submit">Cancel</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                {{ $orders->links() }}
            @endif
        </div>
    </div>
@endsection
