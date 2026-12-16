<div class="row g-3">
    <div class="col-md-6">
        <label for="title" class="form-label small">Card Heading</label>
        <input type="text" id="title" name="title" value="{{ old('title', $expertise->title) }}" class="form-control" required>
    </div>
    <div class="col-md-3">
        <label for="icon_class" class="form-label small">Bootstrap Icon Class</label>
        <input type="text" id="icon_class" name="icon_class" value="{{ old('icon_class', $expertise->icon_class) }}" class="form-control" placeholder="bi-terminal-fill" required>
    </div>
    <div class="col-md-3">
        <label for="color_theme" class="form-label small">Color Theme</label>
        <select id="color_theme" name="color_theme" class="form-select" required>
            @foreach (['purple', 'pink', 'orange', 'cyan'] as $theme)
                <option value="{{ $theme }}" @selected(old('color_theme', $expertise->color_theme) === $theme)>{{ ucfirst($theme) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-12">
        <label for="description" class="form-label small">Description</label>
        <textarea id="description" name="description" rows="3" class="form-control" required>{{ old('description', $expertise->description) }}</textarea>
    </div>
    <div class="col-md-8">
        <label for="tags_input" class="form-label small">Skill Tags (comma-separated)</label>
        <input type="text" id="tags_input" name="tags_input" value="{{ old('tags_input', implode(', ', $expertise->tags ?? [])) }}" class="form-control" placeholder="Laravel 11, PHP 8.3, MySQL">
    </div>
    <div class="col-md-2">
        <label for="sort_order" class="form-label small">Order</label>
        <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $expertise->sort_order) }}" class="form-control" min="0">
    </div>
    <div class="col-md-2 d-flex align-items-end">
        <div class="form-check mb-2">
            <input type="checkbox" id="is_active" name="is_active" value="1" class="form-check-input" {{ old('is_active', $expertise->is_active) ? 'checked' : '' }}>
            <label for="is_active" class="form-check-label small">Visible</label>
        </div>
    </div>
</div>
