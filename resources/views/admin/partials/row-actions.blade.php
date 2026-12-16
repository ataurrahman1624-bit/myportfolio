@props([
    'resource',
    'item',
    'isFirst' => false,
    'isLast' => false,
    'confirmText' => 'Delete this item? This cannot be undone.',
])

<div class="d-flex flex-wrap align-items-center justify-content-end gap-1">
    <form method="POST" action="{{ route("admin.{$resource}.move", [$item, 'up']) }}" class="d-inline">
        @csrf
        @method('PATCH')
        <button type="submit" class="btn btn-outline-secondary btn-sm" title="Move up" @disabled($isFirst)>
            <i class="bi bi-arrow-up"></i>
        </button>
    </form>

    <form method="POST" action="{{ route("admin.{$resource}.move", [$item, 'down']) }}" class="d-inline">
        @csrf
        @method('PATCH')
        <button type="submit" class="btn btn-outline-secondary btn-sm" title="Move down" @disabled($isLast)>
            <i class="bi bi-arrow-down"></i>
        </button>
    </form>

    <form method="POST" action="{{ route("admin.{$resource}.toggle", $item) }}" class="d-inline">
        @csrf
        @method('PATCH')
        <button
            type="submit"
            class="btn btn-sm {{ $item->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}"
            title="{{ $item->is_active ? 'Hide from public site' : 'Show on public site' }}"
        >
            <i class="bi {{ $item->is_active ? 'bi-eye-slash' : 'bi-eye' }}"></i>
        </button>
    </form>

    <a href="{{ route("admin.{$resource}.edit", $item) }}" class="btn btn-outline-light btn-sm" title="Edit">
        <i class="bi bi-pencil"></i>
    </a>

    <form method="POST" action="{{ route("admin.{$resource}.destroy", $item) }}" class="d-inline" onsubmit="return confirm({{ json_encode($confirmText) }});">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-outline-danger btn-sm" title="Delete">
            <i class="bi bi-trash"></i>
        </button>
    </form>
</div>
