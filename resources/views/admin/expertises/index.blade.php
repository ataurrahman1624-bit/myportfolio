@extends('admin.layout')

@section('title', 'Areas of Expertise')
@section('heading', 'Areas of Expertise')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <p class="text-secondary small mb-0">Manage expertise cards displayed in section 02.</p>
        <a href="{{ route('admin.expertises.create') }}" class="btn btn-accent btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Add Expertise
        </a>
    </div>

    <div class="card bg-dark border-secondary-subtle">
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px;">#</th>
                        <th>Card</th>
                        <th>Theme</th>
                        <th>Tags</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($expertises as $expertise)
                        <tr>
                            <td class="text-secondary">{{ $expertise->sort_order }}</td>
                            <td>
                                <div class="fw-semibold text-white">
                                    <i class="bi {{ $expertise->icon_class }} accent-text me-1"></i> {{ $expertise->title }}
                                </div>
                                <div class="small text-secondary text-truncate" style="max-width: 340px;">{{ $expertise->description }}</div>
                            </td>
                            <td><span class="badge text-bg-secondary">{{ $expertise->color_theme }}</span></td>
                            <td class="small text-secondary">{{ implode(', ', $expertise->tags ?? []) }}</td>
                            <td>
                                <span class="badge {{ $expertise->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                    {{ $expertise->is_active ? 'Visible' : 'Hidden' }}
                                </span>
                            </td>
                            <td>
                                @include('admin.partials.row-actions', [
                                    'resource' => 'expertises',
                                    'item' => $expertise,
                                    'isFirst' => $loop->first,
                                    'isLast' => $loop->last,
                                    'confirmText' => 'Delete expertise "' . $expertise->title . '"?',
                                ])
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-4">No expertise cards yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
