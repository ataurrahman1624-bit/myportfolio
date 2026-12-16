@extends('admin.layout')

@section('title', 'View Message')
@section('heading', 'Message Details')

@section('content')
    <div class="mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <a href="{{ route('admin.messages.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Back to Inbox
        </a>

        <div class="d-flex gap-2">
            <form method="POST" action="{{ route('admin.messages.toggle-read', $message) }}">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-sm {{ $message->is_read ? 'btn-outline-warning' : 'btn-outline-success' }}">
                    <i class="bi {{ $message->is_read ? 'bi-envelope' : 'bi-check2' }} me-1"></i>
                    {{ $message->is_read ? 'Mark as Unread' : 'Mark as Read' }}
                </button>
            </form>

            <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('Delete this message permanently?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-trash me-1"></i> Delete
                </button>
            </form>
        </div>
    </div>

    <div class="card bg-dark border-secondary-subtle">
        <div class="card-header bg-transparent border-secondary-subtle d-flex justify-content-between align-items-start flex-wrap gap-2 py-3">
            <div>
                <h2 class="h5 text-white mb-1">{{ $message->subject }}</h2>
                <div class="small text-secondary">
                    From <strong class="text-light">{{ $message->name }}</strong>
                    &lt;<a href="mailto:{{ $message->email }}" class="accent-text text-decoration-none">{{ $message->email }}</a>&gt;
                </div>
            </div>
            <div class="text-end small text-secondary">
                <div>{{ $message->created_at?->format('M d, Y H:i') }}</div>
                <div>IP: {{ $message->ip_address ?? 'N/A' }}</div>
            </div>
        </div>
        <div class="card-body py-4">
            <p class="mb-0 text-light" style="line-height: 1.75;">{!! nl2br(e($message->message)) !!}</p>
        </div>
        <div class="card-footer bg-transparent border-secondary-subtle d-flex justify-content-between align-items-center small text-secondary">
            <span>Status: {{ $message->is_read ? 'Read' : 'Unread' }}</span>
            @if ($message->read_at)
                <span>Read at {{ $message->read_at->format('M d, Y H:i') }}</span>
            @endif
        </div>
    </div>
@endsection
