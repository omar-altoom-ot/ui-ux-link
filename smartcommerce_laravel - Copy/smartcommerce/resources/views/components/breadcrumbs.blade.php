@php
    $items = $items ?? [];
@endphp
@if(count($items))
<nav class="breadcrumbs" aria-label="Breadcrumb">
    <ol>
        <li><a href="{{ route('home') }}" aria-label="Home">@include('components.icon', ['name' => 'home', 'size' => 14])</a></li>
        @foreach($items as $item)
            <li>
                @if(! empty($item['url']))
                    <a href="{{ $item['url'] }}">{{ $item['label'] }}</a>
                @else
                    <span aria-current="page">{{ $item['label'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
@endif
