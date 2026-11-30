@extends('layouts.user')

@section('title', request('search') ? 'Search: '.request('search') : ($activeCategory?->name ?? 'Shop everything'))
@section('meta_description', 'Browse fresh produce, pantry staples, drinks, snacks and more at '.$store['name'].'.')

@section('content')
    <div class="container">
        @include('components.breadcrumbs', ['items' => array_filter([
            ['label' => 'Shop', 'url' => route('browse')],
            $activeCategory ? ['label' => $activeCategory->name] : null,
        ])])

        <header class="page-head page-head-split">
            <div>
                <span class="eyebrow">{{ $activeCategory ? 'Aisle' : 'The whole market' }}</span>
                <h1>{{ $activeCategory?->name ?? (request('search') ? 'Results for “'.request('search').'”' : 'Shop everything') }}</h1>
                <p>{{ $activeCategory?->description ?: 'Filter by aisle, price and availability to find exactly what belongs in your basket.' }}</p>
            </div>
            <div class="page-head-aside page-head-count">
                <strong>{{ number_format($products->total()) }}</strong>
                <span>{{ \Illuminate\Support\Str::plural('product', $products->total()) }} available</span>
            </div>
        </header>

        <div class="collection-layout" id="market-list" data-list-region>
            <aside class="filter-sidebar" aria-label="Product filters">
                <form class="filter-panel" method="get" action="{{ route('browse') }}" data-list-form>
                    <div class="filter-head">
                        <h2>@include('components.icon', ['name' => 'filter', 'size' => 18]) Filters</h2>
                        @if(request()->hasAny(['search', 'category', 'min_price', 'max_price', 'sort', 'in_stock']))
                            <a class="text-link" href="{{ route('browse') }}">Reset</a>
                        @endif
                    </div>

                    <div class="filter-group">
                        <label class="field-label" for="filter-search">Search</label>
                        <div class="search-field">
                            @include('components.icon', ['name' => 'search', 'size' => 17])
                            <input class="input" id="filter-search" type="search" name="search" value="{{ request('search') }}" maxlength="180" placeholder="Milk, rice, bread…">
                        </div>
                    </div>

                    <div class="filter-group">
                        <label class="field-label" for="filter-category">Category</label>
                        <select class="select" id="filter-category" name="category">
                            <option value="">All categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>
                                    {{ $category->name }} ({{ $category->products_count }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="filter-group">
                        <span class="field-label">Price range</span>
                        <div class="price-range">
                            <input class="input" type="number" name="min_price" value="{{ request('min_price') }}" min="0" step="0.01" placeholder="Min" inputmode="decimal" aria-label="Minimum price">
                            <span>to</span>
                            <input class="input" type="number" name="max_price" value="{{ request('max_price') }}" min="0" step="0.01" placeholder="Max" inputmode="decimal" aria-label="Maximum price">
                        </div>
                    </div>

                    <div class="filter-group">
                        <label class="field-label" for="filter-sort">Sort by</label>
                        <select class="select" id="filter-sort" name="sort">
                            <option value="latest" @selected(request('sort', 'latest') === 'latest')>Newest first</option>
                            <option value="popular" @selected(request('sort') === 'popular')>Most popular</option>
                            <option value="price_asc" @selected(request('sort') === 'price_asc')>Price: low to high</option>
                            <option value="price_desc" @selected(request('sort') === 'price_desc')>Price: high to low</option>
                            <option value="name" @selected(request('sort') === 'name')>Name: A–Z</option>
                        </select>
                    </div>

                    <label class="checkbox-row filter-check">
                        <input type="checkbox" name="in_stock" value="1" @checked(request()->boolean('in_stock'))>
                        <span>In stock only</span>
                    </label>

                    <button class="button button-primary button-block" type="submit">Apply filters</button>
                </form>

                <div class="filter-note">
                    <span>@include('components.icon', ['name' => 'leaf', 'size' => 18])</span>
                    <p>Stock is checked again at checkout, so what you see is what we can pack.</p>
                </div>
            </aside>

            <section class="collection-main" aria-labelledby="collection-title">
                <div class="list-toolbar">
                    <div class="collection-heading">
                        <h2 id="collection-title">{{ $activeCategory?->name ?? (request('search') ? 'Matching products' : 'All products') }}</h2>
                        <p>Showing {{ $products->count() }} of {{ $products->total() }}</p>
                    </div>
                    <div class="list-state" aria-live="polite">
                        <span class="list-loader" hidden>
                            <span class="spinner" aria-hidden="true"></span> Updating results…
                        </span>
                        <span class="list-error" role="alert" hidden></span>
                    </div>
                </div>

                @php
                    $activeFilters = collect([
                        request('search') ? 'Search: '.request('search') : null,
                        $activeCategory?->name,
                        request('min_price') ? 'From '.request('min_price') : null,
                        request('max_price') ? 'Up to '.request('max_price') : null,
                        request()->boolean('in_stock') ? 'In stock' : null,
                    ])->filter();
                @endphp

                @if($activeFilters->isNotEmpty())
                    <div class="active-filters">
                        @foreach($activeFilters as $filter)
                            <span class="chip">{{ $filter }}</span>
                        @endforeach
                        <a class="text-link" href="{{ route('browse') }}">Clear all</a>
                    </div>
                @endif

                @if($products->isEmpty())
                    @include('components.empty-state', [
                        'icon' => 'search',
                        'title' => 'No products match those filters',
                        'text' => 'Try a different aisle, widen the price range, or reset the filters to see the full market.',
                        'actionUrl' => route('browse'),
                        'actionLabel' => 'Reset filters',
                        'secondaryUrl' => route('recommendations'),
                        'secondaryLabel' => 'Browse recommendations',
                    ])
                @else
                    <div class="product-grid product-grid-collection">
                        @foreach($products as $product)
                            @include('components.product-card', ['product' => $product])
                        @endforeach
                    </div>

                    {{ $products->links() }}
                @endif
            </section>
        </div>
    </div>
@endsection
