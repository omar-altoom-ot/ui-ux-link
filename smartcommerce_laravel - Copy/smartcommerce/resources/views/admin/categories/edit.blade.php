@extends('layouts.admin')

@section('title', 'Edit '.$category->name)

@section('content')
    <div class="admin-page-head">
        <div>
            <span class="eyebrow">Catalogue</span>
            <h1>Edit category</h1>
            <p>{{ $category->name }} · /{{ $category->slug }}</p>
        </div>
        <a class="button button-ghost button-sm" href="{{ route('admin.categories') }}">@include('components.icon', ['name' => 'arrow-left', 'size' => 16]) Back to categories</a>
    </div>

    <div class="admin-two-col admin-two-col-narrow">
        <section class="admin-card">
            <div class="admin-card-head">
                <div>
                    <h2>Category details</h2>
                    <p>Changing the name regenerates the public URL.</p>
                </div>
            </div>

            <form method="post" action="{{ route('api.admin.categories.update', $category) }}" class="form-stack">
                @csrf
                @method('patch')

                <div class="form-field">
                    <label class="field-label" for="name">Category name</label>
                    <input class="input" id="name" type="text" name="name" value="{{ old('name', $category->name) }}" maxlength="80" required>
                    @error('name')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-field">
                    <label class="field-label" for="description">Description</label>
                    <textarea class="textarea" id="description" name="description" rows="4" maxlength="500">{{ old('description', $category->description) }}</textarea>
                    @error('description')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-actions">
                    <button class="button button-primary" type="submit">Save changes</button>
                    <a class="button button-ghost" href="{{ route('admin.categories') }}">Cancel</a>
                </div>
            </form>
        </section>

        <aside class="admin-card">
            <h2>Category snapshot</h2>
            <dl class="summary-list">
                <div><dt>Products</dt><dd>{{ $category->products()->count() }}</dd></div>
                <div><dt>Active products</dt><dd>{{ $category->activeProducts()->count() }}</dd></div>
                <div><dt>Public URL</dt><dd>/category/{{ $category->slug }}</dd></div>
            </dl>
            <a class="button button-secondary button-block" href="{{ route('category.show', $category) }}">View on storefront @include('components.icon', ['name' => 'arrow-up-right', 'size' => 15])</a>

            <div class="admin-danger-zone">
                <strong>Remove category</strong>
                <p>Products are kept, but become uncategorised.</p>
                <form method="post" action="{{ route('api.admin.categories.destroy', $category) }}" onsubmit="return confirm('Remove {{ $category->name }}? Its products will become uncategorised.')">
                    @csrf
                    @method('delete')
                    <button class="button button-danger button-sm button-block" type="submit">Delete category</button>
                </form>
            </div>
        </aside>
    </div>
@endsection
