@php($user = auth()->user())
<div class="profile-grid">
    <section class="panel" aria-labelledby="profile-details-title">
        <div class="panel-head">
            <div>
                <h2 id="profile-details-title">Personal details</h2>
                <p>Used on your account and pre-filled at checkout where possible.</p>
            </div>
            <span class="avatar avatar-lg">{{ $user->displayInitials() }}</span>
        </div>

        <form method="post" action="{{ route($role === 'admin' ? 'api.admin.profile.update' : 'profile.update') }}" class="form-stack" novalidate>
            @csrf
            @method('patch')

            <div class="form-grid form-grid-2">
                <div class="form-field">
                    <label class="field-label" for="profile-name">Full name</label>
                    <input class="input" id="profile-name" type="text" name="name" value="{{ old('name', $user->name) }}" autocomplete="name" maxlength="120" required>
                    @error('name')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-field">
                    <label class="field-label" for="profile-email">Email address</label>
                    <input class="input" id="profile-email" type="email" name="email" value="{{ old('email', $user->email) }}" autocomplete="email" inputmode="email" maxlength="190" required>
                    @error('email')<span class="field-error">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="form-grid form-grid-2">
                <div class="form-field">
                    <label class="field-label" for="profile-phone">Phone <span class="field-hint">optional</span></label>
                    <input class="input" id="profile-phone" type="tel" name="phone" value="{{ old('phone', $user->phone) }}" autocomplete="tel" maxlength="40">
                    @error('phone')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-field">
                    <label class="field-label" for="profile-location">Delivery area <span class="field-hint">optional</span></label>
                    <input class="input" id="profile-location" type="text" name="location" value="{{ old('location', $user->location) }}" autocomplete="address-level2" maxlength="180">
                    @error('location')<span class="field-error">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="form-actions">
                <button class="button button-primary" type="submit">Save details</button>
            </div>
        </form>
    </section>

    <section class="panel" aria-labelledby="profile-password-title">
        <div class="panel-head">
            <div>
                <h2 id="profile-password-title">Password</h2>
                <p>Choose a unique password you do not use elsewhere.</p>
            </div>
            <span class="panel-icon">@include('components.icon', ['name' => 'lock', 'size' => 20])</span>
        </div>

        <form method="post" action="{{ route($role === 'admin' ? 'api.admin.profile.password' : 'profile.password') }}" class="form-stack" novalidate>
            @csrf
            @method('patch')

            <div class="form-field">
                <label class="field-label" for="current_password">Current password</label>
                <div class="password-field">
                    <input class="input" id="current_password" type="password" name="current_password" autocomplete="current-password" required>
                    <button class="password-toggle" type="button" data-password-toggle aria-controls="current_password" aria-label="Show password">@include('components.icon', ['name' => 'eye', 'size' => 18])</button>
                </div>
                @error('current_password')<span class="field-error">{{ $message }}</span>@enderror
            </div>

            <div class="form-grid form-grid-2">
                <div class="form-field">
                    <label class="field-label" for="new_password">New password</label>
                    <div class="password-field">
                        <input class="input" id="new_password" type="password" name="password" autocomplete="new-password" minlength="8" required>
                        <button class="password-toggle" type="button" data-password-toggle aria-controls="new_password" aria-label="Show password">@include('components.icon', ['name' => 'eye', 'size' => 18])</button>
                    </div>
                    @error('password')<span class="field-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-field">
                    <label class="field-label" for="password_confirmation">Confirm new password</label>
                    <input class="input" id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" minlength="8" required>
                </div>
            </div>

            <div class="form-actions">
                <button class="button button-secondary" type="submit">Update password</button>
                <span class="field-hint">You will stay signed in on this device.</span>
            </div>
        </form>
    </section>
</div>
