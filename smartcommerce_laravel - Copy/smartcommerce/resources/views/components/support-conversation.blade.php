<div class="panel support-panel" data-support-chat="{{ $endpoint }}" data-support-admin="{{ $admin ? 'yes' : 'no' }}">
    <header class="support-thread-head">
        <span class="support-emblem">@include('components.icon', ['name' => $admin ? 'user' : 'message', 'size' => 19])</span>
        <h2 @if($admin) translate="no" @endif>{{ $heading }}</h2>
    </header>
    <div class="support-log" data-support-log role="log" aria-label="Conversation" tabindex="0">
        <p class="support-start" data-support-start>Start the conversation with a message.</p>
    </div>
    <form method="post" action="{{ $endpoint }}" class="support-compose">
        @csrf
        <label class="sr-only" for="support-body">Write a message</label>
        <textarea class="textarea" id="support-body" name="body" placeholder="Write a message" required maxlength="3000" rows="2"></textarea>
        <button class="button button-primary" type="submit">@include('components.icon', ['name' => 'arrow-right', 'size' => 17]) <span>Send</span></button>
    </form>
    <p data-support-error role="status" hidden>Could not connect. Try again.</p>
</div>

@push('scripts')
    <script src="{{ asset('js/support-chat.js') }}" defer></script>
@endpush
