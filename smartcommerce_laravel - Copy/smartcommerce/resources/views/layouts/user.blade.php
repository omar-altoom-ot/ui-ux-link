<!doctype html>
<html lang="en" dir="ltr" data-theme="light">
<head>
    <meta charset="utf-8">
    @include('components.initial-preferences')
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0d3b2e">
    <meta name="description" content="@yield('meta_description', $store['description'] ?? 'Fresh finds, pantry staples and a smarter way to fill your basket.')">
    <title>@yield('title', $store['name']) · {{ $store['name'] }}</title>
    <link rel="icon" href="{{ asset('images/demo/basket.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
    @stack('styles')
</head>
<body class="@yield('body-class')">
<a class="skip-link" href="#main-content">Skip to content</a>

<div class="site-shell">
    @if(! empty($store['announcement']))
        <div class="announcement">
            <div class="container announcement-inner">
                <span>{{ $store['announcement'] }}</span>
                <span class="announcement-meta">{{ $store['currency'] }} · {{ $store['address'] }}</span>
            </div>
        </div>
    @endif

    <header class="site-header">
        <div class="container header-inner">
            <button class="icon-button mobile-menu-button" type="button" data-menu-toggle aria-controls="mobile-nav" aria-expanded="false" aria-label="Open menu">
                @include('components.icon', ['name' => 'menu'])
            </button>

            <a class="brand" href="{{ route('home') }}" aria-label="{{ $store['name'] }} home">
                <span class="brand-mark">@include('components.icon', ['name' => 'spark', 'size' => 19])</span>
                <span class="brand-text">{{ $store['name'] }}</span>
            </a>

            <nav class="primary-nav" aria-label="Primary">
                <a href="{{ route('browse') }}" class="nav-link {{ request()->routeIs('browse', 'category.show', 'products', 'product') ? 'is-active' : '' }}">Shop</a>
                <a href="{{ route('categories.index') }}" class="nav-link {{ request()->routeIs('categories.index') ? 'is-active' : '' }}">Categories</a>
                <a href="{{ route('recommendations') }}" class="nav-link {{ request()->routeIs('recommendations') ? 'is-active' : '' }}">Discover</a>
                <a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact') ? 'is-active' : '' }}">Contact</a>
            </nav>

            <form class="header-search" method="get" action="{{ route('browse') }}" role="search">
                @include('components.icon', ['name' => 'search', 'size' => 18])
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Search the market" aria-label="Search products" maxlength="180">
            </form>

            <div class="header-actions">
                @if(auth()->user()?->role === 'customer')
                    <a class="icon-link" href="{{ route('support-chat') }}" aria-label="Live support" title="Live support">
                        @include('components.icon', ['name' => 'message'])
                    </a>
                @endif
                @auth
                    <a class="icon-link wishlist-link" href="{{ route('wishlist') }}" aria-label="Wishlist ({{ $wishlistCount }} items)">
                        @include('components.icon', ['name' => 'heart'])
                        @if($wishlistCount > 0)<span class="count-bubble">{{ $wishlistCount }}</span>@endif
                    </a>
                    @can('place-orders')
                        <a class="icon-link cart-link" href="{{ route('cart') }}" aria-label="Basket ({{ $cartCount }} items)">
                            @include('components.icon', ['name' => 'bag'])
                            @if($cartCount > 0)<span class="count-bubble">{{ $cartCount }}</span>@endif
                        </a>
                    @endcan
                    <details class="account-menu">
                        <summary class="account-trigger" aria-label="Open account menu">
                            <span class="avatar">{{ auth()->user()->displayInitials() }}</span>
                            <span class="account-name">{{ auth()->user()->name }}</span>
                            @include('components.icon', ['name' => 'chevron-down', 'size' => 15])
                        </summary>
                        <div class="account-dropdown">
                            <div class="account-dropdown-head">
                                <strong>{{ auth()->user()->name }}</strong>
                                <span>{{ auth()->user()->email }}</span>
                            </div>
                            <a href="{{ route('dashboard') }}">@include('components.icon', ['name' => 'grid', 'size' => 17]) Account overview</a>
                            <a href="{{ route('orders') }}">@include('components.icon', ['name' => 'receipt', 'size' => 17]) My orders</a>
                            <a href="{{ route('wishlist') }}">@include('components.icon', ['name' => 'heart', 'size' => 17]) Wishlist</a>
                            <a href="{{ route('notifications') }}">@include('components.icon', ['name' => 'message', 'size' => 17]) Notifications</a>
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}">@include('components.icon', ['name' => 'shield', 'size' => 17]) Admin workspace</a>
                            @endif
                            @include('components.site-preferences')
                            <form method="post" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit">@include('components.icon', ['name' => 'logout', 'size' => 17]) Sign out</button>
                            </form>
                        </div>
                    </details>
                @else
                    @include('components.guest-preferences')
                    <a class="button button-ghost button-sm header-signin" href="{{ route('login') }}">Sign in</a>
                    <a class="button button-primary button-sm header-register" href="{{ route('register') }}">Join</a>
                @endauth
            </div>
        </div>

        <div class="mobile-nav" id="mobile-nav" hidden>
            <form class="mobile-search" method="get" action="{{ route('browse') }}" role="search">
                @include('components.icon', ['name' => 'search', 'size' => 18])
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Search the market" aria-label="Search products">
            </form>
            <nav aria-label="Mobile">
                <a href="{{ route('browse') }}">Shop everything</a>
                <a href="{{ route('categories.index') }}">Browse categories</a>
                <a href="{{ route('recommendations') }}">Discover</a>
                @auth
                    <a href="{{ route('dashboard') }}">My account</a>
                    <a href="{{ route('orders') }}">My orders</a>
                    <a href="{{ route('wishlist') }}">Wishlist</a>
                    <a href="{{ route('history') }}">AI history</a>
                @else
                    <a href="{{ route('login') }}">Sign in</a>
                    <a href="{{ route('register') }}">Create an account</a>
                @endauth
                <a href="{{ route('contact') }}">Contact us</a>
                @if(auth()->user()?->role === 'customer')
                    <a href="{{ route('support-chat') }}">Live support</a>
                @endif
            </nav>
        </div>
    </header>

    <main id="main-content" tabindex="-1">
        @include('shared.messages')
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container footer-grid">
            <div class="footer-brand">
                <a class="brand" href="{{ route('home') }}">
                    <span class="brand-mark">@include('components.icon', ['name' => 'spark', 'size' => 19])</span>
                    <span class="brand-text">{{ $store['name'] }}</span>
                </a>
                <p>{{ $store['tagline'] }}</p>
                <div class="footer-contact">
                    <a href="mailto:{{ $store['email'] }}">@include('components.icon', ['name' => 'mail', 'size' => 16]) {{ $store['email'] }}</a>
                    <a href="tel:{{ preg_replace('/\s+/', '', $store['phone'] ?? '') }}">@include('components.icon', ['name' => 'phone', 'size' => 16]) {{ $store['phone'] }}</a>
                    <span>@include('components.icon', ['name' => 'pin', 'size' => 16]) {{ $store['address'] }}</span>
                </div>
            </div>
            <div class="footer-column">
                <h4>Shop</h4>
                <a href="{{ route('browse') }}">All products</a>
                <a href="{{ route('categories.index') }}">Categories</a>
                <a href="{{ route('recommendations') }}">Discover</a>
                @auth<a href="{{ route('wishlist') }}">Wishlist</a>@endauth
            </div>
            <div class="footer-column">
                <h4>Your account</h4>
                @auth
                    <a href="{{ route('dashboard') }}">Account overview</a>
                    <a href="{{ route('orders') }}">Orders</a>
                    <a href="{{ route('history') }}">AI history</a>
                    <a href="{{ route('profile') }}">Profile</a>
                @else
                    <a href="{{ route('login') }}">Sign in</a>
                    <a href="{{ route('register') }}">Create an account</a>
                @endauth
            </div>
            <div class="footer-column">
                <h4>Help</h4>
                <a href="{{ route('contact') }}">Contact us</a>
                <a href="{{ route('privacy') }}">Privacy</a>
                <a href="{{ route('terms') }}">Terms</a>
                <a href="{{ route('admin.login') }}">Admin portal</a>
            </div>
        </div>
        <div class="container footer-bottom">
            <span>&copy; {{ now()->year }} {{ $store['name'] }}. All rights reserved.</span>
            <span>{{ $store['support_hours'] }}</span>
        </div>
    </footer>
</div>

@include('shared.loading')

<script src="{{ asset('js/store.js') }}" defer></script>
<script src="{{ asset('js/lists.js') }}" defer></script>
@stack('scripts')
</body>
</html>
