@extends('layouts.admin')

@section('title', 'Edit '.$product->name)

@section('content')
    <div class="admin-page-head">
        <div>
            <span class="eyebrow">Catalogue</span>
            <h1>Edit product</h1>
            <p>{{ $product->name }} · last updated {{ $product->updated_at->diffForHumans() }}</p>
        </div>
        <div class="admin-head-actions">
            <a class="button button-ghost button-sm" href="{{ route('product', $product->id) }}">View on storefront @include('components.icon', ['name' => 'arrow-up-right', 'size' => 15])</a>
            <a class="button button-ghost button-sm" href="{{ route('admin.products') }}">Back to products</a>
        </div>
    </div>

    {{-- Included before the delete form so the page never nests forms. --}}
    @include('admin.products._form')

    <section class="admin-danger-zone">
        <div>
            <strong>Delete this product</strong>
            <p>This removes the listing and its managed image. Existing order snapshots are kept for records.</p>
        </div>
        <form method="post" action="{{ route('api.admin.products.destroy', $product) }}" onsubmit="return confirm('Delete {{ $product->name }}? This cannot be undone.')">
            @csrf
            @method('delete')
            <button class="button button-danger button-sm" type="submit">@include('components.icon', ['name' => 'trash', 'size' => 16]) Delete permanently</button>
        </form>
    </section>
@endsection
