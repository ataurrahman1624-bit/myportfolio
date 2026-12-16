<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#090909">
    <title>@yield('title', $setting->site_title)</title>
    <meta name="description" content="@yield('meta_description', $setting->meta_description)">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="shortcut icon" href="{{ $setting->logoUrl() }}" type="image/png">
    <link rel="apple-touch-icon" href="{{ $setting->logoUrl() }}">

    <!-- Open Graph / Twitter: image URLs MUST be absolute or social previews will not show -->
    <meta property="og:title" content="@yield('og_title', $setting->site_title)">
    <meta property="og:description" content="@yield('og_description', $setting->meta_description)">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $setting->logoUrl() }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('twitter_title', $setting->site_title)">
    <meta name="twitter:description" content="@yield('twitter_description', $setting->meta_description)">
    <meta name="twitter:image" content="{{ $setting->logoUrl() }}">

    <!-- Fonts: loaded here (not via CSS @import) so they don't block rendering. -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Mono:wght@400;500&family=Inter:wght@400;500;600;700&family=Manrope:wght@300..800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">

    <noscript>
        <style>
            #loader { display: none !important; }
            body.is-loading { overflow: auto !important; }
            [data-aos] { opacity: 1 !important; transform: none !important; }
        </style>
    </noscript>
    @stack('styles')
</head>
<body class="is-loading">
    <a href="#main-content" class="skip-link">Skip to main content</a>
    <div id="scroll-progress" aria-hidden="true"></div>

    @include('partials.loader')

    @include('partials.header')

    <main id="main-content" tabindex="-1">
        @yield('content')
    </main>

    @include('partials.footer')

    <a href="#banner" class="to-top" id="toTop" aria-label="Back to top"><i class="bi bi-arrow-up"></i></a>

    <!-- jQuery and Bootstrap's JS bundle are no longer needed (the nav toggler is gone, and app.js is plain JS) -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
