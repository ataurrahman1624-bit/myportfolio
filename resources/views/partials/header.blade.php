    <header id="site-header">
        <!-- Desktop nav (no collapse/toggler: it is only shown from lg up, where Bootstrap never collapses it) -->
        <nav class="navbar navbar-expand-lg d-none d-lg-flex container" aria-label="Primary">
            <a class="navbar-brand d-flex align-items-center gap-2" href="#banner" aria-label="{{ $setting->brand_name }}, back to top">
                <img src="{{ $setting->logoUrl() }}" width="35" height="35" alt="" class="logo img-fluid">
                <span class="logoName">{{ $setting->brand_name }}</span>
            </a>
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link" href="#featProject">Work</a></li>
                <li class="nav-item"><a class="nav-link" href="#expertise">Expertise</a></li>
                <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="#testimonials">Testimonials</a></li>
                <li class="nav-item"><a class="nav-link nav-cta" href="#contact">Let's talk <i class="bi bi-arrow-up-right"></i></a></li>
            </ul>
        </nav>

        <!-- Mobile bar -->
        <div class="rg-nav d-lg-none d-flex align-items-center justify-content-between">
            <a href="#banner" class="rg-brand d-flex align-items-center gap-2" aria-label="{{ $setting->brand_name }}, back to top">
                <img src="{{ $setting->logoUrl() }}" width="32" height="32" alt="" class="logo img-fluid">
                <span>{{ $setting->brand_name }}</span>
            </a>
            <button class="rg-toggle" id="menuBtn" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="drawer">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>

        <!-- Mobile drawer -->
        <div class="rg-drawer d-lg-none" id="drawer" aria-hidden="true" inert>
            <div class="rg-drawer-header">
                <a href="#banner" class="rg-brand">{{ $setting->brand_name }}</a>
                <button class="rg-close" id="closeBtn" type="button" aria-label="Close menu">
                    <span></span>
                    <span></span>
                </button>
            </div>
            <nav aria-label="Mobile">
                <a href="#featProject">Work</a>
                <a href="#expertise">Expertise</a>
                <a href="#about">About</a>
                <a href="#testimonials">Testimonials</a>
                <a href="#contact">Contact</a>
            </nav>
            <div class="rg-drawer-footer">
                <div class="rg-socials">
                    @foreach ($drawerSocials as $social)
                        <a href="{{ $social->url }}" target="_blank" rel="noopener noreferrer">{{ $social->platform }}</a>
                    @endforeach
                </div>
            </div>
        </div>
    </header>
