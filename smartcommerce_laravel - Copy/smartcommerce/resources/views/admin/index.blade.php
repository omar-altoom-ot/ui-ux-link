@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="admin-page-head">
        <div>
            <span class="eyebrow">Overview</span>
            <h1>Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 18 ? 'afternoon' : 'evening') }}, {{ explode(' ', auth()->user()->name)[0] }}.</h1>
            <p>Here is how the store is doing today.</p>
        </div>
        <div class="admin-head-actions">
            <a class="button button-ghost button-sm" href="{{ route('admin.orders', ['status' => 'new']) }}">New orders <span class="button-count">{{ $newOrderCount }}</span></a>
            <a class="button button-primary button-sm" href="{{ route('admin.products.create') }}">@include('components.icon', ['name' => 'plus', 'size' => 16]) Add product</a>
        </div>
    </div>

    <div class="metric-grid">
        <article class="metric-card">
            <span class="metric-icon">@include('components.icon', ['name' => 'receipt', 'size' => 20])</span>
            <div>
                <span>Total orders</span>
                <strong>{{ number_format($orderCount) }}</strong>
                <small>{{ $newOrderCount }} awaiting confirmation</small>
            </div>
        </article>
        <article class="metric-card">
            <span class="metric-icon">@include('components.icon', ['name' => 'chart', 'size' => 20])</span>
            <div>
                <span>Paid sales</span>
                <strong>{{ number_format($sales, 2) }} <em>{{ $store['currency'] }}</em></strong>
                <small>{{ number_format($averageOrder, 2) }} average order</small>
            </div>
        </article>
        <article class="metric-card">
            <span class="metric-icon">@include('components.icon', ['name' => 'users', 'size' => 20])</span>
            <div>
                <span>Customers</span>
                <strong>{{ number_format($customerCount) }}</strong>
                <small>Registered shopper accounts</small>
            </div>
        </article>
        <article class="metric-card">
            <span class="metric-icon">@include('components.icon', ['name' => 'alert', 'size' => 20])</span>
            <div>
                <span>Needs attention</span>
                <strong>{{ number_format($lowStockCount) }}</strong>
                <small>Low or out-of-stock products</small>
            </div>
        </article>
    </div>

    <div class="admin-dashboard-grid">
        <section class="admin-card chart-card" aria-labelledby="chart-title">
            <div class="admin-card-head">
                <div>
                    <h2 id="chart-title">Last seven days</h2>
                    <p>Paid revenue and order volume.</p>
                </div>
                <span class="badge">{{ number_format($chart->sum('orders')) }} orders</span>
            </div>

            <div class="bar-chart" role="img" aria-label="Bar chart of revenue for the last seven days">
                @foreach($chart as $day)
                    <div class="bar-column">
                        <span class="bar-value">{{ number_format($day['revenue'], 0) }}</span>
                        <div class="bar-track">
                            <span class="bar" style="height: {{ max(3, round($day['revenue'] / $maxRevenue * 100)) }}%"></span>
                        </div>
                        <span class="bar-label">{{ $day['label'] }}</span>
                        <span class="bar-meta">{{ $day['orders'] }} ord.</span>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="admin-card" aria-labelledby="top-products-title">
            <div class="admin-card-head">
                <div>
                    <h2 id="top-products-title">Top products</h2>
                    <p>By units sold across all orders.</p>
                </div>
            </div>

            @forelse($topProducts as $product)
                <div class="rank-row">
                    <span class="rank-number">{{ $loop->iteration }}</span>
                    <div class="rank-body">
                        <strong>{{ $product->product_name }}</strong>
                        <span>{{ number_format($product->sold) }} sold</span>
                    </div>
                    <span class="rank-value">{{ number_format((float) $product->revenue, 2) }} {{ $store['currency'] }}</span>
                </div>
            @empty
                <p class="muted">No sales recorded yet.</p>
            @endforelse
        </section>
    </div>

    <div class="admin-dashboard-grid admin-dashboard-grid-wide">
        <section class="admin-card" aria-labelledby="recent-orders-title">
            <div class="admin-card-head">
                <div>
                    <h2 id="recent-orders-title">Recent orders</h2>
                    <p>Newest first across the whole store.</p>
                </div>
                <a class="text-link" href="{{ route('admin.orders') }}">All orders</a>
            </div>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr><th scope="col">Order</th><th scope="col">Customer</th><th scope="col">Items</th><th scope="col">Total</th><th scope="col">Status</th><th scope="col"><span class="sr-only">View</span></th></tr>
                    </thead>
                    <tbody>
                        @foreach($recentOrders as $order)
                            <tr>
                                <td><a class="table-link" href="{{ route('admin.orders.show', $order) }}">{{ $order->order_number }}</a><small>{{ $order->created_at->diffForHumans() }}</small></td>
                                <td>{{ $order->user?->name ?? $order->first_name.' '.$order->last_name }}<small>{{ $order->contact_email }}</small></td>
                                <td>{{ $order->items_count }}</td>
                                <td>{{ number_format((float) $order->total, 2) }} {{ $order->currency }}</td>
                                <td>@include('components.status-badge', ['status' => $order->status, 'label' => $order->statusLabel()])</td>
                                <td><a class="icon-link" href="{{ route('admin.orders.show', $order) }}" aria-label="View order {{ $order->order_number }}">@include('components.icon', ['name' => 'chevron-right', 'size' => 16])</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section class="admin-card" aria-labelledby="attention-title">
            <div class="admin-card-head">
                <div>
                    <h2 id="attention-title">Needs attention</h2>
                    <p>Stock and moderation queue.</p>
                </div>
            </div>

            <div class="attention-list">
                <a class="attention-row" href="{{ route('admin.products', ['status' => 'low']) }}">
                    <span class="attention-icon attention-warn">@include('components.icon', ['name' => 'box', 'size' => 17])</span>
                    <div><strong>{{ $lowStockCount }} low-stock products</strong><span>At or below five units</span></div>
                    @include('components.icon', ['name' => 'chevron-right', 'size' => 16])
                </a>
                <a class="attention-row" href="{{ route('admin.reviews', ['status' => 'pending']) }}">
                    <span class="attention-icon">@include('components.icon', ['name' => 'star', 'size' => 17])</span>
                    <div><strong>{{ $pendingReviewCount }} reviews waiting</strong><span>Approve or hide submissions</span></div>
                    @include('components.icon', ['name' => 'chevron-right', 'size' => 16])
                </a>
                <a class="attention-row" href="{{ route('admin.messages', ['status' => 'unread']) }}">
                    <span class="attention-icon">@include('components.icon', ['name' => 'message', 'size' => 17])</span>
                    <div><strong>{{ $unreadMessageCount }} unread messages</strong><span>From the contact form</span></div>
                    @include('components.icon', ['name' => 'chevron-right', 'size' => 16])
                </a>
            </div>

            <h3 class="attention-subtitle">Low stock</h3>
            @forelse($lowStock as $product)
                <div class="stock-row">
                    <div>
                        <strong>{{ $product->name }}</strong>
                        <span>{{ $product->category?->name ?? 'Uncategorised' }}</span>
                    </div>
                    <span class="stock-count {{ $product->stock < 1 ? 'is-out' : '' }}">{{ $product->stock }} left</span>
                </div>
            @empty
                <p class="muted">All active products are comfortably in stock.</p>
            @endforelse
        </section>
    </div>

    <div class="admin-dashboard-grid">
        <section class="admin-card" aria-labelledby="pending-reviews-title">
            <div class="admin-card-head">
                <div>
                    <h2 id="pending-reviews-title">Review queue</h2>
                    <p>Newest submissions awaiting moderation.</p>
                </div>
                <a class="text-link" href="{{ route('admin.reviews') }}">Open reviews</a>
            </div>

            @forelse($pendingReviews as $review)
                <div class="moderation-row">
                    <span class="avatar">{{ $review->user?->displayInitials() ?? 'SC' }}</span>
                    <div>
                        <strong>{{ $review->product?->name ?? 'Deleted product' }}</strong>
                        <span>{{ $review->user?->name ?? 'Unknown customer' }} · {{ $review->rating }}/5</span>
                        <p>{{ \Illuminate\Support\Str::limit($review->body, 90) }}</p>
                    </div>
                </div>
            @empty
                <p class="muted">Nothing waiting. The queue is clear.</p>
            @endforelse
        </section>

        <section class="admin-card" aria-labelledby="messages-title">
            <div class="admin-card-head">
                <div>
                    <h2 id="messages-title">Unread messages</h2>
                    <p>Recent contact form submissions.</p>
                </div>
                <a class="text-link" href="{{ route('admin.messages') }}">Inbox</a>
            </div>

            @forelse($messages as $message)
                <a class="message-preview" href="{{ route('admin.messages') }}">
                    <div class="message-preview-head">
                        <strong>{{ $message->name }}</strong>
                        <time>{{ $message->created_at->diffForHumans() }}</time>
                    </div>
                    <span>{{ $message->subject ?: 'No subject' }}</span>
                    <p>{{ \Illuminate\Support\Str::limit($message->message, 100) }}</p>
                </a>
            @empty
                <p class="muted">No unread messages.</p>
            @endforelse
        </section>
    </div>
@endsection
