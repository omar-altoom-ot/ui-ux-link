@extends('layouts.admin')

@section('title', 'Messages')

@section('content')
    <a class="button button-secondary" href="{{ route('admin.support-chat') }}">Live support</a>
    <div class="admin-page-head">
        <div>
            <span class="eyebrow">Engagement</span>
            <h1>Messages</h1>
            <p>{{ number_format($unreadCount) }} unread contact form {{ \Illuminate\Support\Str::plural('message', $unreadCount) }}.</p>
        </div>
    </div>

    <div class="status-tabs" role="navigation" aria-label="Filter messages">
        <a class="chip-tab {{ ! request('status') ? 'is-active' : '' }}" href="{{ route('admin.messages') }}">All <span>{{ $messages->total() }}</span></a>
        <a class="chip-tab {{ request('status') === 'unread' ? 'is-active' : '' }}" href="{{ route('admin.messages', ['status' => 'unread']) }}">Unread <span>{{ $unreadCount }}</span></a>
        <a class="chip-tab {{ request('status') === 'read' ? 'is-active' : '' }}" href="{{ route('admin.messages', ['status' => 'read']) }}">Read</a>
    </div>

    @if($messages->isEmpty())
        @include('components.empty-state', [
            'icon' => 'message',
            'title' => request('status') ? 'Nothing here' : 'No messages yet',
            'text' => 'Messages sent through the storefront contact form will appear here.',
            'actionUrl' => route('admin.messages'),
            'actionLabel' => 'View all messages',
        ])
    @else
        <div class="message-admin-list">
            @foreach($messages as $message)
                <article class="admin-card message-admin-card {{ $message->is_read ? '' : 'is-unread' }}">
                    <header class="message-admin-head">
                        <div>
                            <span class="message-status">{{ $message->is_read ? 'Read' : 'New' }}</span>
                            <h2>{{ $message->subject ?: 'No subject' }}</h2>
                            <p>
                                <strong>{{ $message->name }}</strong>
                                <a href="mailto:{{ $message->email }}">{{ $message->email }}</a>
                                <time datetime="{{ $message->created_at->toIso8601String() }}">{{ $message->created_at->format('j M Y, H:i') }}</time>
                            </p>
                        </div>
                        <div class="message-admin-actions">
                            <form method="post" action="{{ route('api.admin.messages.toggle', $message) }}">
                                @csrf
                                @method('patch')
                                <button class="button button-secondary button-sm" type="submit">{{ $message->is_read ? 'Mark unread' : 'Mark read' }}</button>
                            </form>
                            <form method="post" action="{{ route('api.admin.messages.destroy', $message) }}" onsubmit="return confirm('Delete this message permanently?')">
                                @csrf
                                @method('delete')
                                <button class="icon-link icon-link-danger" type="submit" aria-label="Delete message">@include('components.icon', ['name' => 'trash', 'size' => 16])</button>
                            </form>
                        </div>
                    </header>
                    <p class="message-admin-body">{{ $message->message }}</p>
                    <footer class="message-admin-foot">
                        <a class="button button-ghost button-sm" href="mailto:{{ $message->email }}?subject=Re: {{ urlencode($message->subject ?: 'Your message to '.$store['name']) }}">@include('components.icon', ['name' => 'mail', 'size' => 15]) Reply by email</a>
                    </footer>
                </article>
            @endforeach
        </div>

        {{ $messages->links() }}
    @endif
@endsection
