@extends('layouts.user')

@section('title', 'Smart list history')
@section('meta_description', 'Your saved smart shopping lists and their catalogue matches.')

@section('content')
    <div class="container">
        @include('components.breadcrumbs', ['items' => [['label' => 'My account', 'url' => route('dashboard')], ['label' => 'Smart lists']]])

        <header class="page-head page-head-split">
            <div>
                <span class="eyebrow">Your planning, saved</span>
                <h1>Smart list history</h1>
                <p>Every list you have built, ready to reopen, reuse or add straight to the basket.</p>
            </div>
            <a class="button button-primary" href="{{ route('home') }}#smart-list-title">@include('components.icon', ['name' => 'plus', 'size' => 16]) New smart list</a>
        </header>

        @include('components.account-nav')

        <div class="account-panel-wrap">
            @if($history->isEmpty())
                @include('components.empty-state', [
                    'icon' => 'spark',
                    'title' => 'No smart lists yet',
                    'text' => 'Describe a meal or a weekly shop on the home page and we will match it to the catalogue.',
                    'actionUrl' => route('home'),
                    'actionLabel' => 'Build your first list',
                ])
            @else
                <div class="list-card-grid">
                    @foreach($history as $list)
                        <article class="list-card">
                            <header>
                                <span class="list-source {{ $list->source === 'ai' ? 'is-ai' : 'is-demo' }}">
                                    @include('components.icon', ['name' => $list->source === 'ai' ? 'spark' : 'list', 'size' => 14])
                                    {{ $list->source === 'ai' ? 'Smart list' : 'Catalogue match' }}
                                </span>
                                <span class="muted">{{ $list->created_at->format('j M Y') }}</span>
                            </header>
                            <h2><a href="{{ route('results', $list->id) }}">{{ \Illuminate\Support\Str::limit($list->prompt, 90) }}</a></h2>
                            <footer>
                                <span>{{ $list->items_count }} {{ \Illuminate\Support\Str::plural('item', $list->items_count) }}</span>
                                <a class="button button-ghost button-sm" href="{{ route('results', $list->id) }}">Open list @include('components.icon', ['name' => 'arrow-right', 'size' => 15])</a>
                            </footer>
                        </article>
                    @endforeach
                </div>

                {{ $history->links() }}
            @endif
        </div>
    </div>
@endsection
