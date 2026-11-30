@php
    $status = $status ?? 'new';
    $label = $label ?? ucwords(str_replace('_', ' ', $status));
    $tone = match ($status) {
        'delivered', 'paid', 'approved' => 'positive',
        'preparing', 'out_for_delivery' => 'progress',
        'cancelled', 'failed' => 'negative',
        'refunded' => 'neutral',
        default => 'pending',
    };
@endphp
<span class="status-badge status-{{ $tone }} status-{{ $status }}">{{ $label }}</span>
