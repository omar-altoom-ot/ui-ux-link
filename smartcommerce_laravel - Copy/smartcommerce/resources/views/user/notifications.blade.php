@extends('layouts.user')

@section('title', 'Updates')
@section('meta_description', 'Order and delivery updates for your SmartCommerce account.')

@section('content')
    <div class="container">
        @include('components.breadcrumbs', ['items' => [['label' => 'My account', 'url' => route('dashboard')], ['label' => 'Updates']]])

        <header class="page-head">
            <span class="eyebrow">Everything in one thread</span>
            <h1>Updates</h1>
            <p>Order progress and store messages, newest first.</p>
        </header>

        @include('components.account-nav')

        <div class="account-panel-wrap">
            @if($updates->isEmpty())
                @include('components.empty-state', [
                    'icon' => 'message',
                    'title' => 'No updates yet',
                    'text' => 'Once you place an order, its progress will appear here.',
                    'actionUrl' => route('browse'),
                    'actionLabel' => 'Start shopping',
                ])
            @else
                <div class="notification-list">
                    @foreach($updates as $update)
                        <a class="notification-item" href="{{ route('orders.details', $update['order']->id) }}">
                            <span class="notification-icon">@include('components.icon', ['name' => $update['icon'], 'size' => 19])</span>
                            <div class="notification-body">
                                <div class="notification-head">
                                    <strong>{{ $update['title'] }}</strong>
                                    <time datetime="{{ $update['date']->toIso8601String() }}">{{ $update['date']->diffForHumans() }}</time>
                                </div>
                                <p>{{ $update['description'] }}</p>
                                <span class="notification-order">{{ $update['order']->order_number }} · {{ number_format((float) $update['order']->total, 2) }} {{ $update['order']->currency }}</span>
                            </div>
                            @include('components.status-badge', ['status' => $update['order']->status, 'label' => $update['order']->statusLabel()])
                            @include('components.icon', ['name' => 'chevron-right', 'size' => 17])
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
