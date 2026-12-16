<div class="row g-3">
    <div class="col-md-8">
        <label for="title" class="form-label small">Project Title</label>
        <input type="text" id="title" name="title" value="{{ old('title', $project->title) }}" class="form-control" required>
    </div>
    <div class="col-md-2">
        <label for="year" class="form-label small">Year</label>
        <input type="text" id="year" name="year" value="{{ old('year', $project->year) }}" class="form-control" required>
    </div>
    <div class="col-md-2">
        <label for="sort_order" class="form-label small">Order</label>
        <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $project->sort_order) }}" class="form-control" min="0">
    </div>
    <div class="col-md-6">
        <label for="role" class="form-label small">Role</label>
        <input type="text" id="role" name="role" value="{{ old('role', $project->role) }}" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label for="image_alt" class="form-label small">Image Alt Text</label>
        <input type="text" id="image_alt" name="image_alt" value="{{ old('image_alt', $project->image_alt) }}" class="form-control">
    </div>
    <div class="col-12">
        <label for="description" class="form-label small">Description</label>
        <textarea id="description" name="description" rows="4" class="form-control" required>{{ old('description', $project->description) }}</textarea>
    </div>
    <div class="col-md-6">
        <label for="live_url" class="form-label small">Live Demo URL</label>
        <input type="url" id="live_url" name="live_url" value="{{ old('live_url', $project->live_url) }}" class="form-control" placeholder="https://...">
    </div>
    <div class="col-md-6">
        <label for="github_url" class="form-label small">GitHub URL</label>
        <input type="url" id="github_url" name="github_url" value="{{ old('github_url', $project->github_url) }}" class="form-control" placeholder="https://github.com/...">
    </div>
    <div class="col-md-6">
        <label for="image" class="form-label small">
            Project Image (JPG/PNG/WEBP, max 2 MB) {{ $project->exists ? '(leave blank to keep current)' : '(required)' }}
        </label>
        <input type="file" id="image" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp" {{ $project->exists ? '' : 'required' }}>
        @if ($project->exists && $project->image_path)
            <div class="mt-2 d-flex align-items-center gap-2">
                <img src="{{ $project->imageUrl() }}" alt="" width="80" height="48" class="rounded object-fit-cover border border-secondary">
                <span class="small text-secondary">{{ $project->image_path }}</span>
            </div>
        @endif
    </div>
    <div class="col-md-6 d-flex align-items-end">
        <div class="form-check mb-2">
            <input type="checkbox" id="is_active" name="is_active" value="1" class="form-check-input" {{ old('is_active', $project->is_active) ? 'checked' : '' }}>
            <label for="is_active" class="form-check-label small">Visible on public site</label>
        </div>
    </div>
</div>
