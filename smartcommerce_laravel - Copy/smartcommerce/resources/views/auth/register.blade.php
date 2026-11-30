@extends('layouts.auth')

@section('title', 'Create an account')
@section('eyebrow', 'Join the market')
@section('panel-title', 'A calmer way to shop for the things you actually need.')
@section('panel-copy', 'Save your favourites, build smart lists and checkout in a few clicks whenever you are ready.')

@section('content')
    <header class="auth-card-head">
        <span class="eyebrow">Create account</span>
        <h1>Start your basket</h1>
        <p>Already shopping with us? <a href="{{ route('login') }}">Sign in</a>.</p>
    </header>

    <form method="post" action="{{ route('register') }}" class="form-stack" novalidate>
        @csrf

        <div class="form-field">
            <label class="field-label" for="name">Full name</label>
            <input class="input" id="name" type="text" name="name" value="{{ old('name') }}" autocomplete="name" maxlength="120" required autofocus @error('name') aria-invalid="true" @enderror>
            @error('name')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        <div class="form-grid form-grid-2">
            <div class="form-field">
                <label class="field-label" for="email">Email address</label>
                <input class="input" id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" inputmode="email" maxlength="190" required @error('email') aria-invalid="true" @enderror>
                @error('email')<span class="field-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-field">
                <label class="field-label" for="phone">Phone <span class="field-hint">optional</span></label>
                <input class="input" id="phone" type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" maxlength="40" @error('phone') aria-invalid="true" @enderror>
                @error('phone')<span class="field-error">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="form-field">
            <label class="field-label" for="location">Delivery area <span class="field-hint">optional</span></label>
            <input class="input" id="location" type="text" name="location" value="{{ old('location') }}" autocomplete="address-level2" maxlength="180" placeholder="City or neighbourhood" @error('location') aria-invalid="true" @enderror>
            @error('location')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        <div class="form-field">
            <label class="field-label" for="password">Password</label>
            <div class="password-field">
                <input class="input" id="password" type="password" name="password" autocomplete="new-password" minlength="8" required @error('password') aria-invalid="true" aria-describedby="password-hint" @enderror>
                <button class="password-toggle" type="button" data-password-toggle aria-controls="password" aria-label="Show password">@include('components.icon', ['name' => 'eye', 'size' => 18])</button>
            </div>
            <span class="field-hint" id="password-hint">Use at least 8 characters.</span>
            @error('password')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        <div class="form-field">
            <label class="field-label" for="password_confirmation">Confirm password</label>
            <input class="input" id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" minlength="8" required>
        </div>

        <button class="button button-primary button-block" type="submit">Create my account</button>
        <p class="form-legal">By joining you agree to our <a href="{{ route('terms') }}">terms</a> and <a href="{{ route('privacy') }}">privacy policy</a>.</p>
    </form>
@endsection
