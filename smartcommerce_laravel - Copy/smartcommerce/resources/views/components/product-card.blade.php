@php
    $rating = $product->rating;
    $reviewCount = $product->reviewCount();
    $inWishlist = in_array($product->id, $wishlistProductIds ?? [], true);
    $outOfStock = $product->isOutOfStock();
@endphp
<article class="product-card">
    <div class="product-media">
        <a href="{{ route('product', $product->id) }}" class="product-image-link" tabindex="-1" aria-hidden="true">
            <img src="{{ $product->imageUrl() }}" alt="" loading="lazy" width="360" height="280">
        </a>
        <span class="product-tag {{ $outOfStock ? 'product-tag--sold' : ($product->isLowStock() ? 'product-tag--low' : '') }}">
            {{ $outOfStock ? 'Sold out' : ($product->isLowStock() ? 'Only '.$product->stock.' left' : ($product->is_featured ? 'Staff pick' : ($product->category?->name ?? 'Market pick'))) }}
        </span>
        @auth
            <form class="product-wishlist" method="post" action="{{ route('wishlist.store') }}">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <button type="submit" class="{{ $inWishlist ? 'is-saved' : '' }}" aria-label="{{ $inWishlist ? 'Remove '.$product->name.' from wishlist' : 'Save '.$product->name.' to wishlist' }}">
                    @include('components.icon', ['name' => 'heart', 'size' => 17])
                </button>
            </form>
        @endauth
    </div>
    <div class="product-body">
        <span class="product-category">{{ $product->category?->name ?? 'The market' }}</span>
        <h3 class="product-title"><a href="{{ route('product', $product->id) }}" dir="auto">{{ $product->name }}</a></h3>
        <p class="product-description" dir="auto">{{ \Illuminate\Support\Str::limit($product->detail ?: 'A thoughtful everyday pick from our shelves.', 82) }}</p>
        <div class="product-rating" aria-label="{{ $reviewCount > 0 ? 'Rated '.$rating.' out of 5' : 'No reviews yet' }}">
            @if($reviewCount > 0)
                <span class="stars" aria-hidden="true">
                    @for($i = 1; $i <= 5; $i++)
                        @include('components.icon', ['name' => $i <= round($rating) ? 'star-filled' : 'star', 'size' => 13])
                    @endfor
                </span>
                <span>{{ number_format($rating, 1) }} <small>({{ $reviewCount }})</small></span>
            @else
                <span class="product-new">New arrival</span>
            @endif
        </div>
        <div class="product-footer">
            <div class="price">
                <strong>{{ number_format((float) $product->price, 2) }}</strong>
                <span>{{ $store['currency'] }}</span>
            </div>
            @if(auth()->guest() || auth()->user()->can('place-orders'))
                <form method="post" action="{{ route('cart.add') }}">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="quantity" value="1">
                    <button class="add-button" @disabled($outOfStock) aria-label="Add {{ $product->name }} to basket">
                        @include('components.icon', ['name' => 'plus', 'size' => 16])
                        <span>{{ $outOfStock ? 'Sold out' : 'Add' }}</span>
                    </button>
                </form>
            @endif
        </div>
    </div>
</article>
