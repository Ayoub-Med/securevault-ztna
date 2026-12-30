@extends('layouts.app')
@section('title', 'Accueil - SecureVault')

@section('content')
@php
    $levels = \App\Support\Confidentiality::visibleLevels($user);
    $count = \App\Models\Document::whereIn('confidentiality', $levels)->count();
    $first = \Illuminate\Support\Str::of($user->email)->before('@')->before('.')->title();
    $lastLogin = $user->last_login_at ? \Illuminate\Support\Carbon::parse($user->last_login_at)->format('d/m/Y à H:i') : 'première connexion';
    $canSecurity = \App\Support\Permissions::has($user, 'security.view');
    $canAudit = \App\Support\Permissions::has($user, 'audit.view');
    $canUpload = \App\Support\Permissions::has($user, 'documents.upload');
@endphp

<div class="page-head">
    <div>
        <h1>Bonjour {{ $first }}</h1>
        <p>Voici ce que votre rôle vous permet d'ouvrir aujourd'hui.</p>
    </div>
    @if ($canUpload)
        <a class="btn btn-primary" href="{{ route('documents.index') }}">Ajouter un document</a>
    @endif
</div>

<div class="bento">
    <section class="tile tile-hero" data-tilt>
        <h2>Documents à votre portée</h2>
        <div>
            <div class="big-number" data-count="{{ $count }}">{{ $count }}</div>
            <p style="margin-top:.6rem;opacity:.92">fichiers que vous pouvez ouvrir, selon votre niveau d'accès.</p>
        </div>
        <a class="btn btn-light" style="align-self:flex-start" href="{{ route('documents.index') }}">Voir les documents</a>
    </section>

    <section class="tile tile-role" data-tilt>
        <h2>Votre rôle</h2>
        <div>
            <div class="role-name">{{ \App\Support\Confidentiality::roleLabel($user->role) }}</div>
            <p style="margin-top:.5rem">Dernière connexion : {{ $lastLogin }}</p>
        </div>
    </section>

    <section class="tile tile-levels" data-tilt>
        <h2>Niveaux de confidentialité</h2>
        <div class="level-list">
            @foreach (\App\Support\Confidentiality::LEVELS as $level => $rank)
                <div class="level-row {{ in_array($level, $levels, true) ? '' : 'is-locked' }}">
                    <span class="badge lvl-{{ $level }}">{{ \App\Support\Confidentiality::label($level) }}</span>
                    <small>{{ in_array($level, $levels, true) ? 'accessible' : 'verrouillé' }}</small>
                </div>
            @endforeach
        </div>
    </section>

    <section class="tile tile-links" data-tilt>
        <h2>Aller plus vite</h2>
        <div class="quick">
            <a href="{{ route('documents.index') }}"><strong>Documents</strong><span>{{ $canUpload ? 'Déposer et télécharger' : 'Consulter et télécharger' }}</span></a>
            @if ($canSecurity)
                <a href="{{ route('security.dashboard') }}"><strong>Sécurité</strong><span>Connexions et refus</span></a>
            @endif
            @if ($canAudit)
                <a href="{{ route('security.audit') }}"><strong>Journal d'audit</strong><span>Toutes les actions</span></a>
            @endif
            @if ($user->role === 'admin')
                <a href="{{ route('users.index') }}"><strong>Utilisateurs</strong><span>Approuver et gérer les droits</span></a>
            @endif
        </div>
    </section>
</div>
@endsection
