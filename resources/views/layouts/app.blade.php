<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Library System') | {{ config('app.name', 'Library System') }}</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="app-body @guest auth-body @endguest">
@auth
    <div class="app-shell">
        <aside class="sidebar" data-sidebar>
            <div class="brand-lockup">
                <a class="brand-mark" href="{{ route('dashboard') }}" aria-label="Library System dashboard">
                    <span class="brand-icon" aria-hidden="true"><svg viewBox="0 0 32 32" fill="none"><path d="M5 8.5 15.5 5v21L5 22.5v-14ZM27 8.5 16.5 5v21L27 22.5v-14Z" fill="currentColor"/><path d="M16 7v18" stroke="#101112" stroke-width="1.5"/></svg></span>
                    <span><strong>LIBRARY</strong><small>MANAGEMENT SYSTEM</small></span>
                </a>
            </div>
            <nav class="sidebar-nav" aria-label="Main navigation">
                <span class="nav-label">Workspace</span>
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}" href="{{ route('dashboard') }}"><span class="nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 13h6V4H4v9Zm0 7h6v-4H4v4Zm10 0h6v-9h-6v9Zm0-16v4h6V4h-6Z"/></svg></span><span>Dashboard</span></a>
                <a class="nav-link {{ request()->routeIs('books.*') ? 'is-active' : '' }}" href="{{ route('books.index') }}"><span class="nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5 4h12a2 2 0 0 1 2 2v14H7a2 2 0 0 1-2-2V4Zm0 0v14a2 2 0 0 0 2 2h12M8 8h7M8 12h7"/></svg></span><span>Books</span></a>
                <a class="nav-link {{ request()->routeIs('members.*') ? 'is-active' : '' }}" href="{{ route('members.index') }}"><span class="nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><circle cx="17" cy="9" r="2.5"/><path d="M3.5 20a5.5 5.5 0 0 1 11 0M14 19a4 4 0 0 1 7 0"/></svg></span><span>Members</span></a>
                <a class="nav-link {{ request()->routeIs('borrowings.*') ? 'is-active' : '' }}" href="{{ route('borrowings.index') }}"><span class="nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M7 7h11l-3-3M17 17H6l3 3M18 7a6 6 0 0 1 1 7M6 17a6 6 0 0 1-1-7"/></svg></span><span>Transactions</span></a>
            </nav>
            <div class="sidebar-bottom">
                <div class="sidebar-rule"></div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="nav-link nav-button" type="submit"><span class="nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M10 5H5v14h5M14 8l4 4-4 4M9 12h9"/></svg></span><span>Logout</span></button>
                </form>
            </div>
        </aside>
        <div class="sidebar-scrim" data-sidebar-scrim></div>
        <div class="app-main">
            <header class="topbar">
                <button class="sidebar-toggle" type="button" data-sidebar-toggle aria-label="Toggle navigation"><span></span><span></span><span></span></button>
                <div class="topbar-context"><span class="eyebrow">Library workspace</span><strong>@yield('page_heading', 'Dashboard')</strong></div>
                <div class="topbar-date"><span class="topbar-date-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 3v4M17 3v4M3 10h18"/></svg></span><span>{{ now()->format('M d, Y') }}<small>{{ now()->format('h:i A') }}</small></span></div>
                <div class="profile-chip"><span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span><span><strong>{{ auth()->user()->name }}</strong><small>{{ ucfirst(auth()->user()->role) }}</small></span></div>
            </header>
            <main class="page-content">
                @if (session('success'))<div class="flash flash-success" role="alert"><span aria-hidden="true">&#10003;</span>{{ session('success') }}</div>@endif
                @if ($errors->any())<div class="flash flash-error" role="alert"><span aria-hidden="true">!</span>{{ $errors->first() }}</div>@endif
                @yield('content')
            </main>
        </div>
    </div>
@else
    <main class="auth-page @yield('auth_page_class')" @if (trim($__env->yieldContent('auth_background'))) style="--auth-background-image: url('{{ asset(trim($__env->yieldContent('auth_background'))) }}')" @endif>
        <div class="auth-backdrop" aria-hidden="true"></div>
        <div class="auth-brand"><span class="brand-icon" aria-hidden="true"><svg viewBox="0 0 32 32" fill="none"><path d="M5 8.5 15.5 5v21L5 22.5v-14ZM27 8.5 16.5 5v21L27 22.5v-14Z" fill="currentColor"/><path d="M16 7v18" stroke="#101112" stroke-width="1.5"/></svg></span><span><strong>LIBRARY</strong><small>MANAGEMENT SYSTEM</small></span></div>
        <section class="auth-panel">@yield('content')</section>
        <p class="auth-motto">Read · Learn · Grow</p>
    </main>
@endauth
</body>
</html>
