        <!-- ═════════ CONTACT ═════════ -->
        <section class="contact-section" id="contact" aria-labelledby="contact-heading">
            <div class="container">
                <div class="contact-inner">
                    <div class="contact-left">
                        <p class="section-eyebrow" data-aos="fade-up">{{ $setting->contact_eyebrow }}</p>
                        <h2 class="contact-heading" id="contact-heading" data-aos="fade-right">{{ $setting->contact_heading_first }}<br><span class="gradient-text">{{ $setting->contact_heading_accent }}</span></h2>
                        <div class="contact-info" data-aos="fade-up" data-aos-delay="100">
                            <p>Say hello at <a href="mailto:{{ $setting->contact_email }}">{{ $setting->contact_email }}</a></p>
                            @if ($setting->hasResume())
                                <p>For more info, here's my <a href="{{ route('resume.download') }}">resume</a></p>
                            @endif
                        </div>
                        <div class="social-icons" data-aos="fade-up" data-aos-delay="150">
                            @foreach ($contactSocials as $social)
                                <a href="{{ $social->url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $social->platform }}"><i class="bi {{ $social->icon_class }}"></i></a>
                            @endforeach
                        </div>
                    </div>
                    <div class="contact-right" data-aos="fade-left" data-aos-delay="100">
                        <form action="{{ route('contact.store') }}" method="POST" data-endpoint="{{ route('contact.store') }}" class="contact-form" aria-label="Contact me">
                            @csrf
                            <div style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden;" aria-hidden="true">
                                <label for="cf-website">Website</label>
                                <input type="text" id="cf-website" name="website" value="" tabindex="-1" autocomplete="off">
                            </div>

                            <div>
                                <label class="form-label-custom" for="cf-name">Name</label>
                                <input type="text" id="cf-name" name="name" value="{{ old('name') }}" class="form-control-custom" placeholder="Your name" autocomplete="name" required>
                            </div>
                            <div>
                                <label class="form-label-custom" for="cf-email">Email</label>
                                <input type="email" id="cf-email" name="email" value="{{ old('email') }}" class="form-control-custom" placeholder="you@example.com" autocomplete="email" required>
                            </div>
                            <div>
                                <label class="form-label-custom" for="cf-subject">Subject</label>
                                <input type="text" id="cf-subject" name="subject" value="{{ old('subject') }}" class="form-control-custom" placeholder="What's it about?" required>
                            </div>
                            <div>
                                <label class="form-label-custom" for="cf-message">Message</label>
                                <textarea id="cf-message" name="message" class="form-control-custom" placeholder="Tell me about your project..." rows="5" required>{{ old('message') }}</textarea>
                            </div>

                            <button class="submit-btn" type="submit">
                                <span>Send message</span> <i class="bi bi-send-fill"></i>
                            </button>

                            <p id="formStatus"
                               class="form-status {{ session('contact_success') ? 'is-success' : ($errors->any() ? 'is-error' : '') }}"
                               role="status"
                               aria-live="polite">{{ session('contact_success') ?? ($errors->any() ? $errors->first() : '') }}</p>
                        </form>
                    </div>
                </div>
            </div>
        </section>
