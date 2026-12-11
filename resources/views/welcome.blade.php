<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Library System') }}</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="app-body">
    <main class="auth-page">
        <div class="auth-backdrop" aria-hidden="true"></div>
        <div class="auth-brand"><span class="brand-icon">▥</span><span><strong>LIBRARY</strong><small>MANAGEMENT SYSTEM</small></span></div>
        <section class="auth-panel">
            <span class="eyebrow">Knowledge starts here</span>
            <h1>Manage your library with confidence.</h1>
            <p>Keep your book collection organized in one focused workspace.</p>
            <div class="auth-form">
                @auth
                    <a class="button" href="{{ route('books.index') }}">Open library</a>
                @else
                    <a class="button" href="{{ route('login') }}">Sign in</a>
                    <a class="button secondary" href="{{ route('register') }}">Create an account</a>
                @endauth
            </div>
        </section>
        <p class="auth-motto">Read · Learn · Grow</p>
    </main>
</body>
</html>

