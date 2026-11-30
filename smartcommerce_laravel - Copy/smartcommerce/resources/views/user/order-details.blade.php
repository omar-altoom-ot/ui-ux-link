@extends('layouts.user')

@section('title', 'Order '.$order->order_number)
@section('meta_description', 'Details and delivery progress for order '.$order->order_number.'.')

@section('content')
    @php($awaitingPayment = $order->payment_method === 'card' && $order->payment_status === 'pending' && $order->status !== 'cancelled')
    <div class="container">
        @include('components.breadcrumbs', ['items' => [
            ['label' => 'My account', 'url' => route('dashboard')],
            ['label' => 'Orders', 'url' => route('orders')],
            ['label' => $order->order_number],
        ]])

        <header class="order-detail-head">
            <div>
                <span class="eyebrow">Order details</span>
                <h1>{{ $order->order_number }}</h1>
                <p>{{ $awaitingPayment ? 'Saved' : 'Placed' }} {{ $order->created_at->format('l, j F Y \a\t H:i') }}</p>
            </div>
            <div class="order-detail-head-actions">
                @include('components.status-badge', ['status' => $awaitingPayment ? 'pending' : $order->status, 'label' => $awaitingPayment ? 'Awaiting payment' : $order->statusLabel()])
                @if($order->payment_status === 'paid')
                    @include('components.status-badge', ['status' => 'paid', 'label' => 'Paid'])
                @endif
                @if($order->canCancel())
                    <form method="post" action="{{ route('orders.cancel', $order) }}" onsubmit="return confirm('Cancel this order? Items will be returned to stock.')">
                        @csrf
                        @method('patch')
                        <button class="button button-ghost button-sm" type="submit">Cancel order</button>
                    </form>
                @endif
            </div>
        </header>

        @if($order->status === 'cancelled')
            <div class="alert alert-info" role="status">
                <span class="alert-icon">@include('components.icon', ['name' => 'info', 'size' => 18])</span>
                <div>This order was cancelled and the items were returned to stock. Any payment already taken is marked for refund.</div>
            </div>
        @endif

        @if($awaitingPayment)
            <section class="panel" aria-labelledby="payment-title">
                <h2 id="payment-title">Awaiting payment</h2>
                <p>Your order is saved. Delivery tracking will appear here once payment is confirmed.</p>
                @if(strtoupper($order->currency) === 'JOD')
                    <p>Online payment is charged in USD. Amount {{ number_format(($order->stripe_amount ?? round((float) $order->total / (float) config('services.stripe.jod_per_usd') * 100)) / 100, 2) }} USD.</p>
                @endif
                @if($order->status === 'new')
                    @can('place-orders')
                        <form method="post" action="{{ route('orders.pay', $order) }}">
                            @csrf
                            <button class="button button-primary" type="submit">Continue payment</button>
                        </form>
                    @endcan
                @endif
            </section>
        @elseif($order->payment_method !== 'card' || $order->payment_status === 'paid')
        <section class="order-timeline panel" aria-labelledby="timeline-title">
            <div class="panel-head">
                <div>
                    <h2 id="timeline-title">Delivery progress</h2>
                    <p>Updates appear here as the store moves your order along.</p>
                </div>
            </div>
            <ol class="timeline">
                @foreach($order->timeline() as $step)
                    <li class="timeline-step is-{{ $step['state'] }}">
                        <span class="timeline-dot">
                            @if($step['state'] === 'done')@include('components.icon', ['name' => 'check', 'size' => 14])@endif
                        </span>
                        <div>
                            <strong>{{ $step['label'] }}</strong>
                            <p>{{ $step['description'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </section>

        @endif

        <div class="order-detail-grid">
            <section class="panel" aria-labelledby="order-items-title">
                <div class="panel-head">
                    <div>
                        <h2 id="order-items-title">Items</h2>
                        <p>{{ $order->items->sum('quantity') }} {{ \Illuminate\Support\Str::plural('item', $order->items->sum('quantity')) }} in this order.</p>
                    </div>
                </div>

                <ul class="order-item-list">
                    @foreach($order->items as $item)
                        <li>
                            <span class="order-item-qty">{{ $item->quantity }}×</span>
                            <span class="order-item-name">
                                {{ $item->product_name }}
                                <small>{{ number_format((float) $item->unit_price, 2) }} {{ $order->currency }} each</small>
                            </span>
                            <span class="order-item-price">{{ number_format((float) $item->line_total, 2) }} {{ $order->currency }}</span>
                        </li>
                    @endforeach
                </ul>

                <dl class="summary-list">
                    <div><dt>Subtotal</dt><dd>{{ number_format((float) $order->subtotal, 2) }} {{ $order->currency }}</dd></div>
                    <div><dt>Tax</dt><dd>{{ number_format((float) $order->tax_amount, 2) }} {{ $order->currency }}</dd></div>
                    <div><dt>Delivery</dt><dd>{{ number_format((float) $order->delivery_fee, 2) }} {{ $order->currency }}</dd></div>
                </dl>
                <div class="summary-total">
                    <span>Total</span>
                    <strong>{{ number_format((float) $order->total, 2) }} {{ $order->currency }}</strong>
                </div>
            </section>

            <aside class="order-detail-aside">
                <div class="panel">
                    <h2>Delivery address</h2>
                    <address class="address-block">
                        <strong>{{ $order->first_name }} {{ $order->last_name }}</strong>
                        <span>{{ $order->address }}</span>
                        <span>{{ $order->city }}{{ $order->postal_code ? ', '.$order->postal_code : '' }}</span>
                        <span>{{ $order->phone }}</span>
                        <span>{{ $order->contact_email }}</span>
                    </address>
                    @if($order->notes)
                        <div class="order-notes">
                            <strong>Delivery notes</strong>
                            <p>{{ $order->notes }}</p>
                        </div>
                    @endif
                </div>

                <div class="panel">
                    <h2>Payment</h2>
                    <dl class="summary-list">
                        <div><dt>Method</dt><dd>{{ $order->paymentMethodLabel() }}</dd></div>
                        <div><dt>Status</dt><dd>@include('components.status-badge', ['status' => $order->payment_status, 'label' => $order->paymentLabel()])</dd></div>
                    </dl>
                </div>

                <div class="panel order-help">
                    <h2>Need to change something?</h2>
                    <p>Contact the store with your order number and we will help where we can.</p>
                    <a class="button button-secondary button-block" href="{{ route('contact') }}">Contact us</a>
                </div>
            </aside>
        </div>

        <div class="page-actions">
            <a class="button button-ghost" href="{{ route('orders') }}">@include('components.icon', ['name' => 'arrow-left', 'size' => 16]) Back to orders</a>
            <a class="button button-primary" href="{{ route('browse') }}">Shop again</a>
        </div>
    </div>
@endsection
