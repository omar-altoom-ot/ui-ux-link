@extends('layouts.user')

@section('title', 'Order confirmed')
@section('meta_description', 'Thank you — your SmartCommerce order has been received.')

@section('content')
    <div class="container container-medium">
        <div class="confirmation-hero">
            <span class="confirmation-icon">@include('components.icon', ['name' => 'check', 'size' => 30])</span>
            <span class="eyebrow">Order received</span>
            <h1>Thank you, {{ $order->first_name }}.</h1>
            <p>We have your order and will confirm it shortly. A receipt has been sent to <strong>{{ $order->contact_email }}</strong>.</p>
            <div class="confirmation-number">
                <span>Order number</span>
                <strong>{{ $order->order_number }}</strong>
            </div>
        </div>

        <div class="confirmation-grid">
            <section class="panel" aria-labelledby="confirmation-items-title">
                <div class="panel-head">
                    <div>
                        <h2 id="confirmation-items-title">What you ordered</h2>
                        <p>{{ $order->items->sum('quantity') }} {{ \Illuminate\Support\Str::plural('item', $order->items->sum('quantity')) }} · {{ $order->created_at->format('j M Y, H:i') }}</p>
                    </div>
                    @include('components.status-badge', ['status' => $order->status, 'label' => $order->statusLabel()])
                </div>

                <ul class="order-item-list">
                    @foreach($order->items as $item)
                        <li>
                            <span class="order-item-qty">{{ $item->quantity }}×</span>
                            <span class="order-item-name">{{ $item->product_name }}</span>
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

            <aside class="confirmation-aside">
                <div class="panel">
                    <h2>Delivery details</h2>
                    <address class="address-block">
                        <strong>{{ $order->first_name }} {{ $order->last_name }}</strong>
                        <span>{{ $order->address }}</span>
                        <span>{{ $order->city }}{{ $order->postal_code ? ', '.$order->postal_code : '' }}</span>
                        <span>{{ $order->phone }}</span>
                    </address>
                    <div class="summary-list">
                        <div><dt>Payment</dt><dd>{{ $order->paymentMethodLabel() }}</dd></div>
                        <div><dt>Status</dt><dd>@include('components.status-badge', ['status' => $order->payment_status, 'label' => $order->paymentLabel()])</dd></div>
                    </div>
                </div>

                <div class="panel confirmation-next">
                    <h2>What happens next</h2>
                    <ol class="mini-timeline">
                        <li class="is-current"><span>1</span><div><strong>Order received</strong><p>We check stock and confirm your details.</p></div></li>
                        <li><span>2</span><div><strong>Prepared</strong><p>Your items are picked and packed.</p></div></li>
                        <li><span>3</span><div><strong>Delivered</strong><p>Pay cash on delivery and enjoy.</p></div></li>
                    </ol>
                </div>
            </aside>
        </div>

        <div class="confirmation-actions">
            <a class="button button-primary" href="{{ route('orders.details', $order->id) }}">Track this order</a>
            <a class="button button-secondary" href="{{ route('browse') }}">Continue shopping</a>
            <a class="button button-ghost" href="{{ route('contact') }}">Ask a question</a>
        </div>
    </div>
@endsection
