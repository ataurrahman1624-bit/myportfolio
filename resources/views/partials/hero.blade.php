        <!-- ═════════ HERO ═════════ -->
        <section id="banner" aria-labelledby="banner-heading">
            <div class="hero-bg" aria-hidden="true"><span class="orb orb-1"></span><span class="orb orb-2"></span></div>
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6 order-lg-1 order-2">
                        <p class="eyebrow" data-aos="fade-down"><span class="pulse-dot" aria-hidden="true"></span> {{ $setting->hero_eyebrow }}</p>
                        <h1 class="bannerTitle" id="banner-heading" data-aos="fade-right">{{ $setting->hero_greeting }} <br><span class="gradient-text">{{ $setting->hero_first_name }}</span> <span class="text-outline">{{ $setting->hero_last_name }}</span></h1>
                        <p class="role-line" data-aos="fade-right" data-aos-delay="100">{{ $setting->hero_rotator_prefix }} <span class="rotator" id="rotator" data-words="{{ $setting->rotatorWordsPipe() }}">{{ $setting->hero_rotator_words[0] ?? '' }}</span></p>
                        <p class="bannerDescription" data-aos="fade-left" data-aos-delay="150">{{ $setting->hero_description }}</p>
                        <ul class="bannerBtn" data-aos="fade-up" data-aos-delay="250">
                            <li><a href="#contact" class="btn-contact">{{ $setting->hero_cta_text }} <i class="bi bi-arrow-right"></i></a></li>
                            @foreach ($heroSocials as $social)
                                <li><a href="{{ $social->url }}" target="_blank" rel="noopener noreferrer" class="social-btn" aria-label="{{ $social->platform }}"><i class="bi {{ $social->icon_class }}"></i></a></li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="col-lg-6 order-lg-2 order-1">
                        <div class="hero-visual" data-aos="zoom-in" data-aos-delay="100">
                            <img src="{{ $setting->heroImageUrl() }}" alt="Portrait of {{ $setting->brand_name }}" class="myImage" fetchpriority="high" decoding="async">
                            @php($chipClasses = ['chip-a', 'chip-b', 'chip-c'])
                            @foreach (($setting->hero_chips ?? []) as $index => $chip)
                                <span class="float-chip {{ $chipClasses[$index] ?? 'chip-a' }}" aria-hidden="true"><i class="bi {{ $chip['icon'] ?? 'bi-code' }}"></i> {{ $chip['label'] ?? '' }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>
