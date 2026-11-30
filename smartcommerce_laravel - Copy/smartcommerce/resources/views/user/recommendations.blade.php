@extends('layouts.user')

@section('title', 'Discover')
@section('meta_description', 'Fresh recommendations and seasonal picks from the SmartCommerce shelves.')

@section('content')
    <div class="container">
        @include('components.breadcrumbs', ['items' => [['label' => 'Discover']]])

        <header class="discover-hero">
            <div>
                <span class="eyebrow">A little inspiration</span>
                <h1>Discover something for the week.</h1>
                <p>A rolling shelf of new arrivals, reliable staples and products our shoppers keep coming back to.</p>
                <div class="hero-actions">
                    <a class="button button-primary" href="{{ route('browse', ['sort' => 'popular']) }}">Shop the most popular</a>
                    <a class="button button-ghost" href="{{ route('home') }}#smart-list-title">Build a smart list</a>
                </div>
            </div>
            <div class="discover-art" aria-hidden="true">
                <img src="{{ asset('images/demo/basket.svg') }}" alt="" width="360" height="320">
            </div>
        </header>

        <div class="discover-chips">
            @foreach($categories as $category)
                <a class="chip" href="{{ route('category.show', $category) }}">@include('components.icon', ['name' => $category->iconName(), 'size' => 15]) {{ $category->name }}</a>
            @endforeach
        </div>

        <section class="section" aria-labelledby="discover-grid-title">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Fresh on the shelf</span>
                    <h2 id="discover-grid-title">Ideas for your basket</h2>
                    <p>Everything here is active and in stock right now.</p>
                </div>
                <span class="section-link">{{ $recommendations->total() }} products</span>
            </div>

            @if($recommendations->isEmpty())
                @include('components.empty-state', [
                    'icon' => 'box',
                    'title' => 'The shelves are being restocked',
                    'text' => 'Please check back shortly or browse the full market.',
                    'actionUrl' => route('browse'),
                    'actionLabel' => 'Browse everything',
                ])
            @else
                <div class="product-grid">
                    @foreach($recommendations as $product)
                        @include('components.product-card', ['product' => $product])
                    @endforeach
                </div>

                {{ $recommendations->links() }}
            @endif
        </section>
    </div>
@endsection
