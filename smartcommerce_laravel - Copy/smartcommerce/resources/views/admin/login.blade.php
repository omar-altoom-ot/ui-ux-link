@extends('layouts.auth')

@section('title', 'Admin sign in')
@section('eyebrow', 'Store operations')
@section('panel-title', 'The quiet engine behind the shelves.')
@section('panel-copy', 'Sign in to manage orders, products, customers and store settings.')

@section('content')
    <header class="auth-card-head">
        <span class="eyebrow">Admin portal</span>
        <h1>Administrator sign in</h1>
        <p>Customer accounts cannot access this area. <a href="{{ route('login') }}">Use the storefront sign in</a> instead.</p>
    </header>

    <form method="post" action="{{ route('api.admin.login') }}" class="form-stack" novalidate>
        @csrf

        <div class="form-field">
            <label class="field-label" for="email">Admin email</label>
            <input class="input" id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" inputmode="email" required autofocus @error('email') aria-invalid="true" @enderror>
            @error('email')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        <div class="form-field">
            <label class="field-label" for="password">Password</label>
            <div class="password-field">
                <input class="input" id="password" type="password" name="password" autocomplete="current-password" required>
                <button class="password-toggle" type="button" data-password-toggle aria-controls="password" aria-label="Show password">@include('components.icon', ['name' => 'eye', 'size' => 18])</button>
            </div>
            @error('password')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        <label class="checkbox-row">
            <input type="checkbox" name="remember" value="1">
            <span>Keep me signed in</span>
        </label>

        <button class="button button-primary button-block" type="submit">Enter the workspace</button>
    </form>

    <div class="auth-divider"><span>Demo administrator</span></div>
    <div class="demo-credentials">
        <div><strong>Email</strong><span>demo.admin@example.test</span></div>
        <div><strong>Password</strong><span>DemoShop2026!</span></div>
    </div>

    <p class="auth-switch"><a href="{{ route('home') }}">@include('components.icon', ['name' => 'arrow-left', 'size' => 15]) Return to the storefront</a></p>
@endsection
