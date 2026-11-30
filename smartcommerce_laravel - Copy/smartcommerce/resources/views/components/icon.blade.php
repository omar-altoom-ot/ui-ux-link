@php
    $size = $size ?? 20;
    $class = trim('icon '.($class ?? ''));
@endphp
<svg class="{{ $class }}" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="none"
     stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
@switch($name)
    @case('bag')
    @case('cart')
        <path d="M5 7h14l1 14H4L5 7Z"/><path d="M8 8V6a4 4 0 0 1 8 0v2"/>
        @break
    @case('heart')
        <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0l-1 1-1-1a5.5 5.5 0 0 0-7.8 7.8L12 21l8.8-8.6a5.5 5.5 0 0 0 0-7.8Z"/>
        @break
    @case('search')
        <circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/>
        @break
    @case('plus')
        <path d="M12 5v14M5 12h14"/>
        @break
    @case('minus')
        <path d="M5 12h14"/>
        @break
    @case('leaf')
        <path d="M20 3C9 2 2 8 5 16c8 4 16-3 15-13Z"/><path d="m4 21 11-12"/>
        @break
    @case('spark')
    @case('sparkle')
        <path d="m12 2 2.6 7.4L22 12l-7.4 2.6L12 22l-2.6-7.4L2 12l7.4-2.6L12 2Z"/>
        @break
    @case('arrow')
    @case('arrow-right')
        <path d="M4 12h16m-6-6 6 6-6 6"/>
        @break
    @case('arrow-left')
        <path d="M20 12H4m6-6-6 6 6 6"/>
        @break
    @case('arrow-up-right')
        <path d="M7 17 17 7M8 7h9v9"/>
        @break
    @case('chevron-right')
        <path d="m9 18 6-6-6-6"/>
        @break
    @case('chevron-left')
        <path d="m15 18-6-6 6-6"/>
        @break
    @case('chevron-down')
    @case('down')
        <path d="m6 9 6 6 6-6"/>
        @break
    @case('user')
        <circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>
        @break
    @case('users')
        <circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><path d="M16 5a3.5 3.5 0 0 1 0 6.9M18 14.5a6 6 0 0 1 3.5 5.5"/>
        @break
    @case('home')
        <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1Z"/>
        @break
    @case('grid')
        <rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>
        @break
    @case('box')
    @case('package')
        <path d="m12 3 9 5v8l-9 5-9-5V8l9-5Z"/><path d="m3 8 9 5 9-5M12 13v8"/>
        @break
    @case('tag')
        <path d="M20.6 13.4 11 3.8H3.8V11l9.6 9.6a2 2 0 0 0 2.8 0l4.4-4.4a2 2 0 0 0 0-2.8Z"/><circle cx="7.8" cy="7.8" r="1.3"/>
        @break
    @case('orders')
    @case('receipt')
        <path d="M6 3h12v18l-3-2-3 2-3-2-3 2V3Z"/><path d="M9 8h6M9 12h6M9 16h3"/>
        @break
    @case('truck')
        <path d="M3 6h11v11H3zM14 10h4l3 3v4h-7"/><circle cx="7" cy="18.5" r="1.5"/><circle cx="17.5" cy="18.5" r="1.5"/>
        @break
    @case('check')
    @case('verified')
        <path d="m4 12.5 5 5L20 6.5"/>
        @break
    @case('clock')
        <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>
        @break
    @case('alert')
        <path d="M12 3 2.8 20h18.4L12 3Z"/><path d="M12 9v5M12 17.5v.1"/>
        @break
    @case('settings')
    @case('sliders')
        <path d="M4 6h7M15 6h5M4 12h3M11 12h9M4 18h9M17 18h3"/><circle cx="13" cy="6" r="2"/><circle cx="9" cy="12" r="2"/><circle cx="15" cy="18" r="2"/>
        @break
    @case('logout')
        <path d="M10 4H5v16h5M15 8l4 4-4 4M9 12h10"/>
        @break
    @case('trash')
        <path d="M4 7h16M9 7V4h6v3M6 7l1 14h10l1-14M10 11v6M14 11v6"/>
        @break
    @case('edit')
        <path d="M4 20h4L20 8l-4-4L4 16v4Z"/><path d="m14 6 4 4"/>
        @break
    @case('image')
        <rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8.5" cy="9.5" r="1.5"/><path d="m4 18 5-5 4 4 3-3 4 4"/>
        @break
    @case('mail')
        <rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>
        @break
    @case('phone')
        <path d="M7 3H4a1 1 0 0 0-1 1c0 9.4 7.6 17 17 17a1 1 0 0 0 1-1v-3l-4-1-2 2a15 15 0 0 1-9-9l2-2-1-4Z"/>
        @break
    @case('pin')
        <path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/>
        @break
    @case('star')
        <path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2L12 17.3l-5.6 2.9 1.1-6.2L3 9.6l6.2-.9L12 3Z"/>
        @break
    @case('star-filled')
        <path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2L12 17.3l-5.6 2.9 1.1-6.2L3 9.6l6.2-.9L12 3Z" fill="currentColor" stroke="none"/>
        @break
    @case('filter')
        <path d="M4 5h16l-6 7v6l-4 2v-8L4 5Z"/>
        @break
    @case('sort')
        <path d="M8 4v16m0 0-3-3m3 3 3-3M16 20V4m0 0-3 3m3-3 3 3"/>
        @break
    @case('shield')
        <path d="M12 3 4.5 6v6c0 5 3.2 8 7.5 9 4.3-1 7.5-4 7.5-9V6L12 3Z"/><path d="m9 12 2 2 4-4"/>
        @break
    @case('card')
        <rect x="2.5" y="5" width="19" height="14" rx="2"/><path d="M2.5 10h19M6 15h4"/>
        @break
    @case('refresh')
        <path d="M20 11a8 8 0 1 0-2.3 5.7M20 4v7h-7"/>
        @break
    @case('menu')
        <path d="M4 7h16M4 12h16M4 17h16"/>
        @break
    @case('close')
        <path d="m6 6 12 12M18 6 6 18"/>
        @break
    @case('calendar')
        <rect x="3" y="5" width="18" height="16" rx="2"/><path d="M8 3v4M16 3v4M3 10h18"/>
        @break
    @case('chart')
        <path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/>
        @break
    @case('message')
        <path d="M21 12a8 8 0 0 1-8 8H4l2-3a8 8 0 1 1 15-5Z"/>
        @break
    @case('eye')
        <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/><circle cx="12" cy="12" r="2.5"/>
        @break
    @case('eye-off')
        <path d="m3 3 18 18M10.6 6.2A10 10 0 0 1 12 6c6.5 0 10 6 10 6a17 17 0 0 1-3 3.6M6.5 7.6A17 17 0 0 0 2 12s3.5 6 10 6c1.4 0 2.7-.3 3.9-.7"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/>
        @break
    @case('lock')
        <rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>
        @break
    @case('gift')
        <rect x="3" y="8" width="18" height="4" rx="1"/><path d="M5 12v9h14v-9M12 8v13M12 8C8 8 7 3 9.5 3 12 3 12 8 12 8ZM12 8c4 0 5-5 2.5-5C12 3 12 8 12 8Z"/>
        @break
    @case('store')
        <path d="M3 9h18v11H3zM3 9l2-5h14l2 5M8 20v-6h8v6"/>
        @break
    @case('list')
        <path d="M9 6h12M9 12h12M9 18h12M4 6h.01M4 12h.01M4 18h.01"/>
        @break
    @case('info')
        <circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8v.1"/>
        @break
    @case('ban')
        <circle cx="12" cy="12" r="9"/><path d="m5.6 5.6 12.8 12.8"/>
        @break
    @case('droplet')
        <path d="M12 3s6 6.5 6 11a6 6 0 0 1-12 0c0-4.5 6-11 6-11Z"/>
        @break
    @case('beef')
        <path d="M6 4c4-2 10 0 12 5s0 10-5 11-9-2-10-7 0-7 3-9Z"/><path d="M9 9c2-1 4 0 5 2M15 15c-1 1-2 2-4 2"/>
        @break
    @case('cup')
        <path d="M5 7h14l-1 13H6L5 7Z"/><path d="M9 3v2M13 3v2M4 7c-2 0-3 1-3 3"/>
        @break
    @case('bread')
        <path d="M5 10c0-4 3-6 7-6s7 2 7 6v10H5V10Z"/><path d="M8 10v6M12 10v6M16 10v6"/>
        @break
    @case('snow')
        <path d="M12 2v20M4 6l16 12M20 6 4 18M8 4l4 4 4-4M8 20l4-4 4 4"/>
        @break
    @case('cookie')
        <path d="M20.5 13A8.5 8.5 0 1 1 11 3.5a4 4 0 0 0 5 5 4 4 0 0 0 4.5 4.5Z"/><circle cx="8" cy="12" r="1"/><circle cx="13" cy="16" r="1"/><circle cx="15" cy="9" r="1"/>
        @break
    @case('sun')
        <circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>
        @break
    @default
        <circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/>
@endswitch
</svg>
