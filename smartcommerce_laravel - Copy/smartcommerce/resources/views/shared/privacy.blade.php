@extends('layouts.user')

@section('title', 'Privacy policy')
@section('meta_description', 'How SmartCommerce collects, uses and protects your personal information.')

@section('content')
    <div class="container container-narrow">
        @include('components.breadcrumbs', ['items' => [['label' => 'Privacy']]])

        <header class="prose-head">
            <span class="eyebrow">Your data, explained</span>
            <h1>Privacy policy</h1>
            <p class="prose-meta">Last updated {{ now()->format('j F Y') }} · Applies to the {{ $store['name'] }} storefront and admin workspace.</p>
        </header>

        <article class="prose">
            <h2>1. What we collect</h2>
            <p>We collect the details you give us when you create an account, place an order, write a review or contact support: your name, email address, phone number, delivery address, order contents and any message you send. We also record basic technical information such as your browser type and the pages you visit so we can keep the store secure and working.</p>

            <h2>2. Why we use it</h2>
            <ul>
                <li>To create and secure your account, and to sign you in.</li>
                <li>To prepare, deliver and support your orders.</li>
                <li>To answer messages, moderate reviews and resolve disputes.</li>
                <li>To understand which parts of the store work well and improve them.</li>
                <li>To meet accounting, tax and legal obligations.</li>
            </ul>

            <h2>3. Payments</h2>
            <p>This store currently offers cash on delivery only. We do not collect or store card numbers. If a card provider is added in future, payment details will be handled by that provider and this policy will be updated before the option goes live.</p>

            <h2>4. Who can see your data</h2>
            <p>Only authorised store staff can see order and account information, and only where they need it to do their job. We use service providers for hosting, email delivery and error monitoring. They process data on our instructions and are not allowed to use it for their own marketing.</p>

            <h2>5. How long we keep it</h2>
            <p>Account details are kept while your account is open. Order records are kept for as long as accounting rules require. Contact messages and reviews are kept for up to two years unless they are needed for a dispute. You can ask us to delete an account that has no outstanding orders.</p>

            <h2>6. Your choices</h2>
            <p>You can update your name, email, phone and delivery area from your profile at any time. You can ask for a copy of your data, ask us to correct it, or ask us to delete it by emailing <a href="mailto:{{ $store['email'] }}">{{ $store['email'] }}</a>. We may need to verify that the request comes from you.</p>

            <h2>7. Cookies</h2>
            <p>We use a small number of essential cookies to keep you signed in, protect forms against cross-site request forgery and remember your cart. We do not use advertising trackers. Clearing cookies will sign you out and empty your saved session.</p>

            <h2>8. Security</h2>
            <p>Passwords are stored using one-way hashing. Access to the admin workspace is limited to administrator accounts. No system is perfectly secure, so please use a unique password and tell us straight away if you notice unusual activity.</p>

            <h2>9. Contact</h2>
            <p>Questions about this policy? Email <a href="mailto:{{ $store['email'] }}">{{ $store['email'] }}</a> or use the <a href="{{ route('contact') }}">contact form</a>. Our postal address is {{ $store['address'] }}.</p>
        </article>

        <footer class="prose-foot">
            <a class="button button-secondary" href="{{ route('terms') }}">Read the terms of service</a>
            <a class="button button-ghost" href="{{ route('contact') }}">Contact the team</a>
        </footer>
    </div>
@endsection
