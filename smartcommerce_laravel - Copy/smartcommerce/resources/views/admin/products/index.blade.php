@extends('layouts.admin')

@section('title', 'Products')

@section('content')
    <div class="admin-page-head">
        <div>
            <span class="eyebrow">Catalogue</span>
            <h1>Products</h1>
            <p>{{ number_format($products->total()) }} products · {{ number_format($featuredCount) }} featured on the storefront.</p>
        </div>
        <a class="button button-primary button-sm" href="{{ route('admin.products.create') }}">@include('components.icon', ['name' => 'plus', 'size' => 16]) Add product</a>
    </div>

    <form class="filter-bar" method="get" action="{{ route('admin.products') }}">
        <div class="search-field filter-bar-search">
            @include('components.icon', ['name' => 'search', 'size' => 17])
            <input class="input" type="search" name="search" value="{{ request('search') }}" placeholder="Search by name or slug" maxlength="180" aria-label="Search products">
        </div>

        <select class="select" name="category" aria-label="Filter by category">
            <option value="">All categories</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>

        <select class="select" name="status" aria-label="Filter by status">
            <option value="">Any status</option>
            <option value="active" @selected(request('status') === 'active')>Active</option>
            <option value="hidden" @selected(request('status') === 'hidden')>Hidden</option>
            <option value="low" @selected(request('status') === 'low')>Low stock</option>
            <option value="out" @selected(request('status') === 'out')>Out of stock</option>
        </select>

        <button class="button button-secondary button-sm" type="submit">Filter</button>
        @if(request()->hasAny(['search', 'category', 'status']))
            <a class="text-link" href="{{ route('admin.products') }}">Reset</a>
        @endif
    </form>

    <section class="admin-card admin-card-flush">
        @if($products->isEmpty())
            <div class="admin-empty">
                @include('components.empty-state', [
                    'icon' => 'box',
                    'title' => 'No products match',
                    'text' => 'Adjust the filters or add a new product to the catalogue.',
                    'actionUrl' => route('admin.products.create'),
                    'actionLabel' => 'Add product',
                    'secondaryUrl' => route('admin.products'),
                    'secondaryLabel' => 'Clear filters',
                ])
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table data-table-products">
                    <thead>
                        <tr>
                            <th scope="col">Product</th>
                            <th scope="col">Category</th>
                            <th scope="col">Price</th>
                            <th scope="col">Stock</th>
                            <th scope="col">Rating</th>
                            <th scope="col">Status</th>
                            <th scope="col"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                            <tr>
                                <td>
                                    <div class="table-product">
                                        <img src="{{ $product->imageUrl() }}" alt="" width="48" height="48" loading="lazy">
                                        <div>
                                            <a class="table-link" href="{{ route('product', $product->id) }}">{{ $product->name }}</a>
                                            <small>{{ $product->is_featured ? 'Featured' : 'Standard listing' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $product->category?->name ?? '—' }}</td>
                                <td>{{ number_format((float) $product->price, 2) }} {{ $store['currency'] }}</td>
                                <td>
                                    <span class="stock-count {{ $product->stock < 1 ? 'is-out' : ($product->stock <= 5 ? 'is-low' : '') }}">{{ $product->stock }}</span>
                                </td>
                                <td>
                                    @if($product->reviewCount() > 0)
                                        @include('components.rating', ['rating' => $product->rating, 'count' => $product->reviewCount(), 'size' => 12])
                                    @else
                                        <span class="muted">—</span>
                                    @endif
                                </td>
                                <td><span class="status-badge {{ $product->is_active ? 'status-positive' : 'status-neutral' }}">{{ $product->is_active ? 'Active' : 'Hidden' }}</span></td>
                                <td>
                                    <div class="table-actions">
                                        <a class="icon-link" href="{{ route('admin.products.edit', $product) }}" aria-label="Edit {{ $product->name }}">@include('components.icon', ['name' => 'edit', 'size' => 16])</a>
                                        <form method="post" action="{{ route('api.admin.products.destroy', $product) }}" onsubmit="return confirm('Delete {{ $product->name }}? This cannot be undone.')">
                                            @csrf
                                            @method('delete')
                                            <button class="icon-link icon-link-danger" type="submit" aria-label="Delete {{ $product->name }}">@include('components.icon', ['name' => 'trash', 'size' => 16])</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $products->links() }}
        @endif
    </section>
@endsection
