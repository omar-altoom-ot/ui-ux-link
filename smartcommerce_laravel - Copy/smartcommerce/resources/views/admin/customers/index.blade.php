@extends('layouts.admin')

@section('title', 'Customers')

@section('content')
    <div class="admin-page-head">
        <div>
            <span class="eyebrow">People</span>
            <h1>Customers</h1>
            <p>{{ number_format($customers->total()) }} shopper accounts, including demo and real registrations.</p>
        </div>
    </div>

    <form class="filter-bar" method="get" action="{{ route('admin.customers') }}">
        <div class="search-field filter-bar-search">
            @include('components.icon', ['name' => 'search', 'size' => 17])
            <input class="input" type="search" name="search" value="{{ request('search') }}" placeholder="Search name, email or phone" maxlength="190" aria-label="Search customers">
        </div>
        <button class="button button-secondary button-sm" type="submit">Search</button>
        @if(request('search'))
            <a class="text-link" href="{{ route('admin.customers') }}">Reset</a>
        @endif
    </form>

    <section class="admin-card admin-card-flush">
        @if($customers->isEmpty())
            <div class="admin-empty">
                @include('components.empty-state', [
                    'icon' => 'users',
                    'title' => 'No customers found',
                    'text' => 'Try a different search term.',
                    'actionUrl' => route('admin.customers'),
                    'actionLabel' => 'Clear search',
                ])
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr><th scope="col">Customer</th><th scope="col">Contact</th><th scope="col">Orders</th><th scope="col">Paid total</th><th scope="col">Joined</th><th scope="col"><span class="sr-only">View</span></th></tr>
                    </thead>
                    <tbody>
                        @foreach($customers as $customer)
                            <tr>
                                <td>
                                    <div class="table-product">
                                        <span class="avatar">{{ $customer->displayInitials() }}</span>
                                        <div>
                                            <a class="table-link" href="{{ route('admin.customers.show', $customer) }}">{{ $customer->name }}</a>
                                            <small>{{ $customer->location ?: 'No delivery area' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $customer->email }}<small>{{ $customer->phone ?: 'No phone' }}</small></td>
                                <td>{{ $customer->orders_count }}</td>
                                <td>{{ number_format((float) ($customer->paid_total ?? 0), 2) }} {{ $store['currency'] }}</td>
                                <td>{{ $customer->created_at->format('j M Y') }}</td>
                                <td><a class="icon-link" href="{{ route('admin.customers.show', $customer) }}" aria-label="View {{ $customer->name }}">@include('components.icon', ['name' => 'chevron-right', 'size' => 16])</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $customers->links() }}
        @endif
    </section>
@endsection
