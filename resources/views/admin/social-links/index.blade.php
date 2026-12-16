@extends('admin.layout')

@section('title', 'Social Links')
@section('heading', 'Social Links')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <p class="text-secondary small mb-0">Manage social profiles shown in the Hero, Contact, and Mobile Drawer.</p>
        <a href="{{ route('admin.social-links.create') }}" class="btn btn-accent btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Add Social Link
        </a>
    </div>

    <div class="card bg-dark border-secondary-subtle">
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px;">#</th>
                        <th>Platform</th>
                        <th>Placements</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($socialLinks as $socialLink)
                        <tr>
                            <td class="text-secondary">{{ $socialLink->sort_order }}</td>
                            <td>
                                <div class="fw-semibold text-white">
                                    <i class="bi {{ $socialLink->icon_class }} accent-text me-1"></i> {{ $socialLink->platform }}
                                </div>
                                <div class="small text-secondary text-truncate" style="max-width: 280px;">{{ $socialLink->url }}</div>
                            </td>
                            <td class="small">
                                @if ($socialLink->show_in_hero)<span class="badge text-bg-dark border border-secondary">Hero</span>@endif
                                @if ($socialLink->show_in_contact)<span class="badge text-bg-dark border border-secondary">Contact</span>@endif
                                @if ($socialLink->show_in_drawer)<span class="badge text-bg-dark border border-secondary">Drawer</span>@endif
                            </td>
                            <td>
                                <span class="badge {{ $socialLink->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                    {{ $socialLink->is_active ? 'Visible' : 'Hidden' }}
                                </span>
                            </td>
                            <td>
                                @include('admin.partials.row-actions', [
                                    'resource' => 'social-links',
                                    'item' => $socialLink,
                                    'isFirst' => $loop->first,
                                    'isLast' => $loop->last,
                                    'confirmText' => 'Delete social link "' . $socialLink->platform . '"?',
                                ])
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-secondary py-4">No social links yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
