<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') | {{ config('app.name', 'Portfolio') }}</title>
    <link rel="shortcut icon" href="{{ asset('image/logo.png') }}" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <style>
        body {
            background-color: #0b0b0b;
            color: #f2f2f2;
            min-height: 100vh;
        }
        .admin-shell {
            display: flex;
            min-height: 100vh;
        }
        .admin-sidebar {
            width: 250px;
            flex-shrink: 0;
            background-color: #111111;
            border-right: 1px solid #222222;
            display: flex;
            flex-direction: column;
        }
        .admin-nav-link {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.6rem 0.9rem;
            border-radius: 8px;
            color: #bdbdbd;
            text-decoration: none;
            font-size: 0.92rem;
            transition: background-color 0.15s, color 0.15s;
        }
        .admin-nav-link:hover,
        .admin-nav-link.active {
            background-color: rgba(200, 241, 53, 0.12);
            color: #c8f135;
        }
        .admin-nav-link.disabled {
            opacity: 0.45;
            pointer-events: none;
        }
        .admin-main {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }
        .admin-topbar {
            background-color: #111111;
            border-bottom: 1px solid #222222;
        }
        .accent-text {
            color: #c8f135;
        }
        .btn-accent {
            background-color: #c8f135;
            color: #0b0b0b;
            font-weight: 600;
            border: none;
        }
        .btn-accent:hover {
            background-color: #d9f550;
            color: #0b0b0b;
        }
        .nav-tabs .nav-link {
            color: #bdbdbd;
        }
        .nav-tabs .nav-link.active {
            color: #c8f135;
            background-color: #161616;
            border-color: #2f2f2f #2f2f2f #161616;
        }
        @media (max-width: 767.98px) {
            .admin-shell {
                flex-direction: column;
            }
            .admin-sidebar {
                width: 100%;
                border-right: 0;
                border-bottom: 1px solid #222222;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="admin-shell">
        <aside class="admin-sidebar p-3">
            <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none text-white mb-4 px-2">
                <img src="{{ asset('image/logo.png') }}" alt="" width="30" height="30" class="rounded">
                <span class="fw-semibold">Portfolio Admin</span>
            </a>

            <nav class="d-flex flex-column gap-1 flex-grow-1" aria-label="Admin navigation">
                <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>

                <span class="small text-uppercase text-secondary px-2 mt-3 mb-1" style="font-size: 0.7rem; letter-spacing: 0.08em;">Portfolio Content</span>
                <a href="{{ route('admin.settings.edit') }}" class="admin-nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                    <i class="bi bi-sliders"></i> Site Settings
                </a>
                <a href="{{ route('admin.projects.index') }}" class="admin-nav-link {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}">
                    <i class="bi bi-kanban"></i> Projects
                </a>
                <a href="{{ route('admin.expertises.index') }}" class="admin-nav-link {{ request()->routeIs('admin.expertises.*') ? 'active' : '' }}">
                    <i class="bi bi-layers"></i> Expertise
                </a>
                <a href="{{ route('admin.skills.index') }}" class="admin-nav-link {{ request()->routeIs('admin.skills.*') ? 'active' : '' }}">
                    <i class="bi bi-lightning-charge"></i> Skills Ticker
                </a>
                <a href="{{ route('admin.testimonials.index') }}" class="admin-nav-link {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">
                    <i class="bi bi-chat-quote"></i> Testimonials
                </a>
                <a href="{{ route('admin.social-links.index') }}" class="admin-nav-link {{ request()->routeIs('admin.social-links.*') ? 'active' : '' }}">
                    <i class="bi bi-share"></i> Social Links
                </a>

                <span class="small text-uppercase text-secondary px-2 mt-3 mb-1" style="font-size: 0.7rem; letter-spacing: 0.08em;">Inbox</span>
                <a href="{{ route('admin.messages.index') }}" class="admin-nav-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
                    <i class="bi bi-envelope"></i>
                    <span>Messages</span>
                    @if (($unreadMessagesCount ?? 0) > 0)
                        <span class="badge rounded-pill text-bg-warning ms-auto">{{ $unreadMessagesCount }}</span>
                    @endif
                </a>
            </nav>

            <div class="pt-3 mt-3 border-top border-secondary-subtle d-flex flex-column gap-2">
                <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="admin-nav-link">
                    <i class="bi bi-box-arrow-up-right"></i> View Public Site
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                        <i class="bi bi-box-arrow-right me-1"></i> Logout
                    </button>
                </form>
            </div>
        </aside>

        <div class="admin-main">
            <header class="admin-topbar px-4 py-3 d-flex justify-content-between align-items-center">
                <h1 class="h5 mb-0 fw-semibold">@yield('heading', 'Dashboard')</h1>
                <div class="small text-secondary">
                    Signed in as <span class="text-white">{{ auth()->user()?->name }}</span>
                </div>
            </header>

            <main class="p-4 flex-grow-1">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show py-2 small" role="status">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show py-2 small" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger py-2 small" role="alert">
                        <strong>Please fix the following errors:</strong>
                        <ul class="mb-0 mt-1 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    @stack('scripts')
</body>
</html>
