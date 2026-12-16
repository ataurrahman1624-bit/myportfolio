<div class="row g-3">
    <div class="col-md-6">
        <label for="name" class="form-label small">Skill Name</label>
        <input type="text" id="name" name="name" value="{{ old('name', $skill->name) }}" class="form-control" required>
    </div>
    <div class="col-md-3">
        <label for="sort_order" class="form-label small">Order</label>
        <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $skill->sort_order) }}" class="form-control" min="0">
    </div>
    <div class="col-md-3 d-flex align-items-end">
        <div class="form-check mb-2">
            <input type="checkbox" id="is_active" name="is_active" value="1" class="form-check-input" {{ old('is_active', $skill->is_active) ? 'checked' : '' }}>
            <label for="is_active" class="form-check-label small">Visible</label>
        </div>
    </div>
</div>
