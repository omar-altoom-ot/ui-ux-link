@extends('layouts.admin')

@section('title', 'Reviews')

@section('content')
    <div class="admin-page-head">
        <div>
            <span class="eyebrow">Engagement</span>
            <h1>Reviews</h1>
            <p>{{ number_format($pendingCount) }} awaiting approval. Approved reviews appear on product pages and feed the store rating.</p>
        </div>
        <a class="button button-ghost button-sm" href="{{ route('admin.reviews', ['status' => 'pending']) }}">Review queue</a>
    </div>

    <div class="status-tabs" role="navigation" aria-label="Filter reviews">
        <a class="chip-tab {{ ! request('status') ? 'is-active' : '' }}" href="{{ route('admin.reviews') }}">All <span>{{ $reviews->total() }}</span></a>
        <a class="chip-tab {{ request('status') === 'pending' ? 'is-active' : '' }}" href="{{ route('admin.reviews', ['status' => 'pending']) }}">Pending <span>{{ $pendingCount }}</span></a>
        <a class="chip-tab {{ request('status') === 'approved' ? 'is-active' : '' }}" href="{{ route('admin.reviews', ['status' => 'approved']) }}">Approved</a>
    </div>

    @if($reviews->isEmpty())
        @include('components.empty-state', [
            'icon' => 'star',
            'title' => request('status') ? 'Nothing in this queue' : 'No reviews yet',
            'text' => request('status') === 'pending' ? 'The moderation queue is clear.' : 'Customer reviews will appear here after they are submitted.',
            'actionUrl' => route('admin.reviews'),
            'actionLabel' => 'View all reviews',
        ])
    @else
        <div class="review-admin-list">
            @foreach($reviews as $review)
                <article class="admin-card review-admin-card">
                    <header class="review-admin-head">
                        <div class="review-admin-author">
                            <span class="avatar">{{ $review->user?->displayInitials() ?? 'SC' }}</span>
                            <div>
                                <strong>{{ $review->user?->name ?? 'Deleted customer' }}</strong>
                                <span>{{ $review->created_at->format('j M Y, H:i') }}</span>
                            </div>
                        </div>
                        <div class="review-admin-meta">
                            @include('components.rating', ['rating' => $review->rating, 'count' => 1, 'size' => 14])
                            <span class="status-badge {{ $review->is_approved ? 'status-positive' : 'status-pending' }}">{{ $review->is_approved ? 'Approved' : 'Pending' }}</span>
                        </div>
                    </header>

                    <div class="review-admin-body">
                        <span class="product-category">{{ $review->product?->name ?? 'Deleted product' }}</span>
                        @if($review->title)<h2>{{ $review->title }}</h2>@endif
                        <p>{{ $review->body }}</p>
                    </div>

                    <footer class="review-admin-actions">
                        <form method="post" action="{{ route('api.admin.reviews.toggle', $review) }}">
                            @csrf
                            @method('patch')
                            <button class="button button-secondary button-sm" type="submit">{{ $review->is_approved ? 'Hide from storefront' : 'Approve review' }}</button>
                        </form>
                        <form method="post" action="{{ route('api.admin.reviews.destroy', $review) }}" onsubmit="return confirm('Delete this review permanently?')">
                            @csrf
                            @method('delete')
                            <button class="button button-ghost button-sm text-button-danger" type="submit">Delete</button>
                        </form>
                    </footer>
                </article>
            @endforeach
        </div>

        {{ $reviews->links() }}
    @endif
@endsection
