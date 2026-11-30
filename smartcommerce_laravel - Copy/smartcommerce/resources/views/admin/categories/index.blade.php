@extends('layouts.admin')

@section('title', 'Categories')

@section('content')
    <div class="admin-page-head">
        <div>
            <span class="eyebrow">Catalogue</span>
            <h1>Categories</h1>
            <p>{{ $categories->count() }} aisles. Products in a deleted category are kept and become uncategorised.</p>
        </div>
    </div>

    <div class="admin-two-col">
        <section class="admin-card admin-card-flush" aria-labelledby="category-list-title">
            <div class="admin-card-head admin-card-head-padded">
                <div>
                    <h2 id="category-list-title">All categories</h2>
                    <p>Name, description and product counts.</p>
                </div>
            </div>

            @if($categories->isEmpty())
                <div class="admin-empty">
                    @include('components.empty-state', [
                        'icon' => 'tag',
                        'title' => 'No categories yet',
                        'text' => 'Add the first aisle using the form beside this list.',
                    ])
                </div>
            @else
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr><th scope="col">Category</th><th scope="col">Products</th><th scope="col">Active</th><th scope="col"><span class="sr-only">Actions</span></th></tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $category)
                                <tr>
                                    <td>
                                        <div class="table-product">
                                            <span class="category-icon category-icon-sm">@include('components.icon', ['name' => $category->iconName(), 'size' => 17])</span>
                                            <div>
                                                <strong>{{ $category->name }}</strong>
                                                <small>/{{ $category->slug }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $category->products_count }}</td>
                                    <td>{{ $category->active_products_count }}</td>
                                    <td>
                                        <div class="table-actions">
                                            <a class="icon-link" href="{{ route('admin.categories.edit', $category) }}" aria-label="Edit {{ $category->name }}">@include('components.icon', ['name' => 'edit', 'size' => 16])</a>
                                            <form method="post" action="{{ route('api.admin.categories.destroy', $category) }}" onsubmit="return confirm('Remove {{ $category->name }}? Its products will become uncategorised.')">
                                                @csrf
                                                @method('delete')
                                                <button class="icon-link icon-link-danger" type="submit" aria-label="Delete {{ $category->name }}">@include('components.icon', ['name' => 'trash', 'size' => 16])</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <aside class="admin-card" aria-labelledby="add-category-title">
            <div class="admin-card-head">
                <div>
                    <h2 id="add-category-title">Add a category</h2>
                    <p>New aisles appear on the storefront as soon as they have active products.</p>
                </div>
            </div>

            <form method="post" action="{{ route('api.admin.categories.store') }}" class="form-stack">
                @csrf
                <div class="form-field">
                    <label class="field-label" for="name">Category name</label>
                    <input class="input" id="name" type="text" name="name" value="{{ old('name') }}" maxlength="80" required placeholder="e.g. Household">
                    @error('name')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-field">
                    <label class="field-label" for="description">Description <span class="field-hint">optional</span></label>
                    <textarea class="textarea" id="description" name="description" rows="3" maxlength="500" placeholder="A short line shown on the category page.">{{ old('description') }}</textarea>
                    @error('description')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <button class="button button-primary button-block" type="submit">Add category</button>
            </form>
        </aside>
    </div>
@endsection
