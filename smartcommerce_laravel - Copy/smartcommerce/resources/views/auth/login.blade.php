@extends('layouts.auth')

@section('title', 'Sign in')
@section('eyebrow', 'Welcome back')
@section('panel-title', 'Your basket, lists and orders — right where you left them.')
@section('panel-copy', 'Sign in to reorder favourites, follow deliveries and keep every smart list in one place.')

@section('content')
    <header class="auth-card-head">
        <span class="eyebrow">Sign in</span>
        <h1>Welcome back</h1>
        <p>New to {{ $store['name'] }}? <a href="{{ route('register') }}">Create an account</a>.</p>
    </header>

    <form method="post" action="{{ route('login') }}" class="form-stack" novalidate>
        @csrf

        <div class="form-field">
            <label class="field-label" for="email">Email address</label>
            <input class="input" id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" inputmode="email" required autofocus @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            @error('email')<span class="field-error" id="email-error">{{ $message }}</span>@enderror
        </div>

        <div class="form-field">
            <div class="field-label-row">
                <label class="field-label" for="password">Password</label>
                <a class="text-link" href="{{ route('password.request') }}">Forgot password?</a>
            </div>
            <div class="password-field">
                <input class="input" id="password" type="password" name="password" autocomplete="current-password" required @error('password') aria-invalid="true" @enderror>
                <button class="password-toggle" type="button" data-password-toggle aria-controls="password" aria-label="Show password">@include('components.icon', ['name' => 'eye', 'size' => 18])</button>
            </div>
            @error('password')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        <label class="checkbox-row">
            <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
            <span>Keep me signed in on this device</span>
        </label>

        <button class="button button-primary button-block" type="submit">Sign in</button>
    </form>

    <div class="auth-divider"><span>Demo access</span></div>
    <div class="demo-credentials">
        <div>
            <strong>Shopper</strong>
            <span>demo.customer@example.test</span>
        </div>
        <div>
            <strong>Password</strong>
            <span>DemoShop2026!</span>
        </div>
    </div>

    <p class="auth-switch">Looking after the store? <a href="{{ route('admin.login') }}">Open the admin portal</a>.</p>
@endsection
