@php
    $value = round((float) ($rating ?? 0), 1);
    $count = (int) ($count ?? 0);
    $size = $size ?? 14;
@endphp
<span class="rating-display" aria-label="{{ $count > 0 ? 'Rated '.$value.' out of 5 from '.$count.' reviews' : 'No reviews yet' }}">
    <span class="stars" aria-hidden="true">
        @for($i = 1; $i <= 5; $i++)
            @include('components.icon', ['name' => $i <= round($value) ? 'star-filled' : 'star', 'size' => $size])
        @endfor
    </span>
    @if($count > 0)
        <strong>{{ number_format($value, 1) }}</strong>
        <small>({{ $count }})</small>
    @else
        <small>No reviews yet</small>
    @endif
</span>
