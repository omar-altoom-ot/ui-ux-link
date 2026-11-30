@extends('layouts.admin')

@section('title', 'Store settings')

@section('content')
    <div class="admin-page-head">
        <div>
            <span class="eyebrow">System</span>
            <h1>Store settings</h1>
            <p>These values power the storefront header, footer, receipts and checkout totals.</p>
        </div>
    </div>

    <form method="post" action="{{ route('api.admin.settings.update') }}" class="admin-settings-form" novalidate>
        @csrf
        @method('patch')

        <div class="admin-settings-grid">
            <div class="admin-settings-main">
                <section class="admin-card" aria-labelledby="settings-identity-title">
                    <div class="admin-card-head">
                        <div>
                            <h2 id="settings-identity-title">Store identity</h2>
                            <p>How the store introduces itself to shoppers.</p>
                        </div>
                    </div>

                    <div class="form-grid form-grid-2">
                        <div class="form-field">
                            <label class="field-label" for="name">Store name</label>
                            <input class="input" id="name" type="text" name="name" value="{{ old('name', $settings['name']) }}" maxlength="80" required>
                            @error('name')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-field">
                            <label class="field-label" for="email">Contact email</label>
                            <input class="input" id="email" type="email" name="email" value="{{ old('email', $settings['email']) }}" maxlength="190" required>
                            @error('email')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="form-field">
                        <label class="field-label" for="tagline">Tagline</label>
                        <input class="input" id="tagline" type="text" name="tagline" value="{{ old('tagline', $settings['tagline']) }}" maxlength="160">
                        @error('tagline')<span class="field-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-grid form-grid-2">
                        <div class="form-field">
                            <label class="field-label" for="phone">Phone</label>
                            <input class="input" id="phone" type="text" name="phone" value="{{ old('phone', $settings['phone']) }}" maxlength="40">
                            @error('phone')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-field">
                            <label class="field-label" for="address">Address</label>
                            <input class="input" id="address" type="text" name="address" value="{{ old('address', $settings['address']) }}" maxlength="190">
                            @error('address')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="form-field">
                        <label class="field-label" for="support_hours">Support hours</label>
                        <input class="input" id="support_hours" type="text" name="support_hours" value="{{ old('support_hours', $settings['support_hours']) }}" maxlength="120">
                        @error('support_hours')<span class="field-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-field">
                        <label class="field-label" for="announcement">Announcement bar</label>
                        <input class="input" id="announcement" type="text" name="announcement" value="{{ old('announcement', $settings['announcement']) }}" maxlength="190" placeholder="Leave empty to hide the announcement bar">
                        <span class="field-hint">Shown above the header on every storefront page.</span>
                        @error('announcement')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                </section>

                <section class="admin-card" aria-labelledby="settings-commerce-title">
                    <div class="admin-card-head">
                        <div>
                            <h2 id="settings-commerce-title">Pricing &amp; delivery</h2>
                            <p>Applied at checkout and shown in order summaries.</p>
                        </div>
                    </div>

                    <div class="form-grid form-grid-3">
                        <div class="form-field">
                            <label class="field-label" for="currency">Currency</label>
                            <input class="input" id="currency" type="text" name="currency" value="{{ old('currency', $settings['currency']) }}" maxlength="3" size="3" required>
                            <span class="field-hint">Three-letter code, e.g. JOD.</span>
                            @error('currency')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-field">
                            <label class="field-label" for="tax_rate">Tax rate (%)</label>
                            <input class="input" id="tax_rate" type="number" name="tax_rate" value="{{ old('tax_rate', $settings['tax_rate']) }}" min="0" max="50" step="0.01" required inputmode="decimal">
                            @error('tax_rate')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-field">
                            <label class="field-label" for="order_prefix">Order prefix</label>
                            <input class="input" id="order_prefix" type="text" name="order_prefix" value="{{ old('order_prefix', $settings['order_prefix']) }}" maxlength="10" required>
                            @error('order_prefix')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="form-grid form-grid-2">
                        <div class="form-field">
                            <label class="field-label" for="delivery_fee">Delivery fee</label>
                            <input class="input" id="delivery_fee" type="number" name="delivery_fee" value="{{ old('delivery_fee', $settings['delivery_fee']) }}" min="0" max="9999" step="0.01" required inputmode="decimal">
                            @error('delivery_fee')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-field">
                            <label class="field-label" for="free_delivery_threshold">Free delivery over</label>
                            <input class="input" id="free_delivery_threshold" type="number" name="free_delivery_threshold" value="{{ old('free_delivery_threshold', $settings['free_delivery_threshold']) }}" min="0" max="999999" step="0.01" required inputmode="decimal">
                            <span class="field-hint">Set both fees to 0 to disable delivery charges.</span>
                            @error('free_delivery_threshold')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                    </div>
                </section>

                <div class="admin-form-actions">
                    <button class="button button-primary" type="submit">Save settings</button>
                    <a class="button button-ghost" href="{{ route('admin.dashboard') }}">Cancel</a>
                </div>
            </div>

            <aside class="admin-settings-aside">
                <section class="admin-card">
                    <h2>Payments</h2>
                    <div class="settings-status">
                        <span class="status-badge status-positive">Cash on delivery</span>
                        <span class="status-badge status-neutral">Card disabled</span>
                    </div>
                    <p>Card payments are intentionally unavailable until a real payment provider is connected. Checkout rejects the card option.</p>
                </section>

                <section class="admin-card">
                    <h2>AI assistant</h2>
                    <div class="settings-status">
                        <span class="status-badge {{ config('services.gemini.key') && config('services.gemini.model') ? 'status-positive' : 'status-pending' }}">
                            {{ config('services.gemini.key') && config('services.gemini.model') ? 'Connected' : 'Local demo mode' }}
                        </span>
                    </div>
                    <p>When Gemini is not configured, smart lists use the local catalogue matcher and are clearly labelled as a demo. Provider keys are managed in the environment, not here.</p>
                </section>

                <section class="admin-card">
                    <h2>Good to know</h2>
                    <ul class="check-list">
                        <li>@include('components.icon', ['name' => 'check', 'size' => 16]) Settings are cached for one hour</li>
                        <li>@include('components.icon', ['name' => 'check', 'size' => 16]) Saving clears the cache immediately</li>
                        <li>@include('components.icon', ['name' => 'check', 'size' => 16]) Existing orders keep their snapshots</li>
                    </ul>
                </section>
            </aside>
        </div>
    </form>
@endsection
