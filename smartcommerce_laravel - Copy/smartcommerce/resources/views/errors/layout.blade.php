<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    @include('components.initial-preferences')
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title', 'Something went wrong') · {{ $store['name'] ?? 'SmartCommerce' }}</title>
    <link rel="icon" href="{{ asset('images/demo/basket.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
</head>
<body class="error-body">
    <main class="error-shell">
        <a class="brand" href="{{ url('/') }}">
            <span class="brand-mark">@include('components.icon', ['name' => 'spark', 'size' => 19])</span>
            <span class="brand-text">{{ $store['name'] ?? 'SmartCommerce' }}</span>
        </a>

        <div class="error-card">
            <span class="error-code">@yield('code', 'Oops')</span>
            <h1>@yield('heading', 'Something went wrong')</h1>
            <p>@yield('message')</p>
            <div class="error-actions">
                <a class="button button-primary" href="{{ url('/') }}">Back to the store</a>
                <a class="button button-ghost" href="{{ url('/browse') }}">Browse products</a>
            </div>
        </div>

        <p class="error-footnote">If this keeps happening, <a href="{{ url('/contact') }}">contact the team</a>.</p>
    </main>
</body>
</html>
