@extends('layouts.user')

@section('title', 'Terms of service')
@section('meta_description', 'The rules that apply when you shop with SmartCommerce.')

@section('content')
    <div class="container container-narrow">
        @include('components.breadcrumbs', ['items' => [['label' => 'Terms']]])

        <header class="prose-head">
            <span class="eyebrow">The practical details</span>
            <h1>Terms of service</h1>
            <p class="prose-meta">Last updated {{ now()->format('j F Y') }} · These terms apply every time you use {{ $store['name'] }}.</p>
        </header>

        <article class="prose">
            <h2>1. Using the store</h2>
            <p>You must be at least 18 years old, or have permission from a parent or guardian, to place an order. Keep your account details accurate and your password private. You are responsible for activity carried out through your account.</p>

            <h2>2. Products and availability</h2>
            <p>We describe products as accurately as we can. Packaging, weights and images may vary slightly between deliveries. Stock is checked again when you place an order; if an item becomes unavailable we may remove it or contact you before dispatch. Prices and promotions can change without notice, but the price shown at checkout is the price that applies to that order.</p>

            <h2>3. Orders and delivery</h2>
            <p>Placing an order creates a request to buy; it is accepted when we confirm it. Orders are delivered to the address you enter at checkout. Please provide a reachable phone number and accurate delivery details. Delivery estimates are guides, not guarantees, and may be affected by weather, traffic or events outside our control.</p>

            <h2>4. Payment</h2>
            <p>The store currently accepts cash on delivery only. Card payment is intentionally disabled until a payment provider is connected. You agree to pay the full order total on delivery, including any delivery fee shown at checkout.</p>

            <h2>5. Cancellations and returns</h2>
            <p>You can cancel an order from your account while its status is still <strong>Order received</strong>. After preparation begins, contact the store and we will help where possible. Fresh and perishable goods cannot be returned unless they are faulty or not what you ordered. For other items, contact us within 48 hours of delivery with your order number.</p>

            <h2>6. Reviews and messages</h2>
            <p>Reviews must describe your own experience and must not contain abuse, personal data about others, or misleading claims. We moderate reviews before they appear. We may remove content that breaks these rules. Messages sent through the contact form may be kept so we can resolve your issue.</p>

            <h2>7. Acceptable use</h2>
            <p>Do not attempt to break into the store, scrape it at a harmful rate, place fraudulent orders, or use another person's account. Access may be suspended if we reasonably believe these terms have been broken.</p>

            <h2>8. Our responsibility</h2>
            <p>We are responsible for loss you suffer that is a foreseeable result of our failure to follow these terms. We are not responsible for indirect losses, such as lost profits, or for failures caused by events beyond our reasonable control. Nothing in these terms limits rights you have under mandatory consumer law.</p>

            <h2>9. Changes and contact</h2>
            <p>We may update these terms as the store changes; the date at the top always shows the current version. Questions? Email <a href="mailto:{{ $store['email'] }}">{{ $store['email'] }}</a> or use the <a href="{{ route('contact') }}">contact form</a>.</p>
        </article>

        <footer class="prose-foot">
            <a class="button button-secondary" href="{{ route('privacy') }}">Read the privacy policy</a>
            <a class="button button-ghost" href="{{ route('contact') }}">Contact the team</a>
        </footer>
    </div>
@endsection
