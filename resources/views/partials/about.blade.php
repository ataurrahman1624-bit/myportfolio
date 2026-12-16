        <!-- ═════════ ABOUT ═════════ -->
        <section id="about" class="about-section" aria-labelledby="about-heading">
            <div class="container">
                <p class="section-eyebrow" data-aos="fade-up">{{ $setting->about_eyebrow }}</p>
                <div class="about-grid">
                    <div class="about-left">
                        <h2 id="about-heading" class="about-label" data-aos="fade-right">{{ $setting->about_heading_first }} <span>{{ $setting->about_heading_accent }}</span></h2>
                        <div class="photo-wrap d-none d-lg-block" data-aos="zoom-in" data-aos-delay="100">
                            <img src="{{ $setting->aboutImageUrl() }}" alt="{{ $setting->brand_name }}" loading="lazy" decoding="async">
                        </div>
                    </div>
                    <div class="v-rule d-none d-lg-block" aria-hidden="true"></div>
                    <div class="content-col" data-aos="fade-left">
                        <p class="headline">{!! nl2br(e($setting->about_headline_primary)) !!}<br><span>{!! nl2br(e($setting->about_headline_muted)) !!}</span></p>
                        <div class="stat-chips">
                            @foreach (($setting->about_chips ?? []) as $chip)
                                <span class="chip">{{ $chip }}</span>
                            @endforeach
                        </div>
                        <p class="body-text">{{ $setting->about_bio }}</p>
                        <a href="#contact" class="cta-link">{{ $setting->about_cta_text }} <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </section>
