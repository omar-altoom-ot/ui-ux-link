@extends('layouts.user')

@section('title', 'Contact us')
@section('meta_description', 'Questions about an order, a product or a delivery? Talk to the SmartCommerce team.')

@section('content')
    <div class="container">
        @include('components.breadcrumbs', ['items' => [['label' => 'Contact']]])

        <header class="page-head page-head-split">
            <div>
                <span class="eyebrow">We are here to help</span>
                <h1>Talk to a real person.</h1>
                <p>Order questions, product requests, delivery notes — send a message and we will reply within one working day.</p>
            </div>
            <div class="page-head-aside">
                <span class="status-dot"></span>
                <div>
                    <strong>{{ $store['support_hours'] }}</strong>
                    <span>Support hours, Amman time</span>
                </div>
            </div>
        </header>

        <div class="contact-layout">
            <section class="panel contact-form-panel" aria-labelledby="contact-form-title">
                <div class="panel-head">
                    <div>
                        <h2 id="contact-form-title">Send us a message</h2>
                        <p>Fill in the details and we will route it to the right team.</p>
                    </div>
                </div>

                <form method="post" action="{{ route('contact.store') }}" class="form-stack" novalidate>
                    @csrf

                    <div class="form-grid form-grid-2">
                        <div class="form-field">
                            <label class="field-label" for="name">Your name</label>
                            <input class="input" id="name" type="text" name="name" value="{{ old('name', auth()->user()?->name) }}" autocomplete="name" maxlength="120" required @error('name') aria-invalid="true" @enderror>
                            @error('name')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-field">
                            <label class="field-label" for="contact-email">Email address</label>
                            <input class="input" id="contact-email" type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" autocomplete="email" inputmode="email" maxlength="190" required @error('email') aria-invalid="true" @enderror>
                            @error('email')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="form-field">
                        <label class="field-label" for="subject">Subject <span class="field-hint">optional</span></label>
                        <input class="input" id="subject" type="text" name="subject" value="{{ old('subject') }}" maxlength="160" placeholder="Order, product or delivery question" @error('subject') aria-invalid="true" @enderror>
                        @error('subject')<span class="field-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-field">
                        <label class="field-label" for="message">Message</label>
                        <textarea class="textarea" id="message" name="message" rows="7" maxlength="4000" required @error('message') aria-invalid="true" @enderror>{{ old('message') }}</textarea>
                        <span class="field-hint">Include your order number if your question is about a delivery.</span>
                        @error('message')<span class="field-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-actions">
                        <button class="button button-primary" type="submit">@include('components.icon', ['name' => 'mail', 'size' => 17]) Send message</button>
                        <span class="field-hint">We never share your details.</span>
                    </div>
                </form>
            </section>

            <aside class="contact-aside">
                <div class="contact-card">
                    <span class="contact-card-icon">@include('components.icon', ['name' => 'mail', 'size' => 20])</span>
                    <div>
                        <h3>Email</h3>
                        <a href="mailto:{{ $store['email'] }}">{{ $store['email'] }}</a>
                        <p>Best for order and account questions.</p>
                    </div>
                </div>
                <div class="contact-card">
                    <span class="contact-card-icon">@include('components.icon', ['name' => 'phone', 'size' => 20])</span>
                    <div>
                        <h3>Phone</h3>
                        <a href="tel:{{ preg_replace('/\s+/', '', $store['phone'] ?? '') }}">{{ $store['phone'] }}</a>
                        <p>Call during support hours for urgent delivery issues.</p>
                    </div>
                </div>
                <div class="contact-card">
                    <span class="contact-card-icon">@include('components.icon', ['name' => 'pin', 'size' => 20])</span>
                    <div>
                        <h3>Visit</h3>
                        <span>{{ $store['address'] }}</span>
                        <p>Storefront pickup is available on request.</p>
                    </div>
                </div>

                <div class="contact-tip">
                    <h3>Faster answers</h3>
                    <ul>
                        <li><a href="{{ route('orders') }}">Check an order status</a></li>
                        <li><a href="{{ route('privacy') }}">Read the privacy policy</a></li>
                        <li><a href="{{ route('terms') }}">Read delivery terms</a></li>
                    </ul>
                </div>
            </aside>
        </div>
    </div>
@endsection
