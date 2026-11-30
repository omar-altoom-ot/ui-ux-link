@extends('layouts.user')

@section('title', 'The everyday market')
@section('meta_description', $store['description'])

@section('content')
    <section class="hero">
        <div class="container hero-grid">
            <div class="hero-copy">
                <span class="eyebrow">Your weekly shop, reimagined</span>
                <h1>Good food, <em>thoughtfully</em> gathered.</h1>
                <p class="hero-lede">Fresh produce, pantry staples and the little extras — picked from trusted shelves and delivered across Amman.</p>

                <div class="hero-actions">
                    <a class="button button-primary" href="{{ route('browse') }}">Shop the market @include('components.icon', ['name' => 'arrow-right', 'size' => 17])</a>
                    <a class="button button-ghost" href="{{ route('recommendations') }}">Discover something new</a>
                </div>

                <dl class="hero-stats">
                    <div>
                        <dt>{{ number_format($stats['products']) }}+</dt>
                        <dd>curated products</dd>
                    </div>
                    <div>
                        <dt>{{ number_format($stats['categories']) }}</dt>
                        <dd>market aisles</dd>
                    </div>
                    <div>
                        <dt>{{ number_format($stats['orders']) }}</dt>
                        <dd>orders delivered</dd>
                    </div>
                </dl>
            </div>

            <div class="hero-visual" aria-hidden="true">
                <div class="hero-image">
                    <img src="{{ asset('images/demo/fresh.svg') }}" alt="" width="520" height="420">
                </div>
                <div class="hero-float hero-float-top">
                    <span class="hero-float-icon">@include('components.icon', ['name' => 'leaf', 'size' => 18])</span>
                    <div>
                        <strong>Picked this morning</strong>
                        <span>Fresh aisle · daily</span>
                    </div>
                </div>
                <div class="hero-float hero-float-bottom">
                    <div class="hero-float-avatars">
                        <span class="avatar avatar-sm">LA</span>
                        <span class="avatar avatar-sm">OK</span>
                        <span class="avatar avatar-sm">SA</span>
                    </div>
                    <div>
                        <strong>Loved by local shoppers</strong>
                        <span>4.8 average store rating</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section smart-section" aria-labelledby="smart-list-title">
        <div class="container">
            <div class="smart-panel">
                <div class="smart-copy">
                    <span class="eyebrow eyebrow-light">{{ $aiConfigured ? 'Smart shopping' : 'Smart list demo' }}</span>
                    <h2 id="smart-list-title">Tell us the plan. We will build the basket.</h2>
                    <p>{{ $aiConfigured
                        ? 'Describe a meal or a shop and our assistant will match it to real products in stock.'
                        : 'No AI provider is connected, so this local demo matches your words to real catalogue products. It never invents items or prices.' }}</p>
                    <ul class="smart-points">
                        <li>@include('components.icon', ['name' => 'check', 'size' => 16]) Only real, in-stock products</li>
                        <li>@include('components.icon', ['name' => 'check', 'size' => 16]) Review and edit before adding</li>
                        <li>@include('components.icon', ['name' => 'check', 'size' => 16]) Saved to your account history</li>
                    </ul>
                </div>

                <div class="smart-form-wrap">
                    @if(session('question'))
                        <div class="smart-question" role="status">
                            <span class="smart-question-icon">@include('components.icon', ['name' => 'spark', 'size' => 18])</span>
                            <div>
                                <strong>{{ session('question') }}</strong>
                                <span>Add the detail below and we will finish the list.</span>
                            </div>
                        </div>
                    @endif

                    @auth
                    <p class="smart-limit">Up to 3 requests per day. Resets at midnight, Amman time. Each submitted request counts.</p>
                    @error('prompt')<p class="field-error" role="alert">{{ $message }}</p>@enderror
                    <form method="post" action="{{ route('smart-list') }}" class="smart-form">
                        @csrf
                        <label class="field-label" for="smart-prompt">What are you planning?</label>
                        <textarea class="textarea smart-textarea" id="smart-prompt" name="prompt" rows="3" maxlength="1000" required value="{{ old('prompt') }}" placeholder="A family dinner for four, or the basics for the week…">{{ old('prompt') }}</textarea>
                        <div class="smart-form-footer">
                            <div class="form-field">
                        <label class="field-label" for="servings">Servings</label>
                                <input class="input" id="servings" type="number" name="servings" min="1" max="100" value="{{ old('servings') }}" inputmode="numeric">
                            </div>
                            <button class="button button-light" type="submit">@include('components.icon', ['name' => 'spark', 'size' => 17]) Build my list</button>
                        </div>
                    </form>
                    @else
                    <p class="smart-limit">Sign in to build your shopping list. Each account gets 3 requests per day.</p>
                    <a class="button button-light" href="{{ route('login') }}">Sign in</a>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    <section class="section" aria-labelledby="category-title">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Browse the aisles</span>
                    <h2 id="category-title">Everything in its place.</h2>
                    <p>From the morning bakery run to the late-night snack cupboard.</p>
                </div>
                <a class="section-link" href="{{ route('categories.index') }}">All categories @include('components.icon', ['name' => 'arrow-right', 'size' => 16])</a>
            </div>

            <div class="category-grid">
                @foreach($categories as $category)
                    <a class="category-card" href="{{ route('category.show', $category) }}">
                        <span class="category-icon">@include('components.icon', ['name' => $category->iconName(), 'size' => 24])</span>
                        <span class="category-card-body">
                            <strong>{{ $category->name }}</strong>
                            <span>{{ number_format($category->active_products_count) }} {{ \Illuminate\Support\Str::plural('product', $category->active_products_count) }}</span>
                        </span>
                        <span class="category-arrow">@include('components.icon', ['name' => 'arrow-up-right', 'size' => 17])</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section-alt" aria-labelledby="featured-title">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow">On the shelf today</span>
                    <h2 id="featured-title">Staff picks worth a spot in the basket.</h2>
                    <p>Small-batch favourites, everyday heroes and a few new arrivals.</p>
                </div>
                <a class="section-link" href="{{ route('browse', ['sort' => 'popular']) }}">Shop all products @include('components.icon', ['name' => 'arrow-right', 'size' => 16])</a>
            </div>

            <div class="product-grid">
                @foreach($featured as $product)
                    @include('components.product-card', ['product' => $product])
                @endforeach
            </div>
        </div>
    </section>

    <section class="section" aria-labelledby="arrivals-title">
        <div class="container split-section">
            <div class="split-copy">
                <span class="eyebrow">Just landed</span>
                <h2 id="arrivals-title">New to the shelves.</h2>
                <p>We add a handful of new products each week. If something catches your eye, save it to your wishlist before it sells out.</p>
                <a class="button button-secondary" href="{{ route('browse', ['sort' => 'latest']) }}">See the latest arrivals</a>
            </div>

            <div class="arrival-list">
                @foreach($newArrivals as $product)
                    <a class="arrival-card" href="{{ route('product', $product->id) }}">
                        <img src="{{ $product->imageUrl() }}" alt="" loading="lazy" width="120" height="120">
                        <div>
                            <span class="product-category">{{ $product->category?->name ?? 'The market' }}</span>
                            <strong>{{ $product->name }}</strong>
                            <span class="arrival-price">{{ number_format((float) $product->price, 2) }} {{ $store['currency'] }}</span>
                        </div>
                        @include('components.icon', ['name' => 'chevron-right', 'size' => 17])
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section-cta" aria-labelledby="cta-title">
        <div class="container cta-panel">
            <div>
                <span class="eyebrow eyebrow-light">Not sure where to start?</span>
                <h2 id="cta-title">Let the week plan itself.</h2>
                <p>Tell us how many people you are feeding and what you enjoy. We will suggest a realistic, shoppable list from the catalogue.</p>
            </div>
            <div class="cta-actions">
                <a class="button button-light" href="{{ route('recommendations') }}">Open Discover</a>
                <a class="button button-outline-light" href="{{ route('contact') }}">Ask the team</a>
            </div>
        </div>
    </section>

    <section class="trust-strip" aria-label="Why shop with us">
        <div class="container trust-grid">
            <div class="trust-item">
                <span>@include('components.icon', ['name' => 'truck', 'size' => 21])</span>
                <div><strong>Local delivery</strong><span>Tracked from basket to door</span></div>
            </div>
            <div class="trust-item">
                <span>@include('components.icon', ['name' => 'shield', 'size' => 21])</span>
                <div><strong>Secure checkout</strong><span>Cash on delivery, no card details stored</span></div>
            </div>
            <div class="trust-item">
                <span>@include('components.icon', ['name' => 'leaf', 'size' => 21])</span>
                <div><strong>Real inventory</strong><span>Stock checked again when you order</span></div>
            </div>
            <div class="trust-item">
                <span>@include('components.icon', ['name' => 'message', 'size' => 21])</span>
                <div><strong>Human support</strong><span>{{ $store['support_hours'] }}</span></div>
            </div>
        </div>
    </section>
@endsection
