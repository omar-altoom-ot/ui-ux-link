@extends('layouts.user')

@section('title', 'Checkout')
@section('meta_description', 'Confirm your delivery details and place your SmartCommerce order.')

@section('content')
    <div class="container">
        @include('components.breadcrumbs', ['items' => [['label' => 'Basket', 'url' => route('cart')], ['label' => 'Checkout']]])

        <header class="page-head">
            <span class="eyebrow">Final step</span>
            <h1>Checkout</h1>
            <p>Confirm where the order is going and how you will pay. You can review everything before placing it.</p>
        </header>

        <div class="checkout-layout">
            <form method="post" action="{{ route('checkout.store') }}" class="checkout-form" novalidate>
                @csrf

                <section class="panel" aria-labelledby="contact-title">
                    <div class="panel-head">
                        <div>
                            <span class="panel-step">1</span>
                            <h2 id="contact-title">Contact details</h2>
                            <p>We use these only for this order and delivery updates.</p>
                        </div>
                    </div>

                    <div class="form-grid form-grid-2">
                        <div class="form-field">
                            <label class="field-label" for="email">Email address</label>
                            <input class="input" id="email" type="email" name="email" value="{{ old('email', auth()->user()->email) }}" autocomplete="email" inputmode="email" required>
                            @error('email')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-field">
                            <label class="field-label" for="phone">Phone number</label>
                            <input class="input" id="phone" type="tel" name="phone" value="{{ old('phone', auth()->user()->phone) }}" autocomplete="tel" required>
                            @error('phone')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                    </div>
                </section>

                <section class="panel" aria-labelledby="delivery-title">
                    <div class="panel-head">
                        <div>
                            <span class="panel-step">2</span>
                            <h2 id="delivery-title">Delivery address</h2>
                            <p>Please give the driver enough detail to find the door.</p>
                        </div>
                    </div>

                    <div class="form-grid form-grid-2">
                        <div class="form-field">
                            <label class="field-label" for="first_name">First name</label>
                            <input class="input" id="first_name" type="text" name="first_name" value="{{ old('first_name', explode(' ', auth()->user()->name)[0]) }}" autocomplete="given-name" maxlength="100" required>
                            @error('first_name')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-field">
                            <label class="field-label" for="last_name">Last name</label>
                            <input class="input" id="last_name" type="text" name="last_name" value="{{ old('last_name', explode(' ', auth()->user()->name, 2)[1] ?? '') }}" autocomplete="family-name" maxlength="100" required>
                            @error('last_name')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="form-field">
                        <label class="field-label" for="address">Street address</label>
                        <input class="input" id="address" type="text" name="address" value="{{ old('address') }}" autocomplete="street-address" maxlength="255" required placeholder="Building, street, floor or landmark">
                        @error('address')<span class="field-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-grid form-grid-2">
                        <div class="form-field">
                            <label class="field-label" for="city">City</label>
                            <input class="input" id="city" type="text" name="city" value="{{ old('city', auth()->user()->location) }}" autocomplete="address-level2" maxlength="100" required>
                            @error('city')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-field">
                            <label class="field-label" for="postal_code">Postal code <span class="field-hint">optional</span></label>
                            <input class="input" id="postal_code" type="text" name="postal_code" value="{{ old('postal_code') }}" autocomplete="postal-code" maxlength="30">
                            @error('postal_code')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="form-field">
                        <label class="field-label" for="notes">Delivery notes <span class="field-hint">optional</span></label>
                        <textarea class="textarea" id="notes" name="notes" rows="3" maxlength="2000" placeholder="Gate code, preferred time, or anything the driver should know.">{{ old('notes') }}</textarea>
                        @error('notes')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                </section>

                <section class="panel" aria-labelledby="payment-title">
                    <div class="panel-head">
                        <div>
                            <span class="panel-step">3</span>
                            <h2 id="payment-title">Payment</h2>
                            <p>Choose how you would like to pay.</p>
                        </div>
                    </div>

                    <div class="payment-options">
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="cod" @checked(old('payment_method', 'cod') === 'cod') required>
                            <span class="payment-option-icon">@include('components.icon', ['name' => 'truck', 'size' => 20])</span>
                            <span class="payment-option-body">
                                <strong>Cash on delivery</strong>
                                <span>Pay the driver when your order arrives. Available now.</span>
                            </span>
                            <span class="status-badge status-positive">Available</span>
                        </label>

                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="card" @checked(old('payment_method') === 'card') @disabled(!config('services.stripe.secret') || !config('services.stripe.webhook_secret'))>
                            <span class="payment-option-icon">@include('components.icon', ['name' => 'card', 'size' => 20])</span>
                            <span class="payment-option-body">
                                <strong>Card payment</strong>
                                <span>Pay securely on Stripe Checkout.</span>
                            </span>
                        </label>
                    </div>
                    @error('payment_method')<span class="field-error">{{ $message }}</span>@enderror
                    @error('cart')<span class="field-error">{{ $message }}</span>@enderror
                </section>

                <div class="checkout-submit">
                    <button class="button button-primary button-lg" type="submit">Place order · {{ number_format($totals['total'] / 100, 2) }} {{ $store['currency'] }}</button>
                    <p>By placing this order you agree to our <a href="{{ route('terms') }}">terms</a>. No card details are collected.</p>
                </div>
            </form>

            <aside class="checkout-summary" aria-labelledby="checkout-summary-title">
                <div class="panel">
                    <div class="panel-head">
                        <div>
                            <h2 id="checkout-summary-title">Your order</h2>
                            <p>{{ $cartItems->sum('quantity') }} {{ \Illuminate\Support\Str::plural('item', $cartItems->sum('quantity')) }}</p>
                        </div>
                        <a class="text-link" href="{{ route('cart') }}">Edit</a>
                    </div>

                    <ul class="checkout-items">
                        @foreach($cartItems as $item)
                            <li>
                                <span class="checkout-item-qty">{{ $item->quantity }}×</span>
                                <span class="checkout-item-name">{{ $item->product->name }}</span>
                                <span class="checkout-item-price">{{ number_format($item->product->priceInCents() * $item->quantity / 100, 2) }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <dl class="summary-list">
                        <div><dt>Subtotal</dt><dd>{{ number_format($totals['subtotal'] / 100, 2) }} {{ $store['currency'] }}</dd></div>
                        <div><dt>Tax @if($totals['tax_rate'] > 0)({{ rtrim(rtrim(number_format($totals['tax_rate'], 2), '0'), '.') }}%)@endif</dt><dd>{{ number_format($totals['tax'] / 100, 2) }} {{ $store['currency'] }}</dd></div>
                        <div>
                            <dt>Delivery</dt>
                            <dd>
                                @if($totals['free_delivery'])
                                    <span class="free-tag">Free</span>
                                @else
                                    {{ number_format($totals['delivery'] / 100, 2) }} {{ $store['currency'] }}
                                @endif
                            </dd>
                        </div>
                    </dl>

                    <div class="summary-total">
                        <span>Total</span>
                        <strong>{{ number_format($totals['total'] / 100, 2) }} {{ $store['currency'] }}</strong>
                    </div>
                </div>

                <div class="checkout-help panel">
                    <h3>Need a hand?</h3>
                    <p>Delivery questions or a change to your order? We are on {{ $store['support_hours'] }}.</p>
                    <a class="text-link" href="{{ route('contact') }}">Contact the store @include('components.icon', ['name' => 'arrow-right', 'size' => 14])</a>
                </div>
            </aside>
        </div>
    </div>
@endsection
