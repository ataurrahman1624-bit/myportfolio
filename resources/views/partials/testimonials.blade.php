        <!-- ═════════ TESTIMONIALS ═════════ -->
        <section id="testimonials" class="testimonial-section" aria-labelledby="testimonial-heading">
            <div class="container">
                <p class="section-eyebrow" data-aos="fade-up">{{ $setting->testimonials_eyebrow }}</p>
                <h2 id="testimonial-heading" class="section-title" data-aos="fade-up">{{ $setting->testimonials_title }}</h2>
                <div class="row justify-content-center g-4">
                    @forelse ($testimonials as $testimonial)
                        <div class="col-lg-8" data-aos="fade-up" data-aos-delay="100">
                            <figure class="testimonial-card spotlight">
                                <div class="quote-icon" aria-hidden="true"><i class="bi bi-quote"></i></div>
                                <blockquote class="testimonial-text">"{{ $testimonial->quote }}"</blockquote>
                                <figcaption class="testimonial-author">
                                    <img src="{{ $testimonial->avatarUrl() }}" alt="" class="author-avatar" loading="lazy" decoding="async">
                                    <div class="author-info">
                                        <h3>{{ $testimonial->author_name }}</h3>
                                        <p>{{ $testimonial->author_role }}</p>
                                    </div>
                                </figcaption>
                                <div class="testimonial-rating" role="img" aria-label="{{ $testimonial->clampedRating() }} out of 5 stars">
                                    @for ($star = 0; $star < $testimonial->clampedRating(); $star++)
                                        <i class="bi bi-star-fill"></i>
                                    @endfor
                                </div>
                            </figure>
                        </div>
                    @empty
                        <div class="col-lg-8">
                            <p class="desc text-center">Client testimonials will be published here soon.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>
