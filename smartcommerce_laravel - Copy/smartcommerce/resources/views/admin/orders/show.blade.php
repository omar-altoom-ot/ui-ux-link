@extends('layouts.admin')

@section('title', 'Order '.$order->order_number)

@section('content')
    <div class="admin-page-head">
        <div>
            <span class="eyebrow">Sales</span>
            <h1>{{ $order->order_number }}</h1>
            <p>Placed {{ $order->created_at->format('l, j F Y \a\t H:i') }} · {{ $order->paymentMethodLabel() }}</p>
        </div>
        <div class="admin-head-actions">
            @include('components.status-badge', ['status' => $order->status, 'label' => $order->statusLabel()])
            <a class="button button-ghost button-sm" href="{{ route('admin.orders') }}">@include('components.icon', ['name' => 'arrow-left', 'size' => 16]) All orders</a>
        </div>
    </div>

    @php
        $nextStatuses = match ($order->status) {
            'new' => ['preparing' => 'Start preparing', 'cancelled' => 'Cancel order'],
            'preparing' => ['out_for_delivery' => 'Send out for delivery', 'delivered' => 'Mark delivered', 'cancelled' => 'Cancel order'],
            'out_for_delivery' => ['delivered' => 'Mark delivered'],
            default => [],
        };
    @endphp

    <div class="admin-order-layout">
        <div class="admin-order-main">
            <section class="admin-card" aria-labelledby="order-items-title">
                <div class="admin-card-head">
                    <div>
                        <h2 id="order-items-title">Order items</h2>
                        <p>{{ $order->items->sum('quantity') }} units across {{ $order->items->count() }} lines.</p>
                    </div>
                </div>

                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr><th scope="col">Product</th><th scope="col">Unit price</th><th scope="col">Qty</th><th scope="col">Line total</th></tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td>
                                        @if($item->product)
                                            <a class="table-link" href="{{ route('product', $item->product->id) }}">{{ $item->product_name }}</a>
                                        @else
                                            <strong>{{ $item->product_name }}</strong>
                                            <small>Product removed from catalogue</small>
                                        @endif
                                    </td>
                                    <td>{{ number_format((float) $item->unit_price, 2) }} {{ $order->currency }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ number_format((float) $item->line_total, 2) }} {{ $order->currency }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <dl class="summary-list summary-list-padded">
                    <div><dt>Subtotal</dt><dd>{{ number_format((float) $order->subtotal, 2) }} {{ $order->currency }}</dd></div>
                    <div><dt>Tax</dt><dd>{{ number_format((float) $order->tax_amount, 2) }} {{ $order->currency }}</dd></div>
                    <div><dt>Delivery</dt><dd>{{ number_format((float) $order->delivery_fee, 2) }} {{ $order->currency }}</dd></div>
                </dl>
                <div class="summary-total summary-total-padded">
                    <span>Order total</span>
                    <strong>{{ number_format((float) $order->total, 2) }} {{ $order->currency }}</strong>
                </div>
            </section>

            <section class="admin-card" aria-labelledby="order-progress-title">
                <div class="admin-card-head">
                    <div>
                        <h2 id="order-progress-title">Progress</h2>
                        <p>The customer sees this timeline in their account.</p>
                    </div>
                </div>
                <ol class="timeline">
                    @foreach($order->timeline() as $step)
                        <li class="timeline-step is-{{ $step['state'] }}">
                            <span class="timeline-dot">@if($step['state'] === 'done')@include('components.icon', ['name' => 'check', 'size' => 14])@endif</span>
                            <div><strong>{{ $step['label'] }}</strong><p>{{ $step['description'] }}</p></div>
                        </li>
                    @endforeach
                </ol>
            </section>
        </div>

        <aside class="admin-order-aside">
            <section class="admin-card" aria-labelledby="order-update-title">
                <div class="admin-card-head">
                    <div>
                        <h2 id="order-update-title">Update order</h2>
                        <p>Only sensible transitions are accepted.</p>
                    </div>
                </div>

                @if(empty($nextStatuses))
                    <p class="muted">This order is {{ strtolower($order->statusLabel()) }} and cannot move further.</p>
                @else
                    <form method="post" action="{{ route('api.admin.orders.update', $order) }}" class="form-stack">
                        @csrf
                        @method('patch')

                        <div class="form-field">
                            <label class="field-label" for="status">Next status</label>
                            <select class="select" id="status" name="status" required>
                                @foreach($nextStatuses as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('status')<span class="field-error">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-field">
                            <label class="field-label" for="payment_status">Payment status <span class="field-hint">optional override</span></label>
                            <select class="select" id="payment_status" name="payment_status">
                                <option value="">Keep current ({{ $order->paymentLabel() }})</option>
                                <option value="pending">Pending</option>
                                <option value="paid">Paid</option>
                                <option value="failed">Failed</option>
                                <option value="refunded">Refunded</option>
                            </select>
                            @error('payment_status')<span class="field-error">{{ $message }}</span>@enderror
                        </div>

                        <p class="admin-form-note">Cancelling restores stock once. Paid orders are marked for refund.</p>
                        <button class="button button-primary button-block" type="submit">Apply update</button>
                    </form>
                @endif
            </section>

            <section class="admin-card" aria-labelledby="order-customer-title">
                <div class="admin-card-head">
                    <div>
                        <h2 id="order-customer-title">Customer</h2>
                        <p>Contact and delivery details.</p>
                    </div>
                </div>

                @if($order->user)
                    <a class="customer-chip" href="{{ route('admin.customers.show', $order->user) }}">
                        <span class="avatar">{{ $order->user->displayInitials() }}</span>
                        <div><strong>{{ $order->user->name }}</strong><span>View customer profile</span></div>
                        @include('components.icon', ['name' => 'chevron-right', 'size' => 16])
                    </a>
                @endif

                <address class="address-block">
                    <strong>{{ $order->first_name }} {{ $order->last_name }}</strong>
                    <span>{{ $order->address }}</span>
                    <span>{{ $order->city }}{{ $order->postal_code ? ', '.$order->postal_code : '' }}</span>
                    <a href="tel:{{ $order->phone }}">{{ $order->phone }}</a>
                    <a href="mailto:{{ $order->contact_email }}">{{ $order->contact_email }}</a>
                </address>

                @if($order->notes)
                    <div class="order-notes">
                        <strong>Delivery notes</strong>
                        <p>{{ $order->notes }}</p>
                    </div>
                @endif
            </section>

            <section class="admin-card">
                <h2>Payment</h2>
                <dl class="summary-list">
                    <div><dt>Method</dt><dd>{{ $order->paymentMethodLabel() }}</dd></div>
                    <div><dt>Status</dt><dd>@include('components.status-badge', ['status' => $order->payment_status, 'label' => $order->paymentLabel()])</dd></div>
                    <div><dt>Currency</dt><dd>{{ $order->currency }}</dd></div>
                </dl>
            </section>
        </aside>
    </div>
@endsection
