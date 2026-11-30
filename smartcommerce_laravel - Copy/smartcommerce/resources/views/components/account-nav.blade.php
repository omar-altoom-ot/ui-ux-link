<nav class="account-nav" aria-label="Account">
    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'is-active' : '' }}">@include('components.icon', ['name' => 'grid', 'size' => 17]) Overview</a>
    <a href="{{ route('orders') }}" class="{{ request()->routeIs('orders', 'orders.details') ? 'is-active' : '' }}">@include('components.icon', ['name' => 'receipt', 'size' => 17]) Orders</a>
    <a href="{{ route('wishlist') }}" class="{{ request()->routeIs('wishlist') ? 'is-active' : '' }}">@include('components.icon', ['name' => 'heart', 'size' => 17]) Wishlist</a>
    <a href="{{ route('history') }}" class="{{ request()->routeIs('history') ? 'is-active' : '' }}">@include('components.icon', ['name' => 'spark', 'size' => 17]) Smart lists</a>
    <a href="{{ route('notifications') }}" class="{{ request()->routeIs('notifications') ? 'is-active' : '' }}">@include('components.icon', ['name' => 'message', 'size' => 17]) Updates</a>
    <a href="{{ route('profile') }}" class="{{ request()->routeIs('profile') ? 'is-active' : '' }}">@include('components.icon', ['name' => 'user', 'size' => 17]) Profile</a>
    @if(auth()->user()->isAdmin())
        <a href="{{ route('admin.dashboard') }}" class="account-nav-admin">@include('components.icon', ['name' => 'shield', 'size' => 17]) Admin</a>
    @endif
</nav>
