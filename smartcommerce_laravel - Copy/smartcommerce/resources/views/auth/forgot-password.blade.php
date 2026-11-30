@extends('layouts.auth')

@section('title', 'Reset your password')
@section('eyebrow', 'Account recovery')
@section('panel-title', 'Let us get you back to your basket.')
@section('panel-copy', 'Enter the email address on your account and we will send a secure reset link.')

@section('content')
    <header class="auth-card-head">
        <span class="eyebrow">Forgot password</span>
        <h1>Reset your password</h1>
        <p>Remembered it? <a href="{{ route('login') }}">Return to sign in</a>.</p>
    </header>

    <form method="post" action="{{ route('password.email') }}" class="form-stack" novalidate>
        @csrf

        <div class="form-field">
            <label class="field-label" for="email">Email address</label>
            <input class="input" id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" inputmode="email" required autofocus @error('email') aria-invalid="true" @enderror>
            @error('email')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        <button class="button button-primary button-block" type="submit">Email me a reset link</button>
    </form>

    <div class="auth-note">
        @include('components.icon', ['name' => 'info', 'size' => 18])
        <p>Reset links expire after 60 minutes. If you do not see the email, check your spam folder or contact us at <a href="mailto:{{ $store['email'] }}">{{ $store['email'] }}</a>.</p>
    </div>
@endsection
