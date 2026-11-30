<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    @include('components.initial-preferences')
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0d3b2e">
    <title>@yield('title', 'Sign in') · {{ $store['name'] }}</title>
    <link rel="icon" href="{{ asset('images/demo/basket.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
</head>
<body class="auth-body">
<a class="skip-link" href="#auth-main">Skip to form</a>
<main class="auth-shell" id="auth-main">
    <section class="auth-panel">
        <a class="brand auth-brand" href="{{ route('home') }}">
            <span class="brand-mark">@include('components.icon', ['name' => 'spark', 'size' => 19])</span>
            <span class="brand-text">{{ $store['name'] }}</span>
        </a>
        <div class="auth-panel-copy">
            <span class="eyebrow eyebrow-light">@yield('eyebrow', 'Your everyday market')</span>
            <h1>@yield('panel-title', 'Good shopping starts with a little inspiration.')</h1>
            <p>@yield('panel-copy', 'Fresh finds, everyday essentials and a smarter way to fill your basket.')</p>
        </div>
        <ul class="auth-benefits">
            <li>@include('components.icon', ['name' => 'check', 'size' => 17]) Personal lists and saved favourites</li>
            <li>@include('components.icon', ['name' => 'check', 'size' => 17]) Live order tracking from basket to door</li>
            <li>@include('components.icon', ['name' => 'check', 'size' => 17]) Secure account and checkout</li>
        </ul>
        <img class="auth-illustration" src="{{ asset('images/demo/basket.svg') }}" alt="" width="460" height="400">
        <a class="auth-back" href="{{ route('home') }}">@include('components.icon', ['name' => 'arrow-left', 'size' => 16]) Back to the store</a>
    </section>
    <section class="auth-form-side">
        <div class="auth-card">
            @include('components.guest-preferences')
            @include('shared.messages')
            @yield('content')
        </div>
        <p class="auth-footnote">{{ $store['support_hours'] }} · {{ $store['email'] }}</p>
    </section>
</main>
<script src="{{ asset('js/store.js') }}" defer></script>
<script src="{{ asset('js/admin-api.js') }}" defer></script>
</body>
</html>
