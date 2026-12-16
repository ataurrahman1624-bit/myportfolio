        <!-- ═════════ EXPERTISE ═════════ -->
        <section id="expertise" aria-labelledby="expertise-heading">
            <div class="container">
                <p class="section-eyebrow" data-aos="fade-up">{{ $setting->expertise_eyebrow }}</p>
                <h2 id="expertise-heading" class="section-title" data-aos="fade-up">{{ $setting->expertise_title }}</h2>
                <div class="row g-4">
                    @forelse ($expertises as $expertise)
                        <div class="col-12 col-sm-6" data-aos="fade-up" data-aos-delay="{{ $loop->odd ? 100 : 200 }}">
                            <div class="exp-card spotlight">
                                <div class="glow-dot {{ $expertise->glowClass() }}"></div>
                                <div class="icon-box {{ $expertise->iconBoxClass() }}"><i class="bi {{ $expertise->icon_class }}"></i></div>
                                <h3 class="card-heading">{{ $expertise->title }}</h3>
                                <p class="card-desc">{{ $expertise->description }}</p>
                                <div class="tags-wrap">
                                    @foreach (($expertise->tags ?? []) as $tag)
                                        <span class="tag">{{ $tag }}</span>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <p class="desc">Areas of expertise will be added soon.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>
