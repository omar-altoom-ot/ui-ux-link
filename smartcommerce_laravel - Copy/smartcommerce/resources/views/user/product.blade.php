@extends('layouts.user')

@section('title', $product->name)
@section('meta_description', \Illuminate\Support\Str::limit($product->detail ?: 'Shop '.$product->name.' at '.$store['name'].'.', 150))

@section('content')
    <div class="container">
        @include('components.breadcrumbs', ['items' => array_filter([
            ['label' => 'Shop', 'url' => route('browse')],
            $product->category ? ['label' => $product->category->name, 'url' => route('category.show', $product->category)] : null,
            ['label' => $product->name],
        ])])

        <div class="product-detail">
            <div class="product-gallery">
                <div class="product-gallery-main">
                    <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" width="640" height="560">
                    @if($product->is_featured)
                        <span class="product-flag">@include('components.icon', ['name' => 'star-filled', 'size' => 14]) Staff pick</span>
                    @endif
                </div>
                <div class="product-gallery-notes">
                    <span>@include('components.icon', ['name' => 'leaf', 'size' => 17]) Chosen from the {{ strtolower($product->category?->name ?? 'market') }} aisle</span>
                    <span>@include('components.icon', ['name' => 'shield', 'size' => 17]) Stock checked at checkout</span>
                </div>
            </div>

            <div class="product-detail-body">
                <span class="eyebrow">{{ $product->category?->name ?? 'The market' }}</span>
                <h1>{{ $product->name }}</h1>

                <div class="product-detail-rating">
                    @include('components.rating', ['rating' => $product->rating, 'count' => $product->reviewCount(), 'size' => 16])
                    @if($product->reviewCount() > 0)
                        <a class="text-link" href="#reviews">Read {{ $product->reviewCount() }} {{ \Illuminate\Support\Str::plural('review', $product->reviewCount()) }}</a>
                    @else
                        <span class="muted">Be the first to review this product.</span>
                    @endif
                </div>

                <p class="product-detail-copy" dir="auto">{{ $product->detail ?: 'A thoughtful everyday pick from our shelves, selected for quality and value.' }}</p>

                <div class="product-purchase">
                    <div class="product-price-line">
                        <span class="product-detail-price">{{ number_format((float) $product->price, 2) }}</span>
                        <span class="product-detail-currency">{{ $store['currency'] }}</span>
                        <span class="product-unit-note">per pack</span>
                    </div>

                    @if($product->isOutOfStock())
                        <span class="stock-pill stock-out">@include('components.icon', ['name' => 'ban', 'size' => 15]) Sold out</span>
                    @elseif($product->isLowStock())
                        <span class="stock-pill stock-low">@include('components.icon', ['name' => 'clock', 'size' => 15]) Only {{ $product->stock }} left</span>
                    @else
                        <span class="stock-pill stock-in">@include('components.icon', ['name' => 'check', 'size' => 15]) In stock</span>
                    @endif
                </div>

                <div class="product-buy-row">
                    @auth
                        @can('place-orders')
                            <form method="post" action="{{ route('cart.add') }}" class="product-buy-form">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <div class="quantity-stepper" data-quantity>
                                    <button type="button" data-quantity-down aria-label="Decrease quantity">@include('components.icon', ['name' => 'minus', 'size' => 16])</button>
                                    <input type="number" name="quantity" value="1" min="1" max="{{ max(1, $product->stock) }}" inputmode="numeric" aria-label="Quantity">
                                    <button type="button" data-quantity-up aria-label="Increase quantity">@include('components.icon', ['name' => 'plus', 'size' => 16])</button>
                                </div>
                                <button class="button button-primary" type="submit" @disabled($product->isOutOfStock())>
                                    @include('components.icon', ['name' => 'bag', 'size' => 17])
                                    {{ $product->isOutOfStock() ? 'Sold out' : 'Add to basket' }}
                                </button>
                            </form>
                        @endcan

                        <form method="post" action="{{ route('wishlist.store') }}">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <button class="button button-ghost button-icon-text" type="submit">
                                @include('components.icon', ['name' => 'heart', 'size' => 17])
                                {{ in_array($product->id, $wishlistProductIds, true) ? 'Saved' : 'Save for later' }}
                            </button>
                        </form>
                    @else
                        <a class="button button-primary" href="{{ route('login') }}">Sign in to add to basket</a>
                        <a class="button button-ghost" href="{{ route('register') }}">Create an account</a>
                    @endauth
                </div>

                <dl class="product-facts">
                    <div><dt>Category</dt><dd>{{ $product->category?->name ?? 'Uncategorised' }}</dd></div>
                    <div><dt>Availability</dt><dd>{{ $product->stock > 0 ? $product->stock.' in stock' : 'Currently unavailable' }}</dd></div>
                    <div><dt>Payment</dt><dd>Cash on delivery</dd></div>
                    <div><dt>Delivery</dt><dd>Across {{ $store['address'] }}</dd></div>
                </dl>

                <div class="product-assurance">
                    <span>@include('components.icon', ['name' => 'refresh', 'size' => 18]) Easy cancellation before preparation</span>
                    <span>@include('components.icon', ['name' => 'message', 'size' => 18]) Questions? <a href="{{ route('contact') }}">Talk to us</a></span>
                </div>
            </div>
        </div>

        <section class="section section-reviews" id="reviews" aria-labelledby="reviews-title">
            <div class="reviews-layout">
                <div class="reviews-summary">
                    <span class="eyebrow">What shoppers say</span>
                    <h2 id="reviews-title">Reviews</h2>
                    @include('components.rating', ['rating' => $product->rating, 'count' => $product->reviewCount(), 'size' => 18])
                    <p>Every review is written by a signed-in customer and checked before it appears.</p>

                    @auth
                        <div class="review-form-card">
                            <h3>{{ $ownReview ? 'Update your review' : 'Write a review' }}</h3>
                            @if($ownReview && ! $ownReview->is_approved)
                                <p class="review-pending">@include('components.icon', ['name' => 'clock', 'size' => 15]) Your review is waiting for approval.</p>
                            @endif
                            <form method="post" action="{{ route('reviews.store', $product) }}" class="form-stack">
                                @csrf
                                <div class="form-field">
                                    <label class="field-label" for="rating">Rating</label>
                                    <select class="select" id="rating" name="rating" required>
                                        @for($star = 5; $star >= 1; $star--)
                                            <option value="{{ $star }}" @selected(old('rating', $ownReview?->rating) == $star)>{{ $star }} {{ \Illuminate\Support\Str::plural('star', $star) }}</option>
                                        @endfor
                                    </select>
                                </div>
                                <div class="form-field">
                                    <label class="field-label" for="review-title">Headline <span class="field-hint">optional</span></label>
                                    <input class="input" id="review-title" type="text" name="title" value="{{ old('title', $ownReview?->title) }}" maxlength="120" placeholder="A great everyday pick">
                                </div>
                                <div class="form-field">
                                    <label class="field-label" for="review-body">Your review</label>
                                    <textarea class="textarea" id="review-body" name="body" rows="4" minlength="10" maxlength="2000" required placeholder="What did you like or not like?">{{ old('body', $ownReview?->body) }}</textarea>
                                    @error('body')<span class="field-error">{{ $message }}</span>@enderror
                                </div>
                                <button class="button button-secondary" type="submit">{{ $ownReview ? 'Update review' : 'Submit for approval' }}</button>
                            </form>
                        </div>
                    @else
                        <div class="review-signin">
                            <p>Bought this product? <a href="{{ route('login') }}">Sign in</a> to share your experience.</p>
                        </div>
                    @endauth
                </div>

                <div class="review-list">
                    @forelse($reviews as $review)
                        <article class="review-card">
                            <header>
                                <span class="avatar">{{ $review->user->displayInitials() }}</span>
                                <div>
                                    <strong>{{ $review->user->name }}</strong>
                                    <span>{{ $review->created_at->format('j M Y') }}</span>
                                </div>
                                @include('components.rating', ['rating' => $review->rating, 'count' => 1, 'size' => 13])
                            </header>
                            @if($review->title)<h3>{{ $review->title }}</h3>@endif
                            <p dir="auto">{{ $review->body }}</p>
                        </article>
                    @empty
                        @include('components.empty-state', [
                            'icon' => 'message',
                            'title' => 'No reviews yet',
                            'text' => 'Be the first to tell other shoppers what you thought.',
                        ])
                    @endforelse
                </div>
            </div>
        </section>

        @if($related->isNotEmpty())
            <section class="section" aria-labelledby="related-title">
                <div class="section-head">
                    <div>
                        <span class="eyebrow">Goes well with</span>
                        <h2 id="related-title">You might also like</h2>
                    </div>
                    <a class="section-link" href="{{ $product->category ? route('category.show', $product->category) : route('browse') }}">More from this aisle @include('components.icon', ['name' => 'arrow-right', 'size' => 16])</a>
                </div>
                <div class="product-grid">
                    @foreach($related as $relatedProduct)
                        @include('components.product-card', ['product' => $relatedProduct])
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
