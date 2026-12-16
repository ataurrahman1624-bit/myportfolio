        <!-- ═════════ PROJECTS ═════════ -->
        <section id="featProject" aria-labelledby="feat-heading">
            <div class="container">
                <p class="section-eyebrow" data-aos="fade-up">{{ $setting->projects_eyebrow }}</p>
                <h2 id="feat-heading" class="section-title" data-aos="fade-up">{{ $setting->projects_title }}</h2>
                <p class="desc" data-aos="fade-up" data-aos-delay="100">{{ $setting->projects_description }}</p>

                <div class="projects-list">
                    @forelse ($projects as $project)
                        <!-- AOS lives on the wrapper so it can't fight the card's own hover transform/transition -->
                        <div data-aos="fade-up">
                            <article class="project-card spotlight">
                                <div class="row g-0 align-items-stretch">
                                    <div class="col-12 col-lg-6 mockup-col">
                                        <div class="projectImg">
                                            <a href="{{ $project->primaryUrl() }}" target="_blank" rel="noopener noreferrer" aria-label="View {{ $project->title }}">
                                                <img src="{{ $project->imageUrl() }}" alt="{{ $project->image_alt ?: $project->title }}" loading="lazy" decoding="async">
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-12 col-lg-6 info-col d-flex flex-column justify-content-center">
                                        <span class="project-index" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                        <h3 class="project-title">{{ $project->title }}</h3>
                                        <p class="project-desc">{{ $project->description }}</p>
                                        <div class="project-meta">
                                            <p class="meta-label">Project info</p>
                                            <div class="meta-row"><span class="meta-key"><i class="bi bi-calendar3"></i> Year</span><span class="meta-val">{{ $project->year }}</span></div>
                                            <div class="meta-row"><span class="meta-key"><i class="bi bi-person-badge"></i> Role</span><span class="meta-val">{{ $project->role }}</span></div>
                                        </div>
                                        <div class="project-links d-flex align-items-center gap-4">
                                            @if ($project->live_url)
                                                <a href="{{ $project->live_url }}" target="_blank" rel="noopener noreferrer" class="link-cta">Live demo <i class="bi bi-box-arrow-up-right"></i></a>
                                            @endif
                                            @if ($project->github_url)
                                                <a href="{{ $project->github_url }}" target="_blank" rel="noopener noreferrer" class="link-cta">See on GitHub <i class="bi bi-github"></i></a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @empty
                        <p class="desc">Projects will be published here soon.</p>
                    @endforelse
                </div>
            </div>
        </section>
