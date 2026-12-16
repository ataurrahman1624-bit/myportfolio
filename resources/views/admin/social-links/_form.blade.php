<div class="row g-3">
    <div class="col-md-4">
        <label for="platform" class="form-label small">Platform Name</label>
        <input type="text" id="platform" name="platform" value="{{ old('platform', $socialLink->platform) }}" class="form-control" placeholder="GitHub" required>
    </div>
    <div class="col-md-4">
        <label for="icon_class" class="form-label small">Bootstrap Icon Class</label>
        <input type="text" id="icon_class" name="icon_class" value="{{ old('icon_class', $socialLink->icon_class) }}" class="form-control" placeholder="bi-github" required>
    </div>
    <div class="col-md-4">
        <label for="sort_order" class="form-label small">Order</label>
        <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $socialLink->sort_order) }}" class="form-control" min="0">
    </div>
    <div class="col-12">
        <label for="url" class="form-label small">Profile URL</label>
        <input type="url" id="url" name="url" value="{{ old('url', $socialLink->url) }}" class="form-control" placeholder="https://..." required>
    </div>
    <div class="col-12 d-flex flex-wrap gap-4 pt-2">
        <div class="form-check">
            <input type="checkbox" id="show_in_hero" name="show_in_hero" value="1" class="form-check-input" {{ old('show_in_hero', $socialLink->show_in_hero) ? 'checked' : '' }}>
            <label for="show_in_hero" class="form-check-label small">Show in Hero</label>
        </div>
        <div class="form-check">
            <input type="checkbox" id="show_in_contact" name="show_in_contact" value="1" class="form-check-input" {{ old('show_in_contact', $socialLink->show_in_contact) ? 'checked' : '' }}>
            <label for="show_in_contact" class="form-check-label small">Show in Contact</label>
        </div>
        <div class="form-check">
            <input type="checkbox" id="show_in_drawer" name="show_in_drawer" value="1" class="form-check-input" {{ old('show_in_drawer', $socialLink->show_in_drawer) ? 'checked' : '' }}>
            <label for="show_in_drawer" class="form-check-label small">Show in Mobile Drawer</label>
        </div>
        <div class="form-check">
            <input type="checkbox" id="is_active" name="is_active" value="1" class="form-check-input" {{ old('is_active', $socialLink->is_active) ? 'checked' : '' }}>
            <label for="is_active" class="form-check-label small">Visible on public site</label>
        </div>
    </div>
</div>
