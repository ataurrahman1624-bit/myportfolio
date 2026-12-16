@extends('admin.layout')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
    <div class="row g-3">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card bg-dark border-secondary-subtle h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-secondary small mb-1">Projects</p>
                        <h2 class="h3 mb-0 fw-bold text-white">{{ $projectsCount }}</h2>
                    </div>
                    <div class="fs-2 accent-text"><i class="bi bi-kanban"></i></div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card bg-dark border-secondary-subtle h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-secondary small mb-1">Skills</p>
                        <h2 class="h3 mb-0 fw-bold text-white">{{ $skillsCount }}</h2>
                    </div>
                    <div class="fs-2 accent-text"><i class="bi bi-lightning-charge"></i></div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card bg-dark border-secondary-subtle h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-secondary small mb-1">Total Messages</p>
                        <h2 class="h3 mb-0 fw-bold text-white">{{ $totalMessagesCount }}</h2>
                    </div>
                    <div class="fs-2 accent-text"><i class="bi bi-envelope"></i></div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card bg-dark border-secondary-subtle h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-secondary small mb-1">Unread Messages</p>
                        <h2 class="h3 mb-0 fw-bold accent-text">{{ $unreadMessagesCount }}</h2>
                    </div>
                    <div class="fs-2 accent-text"><i class="bi bi-envelope-exclamation"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card bg-dark border-secondary-subtle mt-4">
        <div class="card-header bg-transparent border-secondary-subtle d-flex justify-content-between align-items-center">
            <h2 class="h6 mb-0 text-white">Latest 5 Messages</h2>
            <a href="{{ route('admin.messages.index') }}" class="btn btn-outline-light btn-sm">View all</a>
        </div>
        <div class="list-group list-group-flush">
            @forelse ($latestMessages as $msg)
                <a href="{{ route('admin.messages.show', $msg) }}" class="list-group-item list-group-item-action bg-dark text-light border-secondary-subtle d-flex justify-content-between align-items-center gap-3">
                    <div class="min-w-0">
                        <div class="d-flex align-items-center gap-2">
                            @if (! $msg->is_read)
                                <span class="badge text-bg-warning">Unread</span>
                            @endif
                            <span class="fw-semibold text-white">{{ $msg->subject }}</span>
                        </div>
                        <div class="small text-secondary text-truncate">
                            {{ $msg->name }} ({{ $msg->email }})
                        </div>
                    </div>
                    <span class="small text-secondary text-nowrap">{{ $msg->created_at?->diffForHumans() }}</span>
                </a>
            @empty
                <div class="p-4 text-center text-secondary small">No contact messages yet.</div>
            @endforelse
        </div>
    </div>
@endsection
