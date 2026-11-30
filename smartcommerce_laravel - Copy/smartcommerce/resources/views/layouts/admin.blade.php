<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    @include('components.initial-preferences')
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0d3b2e">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Admin') · {{ $store['name'] }} admin</title>
    <link rel="icon" href="{{ asset('images/demo/basket.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
    @stack('styles')
</head>
<body class="admin-body">
<a class="skip-link" href="#admin-content">Skip to content</a>

<div class="admin-shell">
    <aside class="admin-sidebar" id="admin-sidebar">
        <div class="admin-brand-row">
            <a class="brand" href="{{ route('admin.dashboard') }}">
                <span class="brand-mark">@include('components.icon', ['name' => 'spark', 'size' => 19])</span>
                <span class="brand-text">{{ $store['name'] }}</span>
            </a>
            <button class="icon-button admin-sidebar-close" type="button" data-admin-close aria-label="Close menu">
                @include('components.icon', ['name' => 'close', 'size' => 18])
            </button>
        </div>
        <span class="admin-workspace-label">Admin workspace</span>

        <nav class="admin-nav" aria-label="Admin">
            <span class="admin-nav-label">Overview</span>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard', 'api.admin.dashboard') ? 'is-active' : '' }}">
                @include('components.icon', ['name' => 'grid', 'size' => 18]) <span>Dashboard</span>
            </a>

            <span class="admin-nav-label">Catalogue</span>
            <a href="{{ route('admin.products') }}" class="{{ request()->routeIs('admin.products*', 'api.admin.products*') ? 'is-active' : '' }}">
                @include('components.icon', ['name' => 'box', 'size' => 18]) <span>Products</span>
            </a>
            <a href="{{ route('admin.categories') }}" class="{{ request()->routeIs('admin.categories*', 'api.admin.categories*') ? 'is-active' : '' }}">
                @include('components.icon', ['name' => 'tag', 'size' => 18]) <span>Categories</span>
            </a>

            <span class="admin-nav-label">Sales</span>
            <a href="{{ route('admin.orders') }}" class="{{ request()->routeIs('admin.orders*', 'api.admin.orders*') ? 'is-active' : '' }}">
                @include('components.icon', ['name' => 'receipt', 'size' => 18]) <span>Orders</span>
                @if($adminNewOrders > 0)<span class="nav-badge">{{ $adminNewOrders }}</span>@endif
            </a>
            <a href="{{ route('admin.customers') }}" class="{{ request()->routeIs('admin.customers*', 'api.admin.customers*') ? 'is-active' : '' }}">
                @include('components.icon', ['name' => 'users', 'size' => 18]) <span>Customers</span>
            </a>

            <span class="admin-nav-label">Engagement</span>
            <a href="{{ route('admin.reviews') }}" class="{{ request()->routeIs('admin.reviews*', 'api.admin.reviews*') ? 'is-active' : '' }}">
                @include('components.icon', ['name' => 'star', 'size' => 18]) <span>Reviews</span>
                @if($adminPendingReviews > 0)<span class="nav-badge">{{ $adminPendingReviews }}</span>@endif
            </a>
            <a href="{{ route('admin.support-chat') }}" class="{{ request()->routeIs('admin.support-chat', 'admin.messages*') ? 'is-active' : '' }}">
                @include('components.icon', ['name' => 'message', 'size' => 18]) <span>Messages</span>
                @if($adminUnreadMessages > 0)<span class="nav-badge">{{ $adminUnreadMessages }}</span>@endif
            </a>
            <a href="{{ route('admin.notifications') }}" class="{{ request()->routeIs('admin.notifications', 'api.admin.notifications') ? 'is-active' : '' }}">
                @include('components.icon', ['name' => 'alert', 'size' => 18]) <span>Activity</span>
            </a>

            <span class="admin-nav-label">System</span>
            <a href="{{ route('admin.settings') }}" class="{{ request()->routeIs('admin.settings*', 'api.admin.settings*') ? 'is-active' : '' }}">
                @include('components.icon', ['name' => 'settings', 'size' => 18]) <span>Store settings</span>
            </a>
            <a href="{{ route('admin.profile') }}" class="{{ request()->routeIs('admin.profile', 'api.admin.profile') ? 'is-active' : '' }}">
                @include('components.icon', ['name' => 'user', 'size' => 18]) <span>My profile</span>
            </a>
        </nav>

        <div class="admin-sidebar-footer">
            <a class="admin-store-link" href="{{ route('home') }}">
                @include('components.icon', ['name' => 'store', 'size' => 17]) <span>View storefront</span>
                @include('components.icon', ['name' => 'arrow-up-right', 'size' => 15])
            </a>
            <div class="admin-user">
                <span class="avatar">{{ auth()->user()->displayInitials() }}</span>
                <div>
                    <strong>{{ auth()->user()->name }}</strong>
                    <span>Administrator</span>
                </div>
                <form method="post" action="{{ route('api.admin.logout') }}">
                    @csrf
                    <button class="icon-link" type="submit" aria-label="Sign out">@include('components.icon', ['name' => 'logout', 'size' => 18])</button>
                </form>
            </div>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <div class="admin-topbar-left">
                <button class="icon-button admin-menu-button" type="button" data-admin-toggle aria-controls="admin-sidebar" aria-expanded="false" aria-label="Open admin menu">
                    @include('components.icon', ['name' => 'menu'])
                </button>
                <span class="admin-topbar-date">@include('components.icon', ['name' => 'calendar', 'size' => 16]) <time data-local-date datetime="{{ now()->toDateString() }}">{{ now()->format('l, j M Y') }}</time></span>
            </div>
            <div class="admin-topbar-right">
                @include('components.guest-preferences')
                <a class="button button-ghost button-sm" href="{{ route('home') }}">View store</a>
                <a class="icon-link" href="{{ route('admin.notifications') }}" aria-label="Activity">
                    @include('components.icon', ['name' => 'message'])
                    @if($adminNewOrders + $adminPendingReviews + $adminUnreadMessages > 0)
                        <span class="count-bubble">{{ $adminNewOrders + $adminPendingReviews + $adminUnreadMessages }}</span>
                    @endif
                </a>
            </div>
        </header>

        <main class="admin-content" id="admin-content" tabindex="-1">
            @include('shared.messages')
            @yield('content')
        </main>
    </div>
</div>

<div class="admin-backdrop" data-admin-backdrop hidden></div>
@include('shared.loading')
<script src="{{ asset('js/store.js') }}" defer></script>
@stack('scripts')
<script src="{{ asset('js/admin-api.js') }}" defer></script>
</body>
</html>
