@extends('layouts.auth')

@section('title', 'Choose a new password')
@section('eyebrow', 'Almost there')
@section('panel-title', 'Choose something memorable and hard to guess.')
@section('panel-copy', 'Your new password takes effect immediately and signs out any other sessions.')

@section('content')
    <header class="auth-card-head">
        <span class="eyebrow">New password</span>
        <h1>Set a new password</h1>
        <p>You are resetting the password for <strong>{{ $email ?? 'your account' }}</strong>.</p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="form-stack" novalidate>
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="form-field">
            <label class="field-label" for="email">Email address</label>
            <input class="input" id="email" type="email" name="email" value="{{ old('email', $email) }}" autocomplete="email" inputmode="email" required @error('email') aria-invalid="true" @enderror>
            @error('email')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        <div class="form-field">
            <label class="field-label" for="password">New password</label>
            <div class="password-field">
                <input class="input" id="password" type="password" name="password" autocomplete="new-password" minlength="8" required @error('password') aria-invalid="true" @enderror>
                <button class="password-toggle" type="button" data-password-toggle aria-controls="password" aria-label="Show password">@include('components.icon', ['name' => 'eye', 'size' => 18])</button>
            </div>
            @error('password')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        <div class="form-field">
            <label class="field-label" for="password_confirmation">Confirm new password</label>
            <input class="input" id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" minlength="8" required>
        </div>

        <button class="button button-primary button-block" type="submit">Save new password</button>
    </form>
@endsection
