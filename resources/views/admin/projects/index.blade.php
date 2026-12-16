@extends('admin.layout')

@section('title', 'Projects')
@section('heading', 'Projects')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <p class="text-secondary small mb-0">Manage featured portfolio projects displayed in section 01.</p>
        <a href="{{ route('admin.projects.create') }}" class="btn btn-accent btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Add Project
        </a>
    </div>

    <div class="card bg-dark border-secondary-subtle">
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px;">#</th>
                        <th>Preview</th>
                        <th>Title &amp; Role</th>
                        <th>Year</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($projects as $project)
                        <tr>
                            <td class="text-secondary">{{ $project->sort_order }}</td>
                            <td>
                                <img src="{{ $project->imageUrl() }}" alt="" width="72" height="44" class="rounded object-fit-cover border border-secondary">
                            </td>
                            <td>
                                <div class="fw-semibold text-white">{{ $project->title }}</div>
                                <div class="small text-secondary">{{ $project->role }}</div>
                            </td>
                            <td>{{ $project->year }}</td>
                            <td>
                                <span class="badge {{ $project->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                    {{ $project->is_active ? 'Visible' : 'Hidden' }}
                                </span>
                            </td>
                            <td>
                                @include('admin.partials.row-actions', [
                                    'resource' => 'projects',
                                    'item' => $project,
                                    'isFirst' => $loop->first,
                                    'isLast' => $loop->last,
                                    'confirmText' => 'Delete project "' . $project->title . '"?',
                                ])
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-4">No projects yet. Add your first project.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
