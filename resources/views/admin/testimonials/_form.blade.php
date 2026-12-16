<div class="row g-3">
    <div class="col-md-5">
        <label for="author_name" class="form-label small">Author Name</label>
        <input type="text" id="author_name" name="author_name" value="{{ old('author_name', $testimonial->author_name) }}" class="form-control" required>
    </div>
    <div class="col-md-5">
        <label for="author_role" class="form-label small">Author Role / Company</label>
        <input type="text" id="author_role" name="author_role" value="{{ old('author_role', $testimonial->author_role) }}" class="form-control" required>
    </div>
    <div class="col-md-2">
        <label for="rating" class="form-label small">Rating (1–5)</label>
        <input type="number" id="rating" name="rating" value="{{ old('rating', $testimonial->rating) }}" class="form-control" min="1" max="5" required>
    </div>
    <div class="col-12">
        <label for="quote" class="form-label small">Quote</label>
        <textarea id="quote" name="quote" rows="4" class="form-control" required>{{ old('quote', $testimonial->quote) }}</textarea>
    </div>
    <div class="col-md-6">
        <label for="avatar" class="form-label small">Avatar Image (JPG/PNG/WEBP, max 2 MB)</label>
        <input type="file" id="avatar" name="avatar" class="form-control" accept=".jpg,.jpeg,.png,.webp">
        @if ($testimonial->exists && $testimonial->avatar_path)
            <div class="mt-2 d-flex align-items-center gap-2">
                <img src="{{ $testimonial->avatarUrl() }}" alt="" width="44" height="44" class="rounded-circle object-fit-cover border border-secondary">
                <span class="small text-secondary">{{ $testimonial->avatar_path }}</span>
            </div>
        @endif
    </div>
    <div class="col-md-3">
        <label for="sort_order" class="form-label small">Order</label>
        <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $testimonial->sort_order) }}" class="form-control" min="0">
    </div>
    <div class="col-md-3 d-flex align-items-end">
        <div class="form-check mb-2">
            <input type="checkbox" id="is_active" name="is_active" value="1" class="form-check-input" {{ old('is_active', $testimonial->is_active) ? 'checked' : '' }}>
            <label for="is_active" class="form-check-label small">Visible</label>
        </div>
    </div>
</div>
