@extends('layouts.admin')

@section('title', 'Add product')

@section('content')
    <div class="admin-page-head">
        <div>
            <span class="eyebrow">Catalogue</span>
            <h1>Add a product</h1>
            <p>Create a new listing and choose whether it appears on the storefront.</p>
        </div>
        <a class="button button-ghost button-sm" href="{{ route('admin.products') }}">@include('components.icon', ['name' => 'arrow-left', 'size' => 16]) Back to products</a>
    </div>

    @include('admin.products._form')
@endsection
