@php
    $current = $paginator->currentPage();
    $last = $paginator->lastPage();
    $start = max(1, $current - 2);
    $end = min($last, $current + 2);
@endphp
@if($paginator->hasPages())
    <nav class="pagination" aria-label="Pagination">
        <p class="pagination-summary">
            Showing <strong>{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}</strong>
            of <strong>{{ $paginator->total() }}</strong>
        </p>
        <ul class="pagination-list">
            <li>
                @if($paginator->onFirstPage())
                    <span class="page-button is-disabled" aria-disabled="true">@include('components.icon', ['name' => 'chevron-left', 'size' => 16])<span class="page-label">Previous</span></span>
                @else
                    <a class="page-button" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Previous page">@include('components.icon', ['name' => 'chevron-left', 'size' => 16])<span class="page-label">Previous</span></a>
                @endif
            </li>

            @if($start > 1)
                <li><a class="page-number" href="{{ $paginator->url(1) }}" aria-label="Page 1">1</a></li>
                @if($start > 2)<li><span class="page-gap">…</span></li>@endif
            @endif

            @for($page = $start; $page <= $end; $page++)
                <li>
                    @if($page === $current)
                        <span class="page-number is-current" aria-current="page" aria-label="Page {{ $page }}">{{ $page }}</span>
                    @else
                        <a class="page-number" href="{{ $paginator->url($page) }}" aria-label="Page {{ $page }}">{{ $page }}</a>
                    @endif
                </li>
            @endfor

            @if($end < $last)
                @if($end < $last - 1)<li><span class="page-gap">…</span></li>@endif
                <li><a class="page-number" href="{{ $paginator->url($last) }}" aria-label="Page {{ $last }}">{{ $last }}</a></li>
            @endif

            <li>
                @if($paginator->hasMorePages())
                    <a class="page-button" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Next page"><span class="page-label">Next</span>@include('components.icon', ['name' => 'chevron-right', 'size' => 16])</a>
                @else
                    <span class="page-button is-disabled" aria-disabled="true"><span class="page-label">Next</span>@include('components.icon', ['name' => 'chevron-right', 'size' => 16])</span>
                @endif
            </li>
        </ul>
    </nav>
@endif
