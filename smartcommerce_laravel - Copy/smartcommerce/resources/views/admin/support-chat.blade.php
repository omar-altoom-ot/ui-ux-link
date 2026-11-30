@extends('layouts.admin')

@section('title', 'Live support')

@section('content')
    <h1 class="support-title">Live support</h1>
    <div class="support-layout" data-support-inbox="{{ route('admin.support-chat') }}">
        <aside class="panel support-panel">
            <h2 class="support-inbox-title">@include('components.icon', ['name' => 'message', 'size' => 18]) <span>Conversations</span></h2>
            <ul data-support-customers></ul>
            <p data-support-empty>No conversations yet.</p>
            <p data-support-inbox-error role="status" hidden>Could not connect. Try again.</p>
            <a class="support-archive" href="{{ route('admin.messages') }}">@include('components.icon', ['name' => 'mail', 'size' => 16]) <span>Contact form messages</span></a>
        </aside>
        @if($customer)
            @include('components.support-conversation', ['endpoint' => route('admin.support-chat', $customer), 'admin' => true, 'heading' => $customer->name])
        @else
            <div class="support-empty">
                <span class="support-emblem">@include('components.icon', ['name' => 'message', 'size' => 26])</span>
                <p>Select a conversation to reply.</p>
            </div>
            @push('scripts')
                <script src="{{ asset('js/support-chat.js') }}" defer></script>
            @endpush
        @endif
    </div>
@endsection
