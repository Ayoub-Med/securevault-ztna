<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SecureVault')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/vault.css">
</head>
<body>
@php
    $me = auth()->user();
    $mail = $me->email ?? 'sv';
    $initials = strtoupper(substr($mail, 0, 2));
    $isStaff = $me && in_array($me->role, ['admin', 'manager'], true);
    $isAdmin = $me && $me->role === 'admin';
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
        @if ($isStaff)
        <a class="rail-link {{ request()->routeIs('security.dashboard') ? 'is-active' : '' }}" href="{{ route('security.dashboard') }}">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l7 3v5c0 4.6-3 8.3-7 10-4-1.7-7-5.4-7-10V6l7-3z"/></svg>
            Sécurité
        </a>
        @endif
        @if ($isAdmin)
        <a class="rail-link {{ request()->routeIs('security.audit') ? 'is-active' : '' }}" href="{{ route('security.audit') }}">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
            Journal d'audit
        </a>
        @endif
    </nav>

    @if ($me)
    <div class="me">
        <span class="avatar">{{ $initials }}</span>
        <span class="me-info">
            <span class="me-mail" title="{{ $me->email }}">{{ $me->email }}</span>
            <span class="role-tag">{{ \App\Support\Confidentiality::roleLabel($me->role) }}</span>
        </span>
    </div>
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
