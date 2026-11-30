@extends('layouts.admin')

@section('title', 'Activity')

@section('content')
    <div class="admin-page-head">
        <div>
            <span class="eyebrow">Engagement</span>
            <h1>Activity</h1>
            <p>Everything that may need a human decision, gathered in one place.</p>
        </div>
        <span class="badge">{{ $newOrders->count() + $pendingReviews->count() + $unreadMessages->count() }} open items</span>
    </div>

    <div class="activity-grid">
        <section class="admin-card" aria-labelledby="activity-orders-title">
            <div class="admin-card-head">
                <div>
                    <h2 id="activity-orders-title">New orders</h2>
                    <p>Awaiting confirmation.</p>
                </div>
                <a class="text-link" href="{{ route('admin.orders', ['status' => 'new']) }}">All new</a>
            </div>

            @forelse($newOrders as $order)
                <a class="activity-row" href="{{ route('admin.orders.show', $order) }}">
                    <span class="attention-icon">@include('components.icon', ['name' => 'receipt', 'size' => 17])</span>
                    <div>
                        <strong>{{ $order->order_number }}</strong>
                        <span>{{ $order->user?->name ?? $order->first_name.' '.$order->last_name }} · {{ number_format((float) $order->total, 2) }} {{ $order->currency }}</span>
                    </div>
                    <time>{{ $order->created_at->diffForHumans() }}</time>
                </a>
            @empty
                <p class="muted">No unconfirmed orders.</p>
            @endforelse
        </section>

        <section class="admin-card" aria-labelledby="activity-reviews-title">
            <div class="admin-card-head">
                <div>
                    <h2 id="activity-reviews-title">Review queue</h2>
                    <p>Waiting for moderation.</p>
                </div>
                <a class="text-link" href="{{ route('admin.reviews', ['status' => 'pending']) }}">All pending</a>
            </div>

            @forelse($pendingReviews as $review)
                <a class="activity-row" href="{{ route('admin.reviews', ['status' => 'pending']) }}">
                    <span class="attention-icon">@include('components.icon', ['name' => 'star', 'size' => 17])</span>
                    <div>
                        <strong>{{ $review->product?->name ?? 'Deleted product' }}</strong>
                        <span>{{ $review->user?->name ?? 'Unknown customer' }} · {{ $review->rating }}/5</span>
                    </div>
                    <time>{{ $review->created_at->diffForHumans() }}</time>
                </a>
            @empty
                <p class="muted">The moderation queue is clear.</p>
            @endforelse
        </section>

        <section class="admin-card" aria-labelledby="activity-messages-title">
            <div class="admin-card-head">
                <div>
                    <h2 id="activity-messages-title">Unread messages</h2>
                    <p>From the storefront contact form.</p>
                </div>
                <a class="text-link" href="{{ route('admin.messages', ['status' => 'unread']) }}">Open inbox</a>
            </div>

            @forelse($unreadMessages as $message)
                <a class="activity-row" href="{{ route('admin.messages', ['status' => 'unread']) }}">
                    <span class="attention-icon">@include('components.icon', ['name' => 'message', 'size' => 17])</span>
                    <div>
                        <strong>{{ $message->subject ?: 'No subject' }}</strong>
                        <span>{{ $message->name }} · {{ \Illuminate\Support\Str::limit($message->message, 60) }}</span>
                    </div>
                    <time>{{ $message->created_at->diffForHumans() }}</time>
                </a>
            @empty
                <p class="muted">No unread messages.</p>
            @endforelse
        </section>

        <section class="admin-card" aria-labelledby="activity-stock-title">
            <div class="admin-card-head">
                <div>
                    <h2 id="activity-stock-title">Low stock</h2>
                    <p>Five units or fewer.</p>
                </div>
                <a class="text-link" href="{{ route('admin.products', ['status' => 'low']) }}">Manage stock</a>
            </div>

            @forelse($lowStock as $product)
                <a class="activity-row" href="{{ route('admin.products.edit', $product) }}">
                    <span class="attention-icon attention-warn">@include('components.icon', ['name' => 'box', 'size' => 17])</span>
                    <div>
                        <strong>{{ $product->name }}</strong>
                        <span>{{ $product->category?->name ?? 'Uncategorised' }} · {{ number_format((float) $product->price, 2) }} {{ $store['currency'] }}</span>
                    </div>
                    <span class="stock-count {{ $product->stock < 1 ? 'is-out' : 'is-low' }}">{{ $product->stock }} left</span>
                </a>
            @empty
                <p class="muted">All active products are comfortably in stock.</p>
            @endforelse
        </section>
    </div>
@endsection
