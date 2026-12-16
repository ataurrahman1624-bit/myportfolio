<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Login | {{ config('app.name', 'Portfolio') }}</title>
    <link rel="shortcut icon" href="{{ asset('image/logo.png') }}" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <style>
        body {
            min-height: 100vh;
            background: radial-gradient(circle at top right, rgba(200, 241, 53, 0.08), transparent 40%), #090909;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            background: #111111;
            border: 1px solid #242424;
            border-radius: 16px;
        }
        .btn-accent {
            background-color: #c8f135;
            color: #090909;
            font-weight: 600;
            border: none;
        }
        .btn-accent:hover {
            background-color: #d9f550;
            color: #090909;
        }
    </style>
</head>
<body>
    <main class="login-card p-4 p-md-5 shadow-lg">
        <div class="d-flex align-items-center gap-2 mb-4">
            <img src="{{ asset('image/logo.png') }}" alt="" width="34" height="34" class="rounded">
            <div>
                <h1 class="h5 mb-0 text-white fw-semibold">Admin Sign In</h1>
                <p class="small text-secondary mb-0">Portfolio Management</p>
            </div>
        </div>

        @if (session('status'))
            <div class="alert alert-success py-2 small" role="status">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger py-2 small" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" novalidate>
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label small text-light">Email address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="form-control bg-dark border-secondary text-white @error('email') is-invalid @enderror"
                    autocomplete="email"
                    autofocus
                    required
                >
            </div>

            <div class="mb-3">
                <label for="password" class="form-label small text-light">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control bg-dark border-secondary text-white @error('password') is-invalid @enderror"
                    autocomplete="current-password"
                    required
                >
            </div>

            <div class="form-check mb-4">
                <input
                    class="form-check-input"
                    type="checkbox"
                    id="remember"
                    name="remember"
                    value="1"
                    {{ old('remember') ? 'checked' : '' }}
                >
                <label class="form-check-label small text-secondary" for="remember">
                    Keep me signed in
                </label>
            </div>

            <button type="submit" class="btn btn-accent w-100 py-2">
                <i class="bi bi-box-arrow-in-right me-1"></i> Sign in
            </button>
        </form>

        <div class="text-center mt-4">
            <a href="{{ route('home') }}" class="small text-secondary text-decoration-none">
                <i class="bi bi-arrow-left me-1"></i> Back to portfolio
            </a>
        </div>
    </main>
</body>
</html>
