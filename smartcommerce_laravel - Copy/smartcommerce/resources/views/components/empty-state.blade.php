@php
    $icon = $icon ?? 'box';
    $title = $title ?? 'Nothing here yet';
    $text = $text ?? null;
    $actionUrl = $actionUrl ?? null;
    $actionLabel = $actionLabel ?? null;
    $secondaryUrl = $secondaryUrl ?? null;
    $secondaryLabel = $secondaryLabel ?? null;
@endphp
<div class="empty-state">
    <span class="empty-state-icon">@include('components.icon', ['name' => $icon, 'size' => 30])</span>
    <h2>{{ $title }}</h2>
    @if($text)<p>{{ $text }}</p>@endif
    @if($actionUrl || $secondaryUrl)
        <div class="empty-state-actions">
            @if($actionUrl)<a class="button button-primary" href="{{ $actionUrl }}">{{ $actionLabel ?? 'Continue' }}</a>@endif
            @if($secondaryUrl)<a class="button button-secondary" href="{{ $secondaryUrl }}">{{ $secondaryLabel ?? 'Learn more' }}</a>@endif
        </div>
    @endif
</div>
