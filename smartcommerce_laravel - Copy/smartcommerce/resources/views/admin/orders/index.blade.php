@extends('layouts.admin')

@section('title', 'Orders')

@section('content')
    <div class="admin-page-head">
        <div>
            <span class="eyebrow">Sales</span>
            <h1>Orders</h1>
            <p>{{ number_format($orders->total()) }} orders. Review, progress or cancel a delivery.</p>
        </div>
    </div>

    <div class="status-tabs" role="navigation" aria-label="Filter orders by status">
        <a class="chip-tab {{ ! request('status') ? 'is-active' : '' }}" href="{{ route('admin.orders') }}">All <span>{{ $statusCounts->sum() }}</span></a>
        @foreach(['new' => 'New', 'preparing' => 'Preparing', 'out_for_delivery' => 'On the way', 'delivered' => 'Delivered', 'cancelled' => 'Cancelled'] as $status => $label)
            <a class="chip-tab {{ request('status') === $status ? 'is-active' : '' }}" href="{{ route('admin.orders', ['status' => $status]) }}">{{ $label }} <span>{{ $statusCounts[$status] ?? 0 }}</span></a>
        @endforeach
    </div>

    <form class="filter-bar" method="get" action="{{ route('admin.orders') }}">
        <div class="search-field filter-bar-search">
            @include('components.icon', ['name' => 'search', 'size' => 17])
            <input class="input" type="search" name="search" value="{{ request('search') }}" placeholder="Order number, name, email or phone" maxlength="190" aria-label="Search orders">
        </div>
        @if(request('status'))
            <input type="hidden" name="status" value="{{ request('status') }}">
        @endif
        <button class="button button-secondary button-sm" type="submit">Search</button>
        @if(request()->hasAny(['search', 'status']))
            <a class="text-link" href="{{ route('admin.orders') }}">Reset</a>
        @endif
    </form>

    <section class="admin-card admin-card-flush">
        @if($orders->isEmpty())
            <div class="admin-empty">
                @include('components.empty-state', [
                    'icon' => 'receipt',
                    'title' => 'No orders match',
                    'text' => 'Try a different search or status filter.',
                    'actionUrl' => route('admin.orders'),
                    'actionLabel' => 'Clear filters',
                ])
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table data-table-orders">
                    <thead>
                        <tr>
                            <th scope="col">Order</th>
                            <th scope="col">Customer</th>
                            <th scope="col">Placed</th>
                            <th scope="col">Items</th>
                            <th scope="col">Total</th>
                            <th scope="col">Status</th>
                            <th scope="col">Payment</th>
                            <th scope="col"><span class="sr-only">View</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr>
                                <td><a class="table-link" href="{{ route('admin.orders.show', $order) }}">{{ $order->order_number }}</a></td>
                                <td>{{ $order->user?->name ?? $order->first_name.' '.$order->last_name }}<small>{{ $order->contact_email }}</small></td>
                                <td>{{ $order->created_at->format('j M Y') }}<small>{{ $order->created_at->format('H:i') }}</small></td>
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
