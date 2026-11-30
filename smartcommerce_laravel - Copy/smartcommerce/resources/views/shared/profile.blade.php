@extends($role === 'admin' ? 'layouts.admin' : 'layouts.user')

@section('title', 'Profile')

@section('content')
    @if($role === 'admin')
        <div class="admin-page-head">
            <div>
                <span class="eyebrow">Your account</span>
                <h1>Profile &amp; security</h1>
                <p>Manage the details attached to your administrator account.</p>
            </div>
            <a class="button button-ghost button-sm" href="{{ route('admin.dashboard') }}">@include('components.icon', ['name' => 'arrow-left', 'size' => 16]) Back to dashboard</a>
        </div>

        <div class="admin-profile-card">
            <span class="avatar avatar-xl">{{ auth()->user()->displayInitials() }}</span>
            <div>
                <strong>{{ auth()->user()->name }}</strong>
                <span>{{ auth()->user()->email }}</span>
            </div>
            <span class="status-badge status-positive">Administrator</span>
        </div>

        @include('shared.profile-forms')
    @else
        <div class="container">
            @include('components.breadcrumbs', ['items' => [['label' => 'My account', 'url' => route('dashboard')], ['label' => 'Profile']]])

            <header class="page-head">
                <span class="eyebrow">Your account</span>
                <h1>Profile &amp; security</h1>
                <p>Keep your contact details current so orders and updates reach you.</p>
            </header>

            @include('components.account-nav')

            <div class="account-panel-wrap">
                @include('shared.profile-forms')
            </div>
        </div>
    @endif
@endsection
