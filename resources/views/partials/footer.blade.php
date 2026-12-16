    <footer id="site-footer">
        <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
            <p class="mb-0">&copy; <span id="year">{{ date('Y') }}</span> {{ $setting->footer_copyright_name }}. All rights reserved.</p>
            <p class="mb-0 footer-note">{{ $setting->footer_note }} <span aria-hidden="true">✦</span></p>
        </div>
    </footer>
