@extends('admin.layout')

@section('title', 'Skills Ticker')
@section('heading', 'Skills Ticker')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <p class="text-secondary small mb-0">Manage skills shown in the marquee ticker below the Hero section.</p>
        <a href="{{ route('admin.skills.create') }}" class="btn btn-accent btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Add Skill
        </a>
    </div>

    <div class="card bg-dark border-secondary-subtle">
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px;">#</th>
                        <th>Skill Name</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($skills as $skill)
                        <tr>
                            <td class="text-secondary">{{ $skill->sort_order }}</td>
                            <td class="fw-semibold text-white">{{ $skill->name }}</td>
                            <td>
                                <span class="badge {{ $skill->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                    {{ $skill->is_active ? 'Visible' : 'Hidden' }}
                                </span>
                            </td>
                            <td>
                                @include('admin.partials.row-actions', [
                                    'resource' => 'skills',
                                    'item' => $skill,
                                    'isFirst' => $loop->first,
                                    'isLast' => $loop->last,
                                    'confirmText' => 'Delete skill "' . $skill->name . '"?',
                                ])
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-secondary py-4">No skills yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
