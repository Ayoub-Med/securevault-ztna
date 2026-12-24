<!DOCTYPE html>
<html lang="fr">
<head>
    <title>@yield('title', 'SecureVault')</title>
    @include('partials.head')
</head>
<body>
@php
    $me = auth()->user();
    $mail = $me->email ?? 'sv';
    $initials = strtoupper(substr($mail, 0, 2));
    $canSecurity = \App\Support\Permissions::has($me, 'security.view');
    $canAudit = \App\Support\Permissions::has($me, 'audit.view');
    $isAdmin = $me && $me->role === 'admin';
    $pendingCount = $isAdmin ? \App\Models\User::where('status', 'pending')->count() : 0;
@endphp

<aside class="rail">
    <a class="brand" href="{{ route('dashboard') }}">
        <span class="brand-mark">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l7 3v5c0 4.6-3 8.3-7 10-4-1.7-7-5.4-7-10V6l7-3z"/><path d="M9 12l2 2 4-4"/></svg>
        </span>
        <span class="brand-name">SecureVault</span>
    </a>

    <nav aria-label="Navigation principale">
        <a class="rail-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}" href="{{ route('dashboard') }}">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 11l9-8 9 8"/><path d="M5 10v10h14V10"/></svg>
            Accueil
        </a>
        <a class="rail-link {{ request()->routeIs('documents.*') ? 'is-active' : '' }}" href="{{ route('documents.index') }}">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5"/></svg>
            Documents
        </a>
        @if ($canSecurity)
        <a class="rail-link {{ request()->routeIs('security.dashboard') ? 'is-active' : '' }}" href="{{ route('security.dashboard') }}">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l7 3v5c0 4.6-3 8.3-7 10-4-1.7-7-5.4-7-10V6l7-3z"/></svg>
            Sécurité
        </a>
        @endif
        @if ($canAudit)
        <a class="rail-link {{ request()->routeIs('security.audit') ? 'is-active' : '' }}" href="{{ route('security.audit') }}">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
            Journal d'audit
        </a>
        @endif
        @if ($isAdmin)
        <a class="rail-link {{ request()->routeIs('users.*') ? 'is-active' : '' }}" href="{{ route('users.index') }}">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.6-3.4 3.2-5.5 6.5-5.5s5.9 2.1 6.5 5.5"/><path d="M17 5.5a3.2 3.2 0 0 1 0 6M21.5 20c-.3-2.2-1.4-3.8-3-4.7"/></svg>
            Utilisateurs
            @if ($pendingCount > 0)<span class="count-pill">{{ $pendingCount }}</span>@endif
        </a>
        @endif
    </nav>

    @include('partials.appearance')

    @if ($me)
    <a class="me" href="{{ route('profile') }}" title="Mon profil">
        <span class="avatar">{{ $initials }}</span>
        <span class="me-info">
            <span class="me-mail" title="{{ $me->email }}">{{ $me->email }}</span>
            <span class="role-tag">{{ \App\Support\Confidentiality::roleLabel($me->role) }}</span>
        </span>
    </a>
    @endif
</aside>

<main class="sheet">
    @if (session('status'))
        <div class="toast" role="status">
            <span class="dot"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0b3d31" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5 9-10"/></svg></span>
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <ul class="alert" role="alert">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    @yield('content')
</main>

<script src="/js/vault.js" defer></script>
</body>
</html>
