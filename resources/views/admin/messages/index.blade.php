@extends('admin.layout')

@section('title', 'Messages Inbox')
@section('heading', 'Messages Inbox')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <p class="text-secondary small mb-0">
            Incoming contact form submissions (newest first). Unread: <strong class="accent-text">{{ $unreadMessagesCount }}</strong>
        </p>
    </div>

    <div class="card bg-dark border-secondary-subtle">
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Status</th>
                        <th>Sender</th>
                        <th>Subject</th>
                        <th>Received</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($messages as $msg)
                        <tr class="{{ $msg->is_read ? '' : 'table-active border-start border-warning border-3' }}">
                            <td>
                                @if ($msg->is_read)
                                    <span class="badge text-bg-secondary">Read</span>
                                @else
                                    <span class="badge text-bg-warning">Unread</span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold text-white">{{ $msg->name }}</div>
                                <div class="small text-secondary">{{ $msg->email }}</div>
                            </td>
                            <td>
                                <a href="{{ route('admin.messages.show', $msg) }}" class="text-decoration-none {{ $msg->is_read ? 'text-light' : 'fw-bold accent-text' }}">
                                    {{ $msg->subject }}
                                </a>
                            </td>
                            <td class="small text-secondary text-nowrap">
                                {{ $msg->created_at?->format('M d, Y H:i') }}
                            </td>
                            <td>
                                <div class="d-flex justify-content-end gap-1">
                                    <a href="{{ route('admin.messages.show', $msg) }}" class="btn btn-outline-light btn-sm" title="View message">
                                        <i class="bi bi-envelope-open"></i>
                                    </a>

                                    <form method="POST" action="{{ route('admin.messages.toggle-read', $msg) }}" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm {{ $msg->is_read ? 'btn-outline-warning' : 'btn-outline-success' }}" title="{{ $msg->is_read ? 'Mark as unread' : 'Mark as read' }}">
                                            <i class="bi {{ $msg->is_read ? 'bi-envelope' : 'bi-check2' }}"></i>
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('admin.messages.destroy', $msg) }}" class="d-inline" onsubmit="return confirm('Delete this message permanently?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Delete message">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-secondary py-4">No messages received yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($messages->hasPages())
        <div class="mt-3">
            {{ $messages->links() }}
        </div>
    @endif
@endsection
