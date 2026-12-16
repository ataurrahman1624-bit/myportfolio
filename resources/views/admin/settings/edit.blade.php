@extends('admin.layout')

@section('title', 'Site Settings')
@section('heading', 'Site Settings')

@section('content')
    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <ul class="nav nav-tabs mb-4" id="settingsTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="tab-seo-btn" data-bs-toggle="tab" data-bs-target="#tab-seo" type="button" role="tab">SEO &amp; Brand</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-hero-btn" data-bs-toggle="tab" data-bs-target="#tab-hero" type="button" role="tab">Hero</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-headings-btn" data-bs-toggle="tab" data-bs-target="#tab-headings" type="button" role="tab">Section Headings</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-about-btn" data-bs-toggle="tab" data-bs-target="#tab-about" type="button" role="tab">About</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-contact-btn" data-bs-toggle="tab" data-bs-target="#tab-contact" type="button" role="tab">Contact &amp; Footer</button>
            </li>
        </ul>

        <div class="tab-content card bg-dark border-secondary-subtle p-4">
            {{-- SEO & Brand --}}
            <div class="tab-pane fade show active" id="tab-seo" role="tabpanel">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="site_title" class="form-label small">Site Title</label>
                        <input type="text" id="site_title" name="site_title" value="{{ old('site_title', $setting->site_title) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="brand_name" class="form-label small">Brand Name</label>
                        <input type="text" id="brand_name" name="brand_name" value="{{ old('brand_name', $setting->brand_name) }}" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label for="meta_description" class="form-label small">Meta Description</label>
                        <textarea id="meta_description" name="meta_description" rows="2" class="form-control" required>{{ old('meta_description', $setting->meta_description) }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label for="logo_image" class="form-label small">Logo Image (JPG/PNG/WEBP, max 2 MB)</label>
                        <input type="file" id="logo_image" name="logo_image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                        <div class="mt-2 d-flex align-items-center gap-2">
                            <img src="{{ $setting->logoUrl() }}" alt="Current logo" width="40" height="40" class="rounded border border-secondary">
                            <span class="small text-secondary">{{ $setting->logo_path }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Hero --}}
            <div class="tab-pane fade" id="tab-hero" role="tabpanel">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="hero_eyebrow" class="form-label small">Availability Eyebrow</label>
                        <input type="text" id="hero_eyebrow" name="hero_eyebrow" value="{{ old('hero_eyebrow', $setting->hero_eyebrow) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="hero_greeting" class="form-label small">Greeting</label>
                        <input type="text" id="hero_greeting" name="hero_greeting" value="{{ old('hero_greeting', $setting->hero_greeting) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label for="hero_first_name" class="form-label small">First Name (Gradient)</label>
                        <input type="text" id="hero_first_name" name="hero_first_name" value="{{ old('hero_first_name', $setting->hero_first_name) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label for="hero_last_name" class="form-label small">Last Name (Outline)</label>
                        <input type="text" id="hero_last_name" name="hero_last_name" value="{{ old('hero_last_name', $setting->hero_last_name) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label for="hero_cta_text" class="form-label small">CTA Button Text</label>
                        <input type="text" id="hero_cta_text" name="hero_cta_text" value="{{ old('hero_cta_text', $setting->hero_cta_text) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label for="hero_rotator_prefix" class="form-label small">Typewriter Prefix</label>
                        <input type="text" id="hero_rotator_prefix" name="hero_rotator_prefix" value="{{ old('hero_rotator_prefix', $setting->hero_rotator_prefix) }}" class="form-control" required>
                    </div>
                    <div class="col-md-8">
                        <label for="hero_rotator_words_input" class="form-label small">Rotating Phrases (separate with `|` or new lines)</label>
                        <input type="text" id="hero_rotator_words_input" name="hero_rotator_words_input" value="{{ old('hero_rotator_words_input', $setting->rotatorWordsPipe()) }}" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label for="hero_description" class="form-label small">Hero Description</label>
                        <textarea id="hero_description" name="hero_description" rows="3" class="form-control" required>{{ old('hero_description', $setting->hero_description) }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label for="hero_image" class="form-label small">Hero Portrait Image (JPG/PNG/WEBP, max 2 MB)</label>
                        <input type="file" id="hero_image" name="hero_image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                        <div class="mt-2 d-flex align-items-center gap-2">
                            <img src="{{ $setting->heroImageUrl() }}" alt="Current hero portrait" width="48" height="48" class="rounded object-fit-cover border border-secondary">
                            <span class="small text-secondary">{{ $setting->hero_image_path }}</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small">Floating Chips (Bootstrap Icon + Label)</label>
                        @php($chips = old('hero_chip_labels') ? collect(old('hero_chip_labels'))->map(fn($lbl, $i) => ['icon' => old("hero_chip_icons.$i"), 'label' => $lbl])->all() : ($setting->hero_chips ?? []))
                        @for ($i = 0; $i < 3; $i++)
                            <div class="input-group input-group-sm mb-2">
                                <input type="text" name="hero_chip_icons[]" value="{{ $chips[$i]['icon'] ?? '' }}" class="form-control" placeholder="bi-braces">
                                <input type="text" name="hero_chip_labels[]" value="{{ $chips[$i]['label'] ?? '' }}" class="form-control" placeholder="Chip label">
                            </div>
                        @endfor
                    </div>
                </div>
            </div>

            {{-- Section Headings --}}
            <div class="tab-pane fade" id="tab-headings" role="tabpanel">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="projects_eyebrow" class="form-label small">Projects Eyebrow</label>
                        <input type="text" id="projects_eyebrow" name="projects_eyebrow" value="{{ old('projects_eyebrow', $setting->projects_eyebrow) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="projects_title" class="form-label small">Projects Title</label>
                        <input type="text" id="projects_title" name="projects_title" value="{{ old('projects_title', $setting->projects_title) }}" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label for="projects_description" class="form-label small">Projects Intro Description</label>
                        <textarea id="projects_description" name="projects_description" rows="2" class="form-control" required>{{ old('projects_description', $setting->projects_description) }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label for="expertise_eyebrow" class="form-label small">Expertise Eyebrow</label>
                        <input type="text" id="expertise_eyebrow" name="expertise_eyebrow" value="{{ old('expertise_eyebrow', $setting->expertise_eyebrow) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="expertise_title" class="form-label small">Expertise Title</label>
                        <input type="text" id="expertise_title" name="expertise_title" value="{{ old('expertise_title', $setting->expertise_title) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="testimonials_eyebrow" class="form-label small">Testimonials Eyebrow</label>
                        <input type="text" id="testimonials_eyebrow" name="testimonials_eyebrow" value="{{ old('testimonials_eyebrow', $setting->testimonials_eyebrow) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="testimonials_title" class="form-label small">Testimonials Title</label>
                        <input type="text" id="testimonials_title" name="testimonials_title" value="{{ old('testimonials_title', $setting->testimonials_title) }}" class="form-control" required>
                    </div>
                </div>
            </div>

            {{-- About --}}
            <div class="tab-pane fade" id="tab-about" role="tabpanel">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="about_eyebrow" class="form-label small">About Eyebrow</label>
                        <input type="text" id="about_eyebrow" name="about_eyebrow" value="{{ old('about_eyebrow', $setting->about_eyebrow) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label for="about_heading_first" class="form-label small">Heading Primary</label>
                        <input type="text" id="about_heading_first" name="about_heading_first" value="{{ old('about_heading_first', $setting->about_heading_first) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label for="about_heading_accent" class="form-label small">Heading Accent</label>
                        <input type="text" id="about_heading_accent" name="about_heading_accent" value="{{ old('about_heading_accent', $setting->about_heading_accent) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="about_headline_primary" class="form-label small">Headline Primary (line breaks allowed)</label>
                        <textarea id="about_headline_primary" name="about_headline_primary" rows="2" class="form-control" required>{{ old('about_headline_primary', $setting->about_headline_primary) }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label for="about_headline_muted" class="form-label small">Headline Muted (line breaks allowed)</label>
                        <textarea id="about_headline_muted" name="about_headline_muted" rows="2" class="form-control" required>{{ old('about_headline_muted', $setting->about_headline_muted) }}</textarea>
                    </div>
                    <div class="col-md-8">
                        <label for="about_chips_input" class="form-label small">Stat Chips (comma-separated)</label>
                        <input type="text" id="about_chips_input" name="about_chips_input" value="{{ old('about_chips_input', implode(', ', $setting->about_chips ?? [])) }}" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label for="about_cta_text" class="form-label small">CTA Link Text</label>
                        <input type="text" id="about_cta_text" name="about_cta_text" value="{{ old('about_cta_text', $setting->about_cta_text) }}" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label for="about_bio" class="form-label small">Bio</label>
                        <textarea id="about_bio" name="about_bio" rows="4" class="form-control" required>{{ old('about_bio', $setting->about_bio) }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label for="about_image" class="form-label small">About Photo (JPG/PNG/WEBP, max 2 MB)</label>
                        <input type="file" id="about_image" name="about_image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                        <div class="mt-2 d-flex align-items-center gap-2">
                            <img src="{{ $setting->aboutImageUrl() }}" alt="Current about photo" width="48" height="48" class="rounded object-fit-cover border border-secondary">
                            <span class="small text-secondary">{{ $setting->about_image_path }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Contact & Footer --}}
            <div class="tab-pane fade" id="tab-contact" role="tabpanel">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="contact_eyebrow" class="form-label small">Contact Eyebrow</label>
                        <input type="text" id="contact_eyebrow" name="contact_eyebrow" value="{{ old('contact_eyebrow', $setting->contact_eyebrow) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label for="contact_heading_first" class="form-label small">Contact Heading Line 1</label>
                        <input type="text" id="contact_heading_first" name="contact_heading_first" value="{{ old('contact_heading_first', $setting->contact_heading_first) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label for="contact_heading_accent" class="form-label small">Contact Heading Line 2</label>
                        <input type="text" id="contact_heading_accent" name="contact_heading_accent" value="{{ old('contact_heading_accent', $setting->contact_heading_accent) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="contact_email" class="form-label small">Public Contact Email</label>
                        <input type="email" id="contact_email" name="contact_email" value="{{ old('contact_email', $setting->contact_email) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="resume_file" class="form-label small">Resume File (PDF only, max 5 MB)</label>
                        <input type="file" id="resume_file" name="resume_file" class="form-control" accept=".pdf,application/pdf">
                        @if ($setting->hasResume())
                            <div class="mt-2 d-flex flex-wrap align-items-center gap-3 small">
                                <a href="{{ route('resume.download') }}" class="accent-text text-decoration-none">
                                    <i class="bi bi-file-earmark-pdf me-1"></i> Download current resume
                                </a>
                                <div class="form-check mb-0">
                                    <input class="form-check-input" type="checkbox" id="remove_resume" name="remove_resume" value="1">
                                    <label class="form-check-label text-danger" for="remove_resume">Remove resume</label>
                                </div>
                            </div>
                        @else
                            <div class="form-text text-secondary">No PDF resume uploaded yet.</div>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <label for="footer_copyright_name" class="form-label small">Footer Copyright Name</label>
                        <input type="text" id="footer_copyright_name" name="footer_copyright_name" value="{{ old('footer_copyright_name', $setting->footer_copyright_name) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="footer_note" class="form-label small">Footer Note</label>
                        <input type="text" id="footer_note" name="footer_note" value="{{ old('footer_note', $setting->footer_note) }}" class="form-control" required>
                    </div>
                </div>
            </div>

            <div class="mt-4 pt-3 border-top border-secondary-subtle d-flex justify-content-end">
                <button type="submit" class="btn btn-accent px-4">
                    <i class="bi bi-check2-circle me-1"></i> Save Settings
                </button>
            </div>
        </div>
    </form>
@endsection
