@extends('layouts.user')

@section('title', 'Categories')
@section('meta_description', 'Browse every aisle at '.$store['name'].' — fresh, dairy, pantry, meat, drinks, snacks, bakery and frozen.')

@section('content')
    <div class="container">
        @include('components.breadcrumbs', ['items' => [['label' => 'Categories']]])

        <header class="page-head">
            <span class="eyebrow">Every aisle, in one place</span>
            <h1>Shop by category</h1>
            <p>Eight carefully edited aisles — from the morning bakery to the freezer drawer.</p>
        </header>

        <div class="category-showcase">
            @foreach($categories as $category)
                <article class="category-showcase-card">
                    <div class="category-showcase-media">
                        <img src="{{ $category->imageUrl() }}" alt="" loading="lazy" width="420" height="260">
                        <span class="category-showcase-icon">@include('components.icon', ['name' => $category->iconName(), 'size' => 20])</span>
                    </div>
                    <div class="category-showcase-body">
                        <span class="product-category">{{ number_format($category->active_products_count) }} {{ \Illuminate\Support\Str::plural('product', $category->active_products_count) }}</span>
                        <h2><a href="{{ route('category.show', $category) }}">{{ $category->name }}</a></h2>
                        <p>{{ $category->description ?: 'Everyday picks from the '.strtolower($category->name).' aisle, chosen for quality and value.' }}</p>
                        <a class="button button-secondary button-sm" href="{{ route('category.show', $category) }}">Shop {{ strtolower($category->name) }} @include('components.icon', ['name' => 'arrow-right', 'size' => 15])</a>
                    </div>
                </article>
            @endforeach
        </div>

        <section class="category-help">
            <div>
                <span class="eyebrow">Cannot find something?</span>
                <h2>Tell us what is missing from the shelves.</h2>
            </div>
            <a class="button button-primary" href="{{ route('contact') }}">Request a product</a>
        </section>
    </div>
@endsection
