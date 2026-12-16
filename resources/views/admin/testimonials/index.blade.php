@extends('admin.layout')

@section('title', 'Testimonials')
@section('heading', 'Testimonials')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <p class="text-secondary small mb-0">Manage client testimonials displayed in section 04.</p>
        <a href="{{ route('admin.testimonials.create') }}" class="btn btn-accent btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Add Testimonial
        </a>
    </div>

    <div class="card bg-dark border-secondary-subtle">
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px;">#</th>
                        <th>Avatar</th>
                        <th>Author</th>
                        <th>Quote</th>
                        <th>Rating</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($testimonials as $testimonial)
                        <tr>
                            <td class="text-secondary">{{ $testimonial->sort_order }}</td>
                            <td>
                                <img src="{{ $testimonial->avatarUrl() }}" alt="" width="44" height="44" class="rounded-circle object-fit-cover border border-secondary">
                            </td>
                            <td>
                                <div class="fw-semibold text-white">{{ $testimonial->author_name }}</div>
                                <div class="small text-secondary">{{ $testimonial->author_role }}</div>
                            </td>
                            <td class="small text-secondary text-truncate" style="max-width: 280px;">{{ $testimonial->quote }}</td>
                            <td class="accent-text">{{ $testimonial->clampedRating() }}/5</td>
                            <td>
                                <span class="badge {{ $testimonial->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                    {{ $testimonial->is_active ? 'Visible' : 'Hidden' }}
                                </span>
                            </td>
                            <td>
                                @include('admin.partials.row-actions', [
                                    'resource' => 'testimonials',
                                    'item' => $testimonial,
                                    'isFirst' => $loop->first,
                                    'isLast' => $loop->last,
                                    'confirmText' => 'Delete testimonial from "' . $testimonial->author_name . '"?',
                                ])
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-4">No testimonials yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
