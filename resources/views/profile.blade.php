@extends('layouts.app')
@section('title', 'Mon profil - SecureVault')

@section('content')
@php
    $levels = \App\Support\Confidentiality::visibleLevels($user);
    $actionLabels = ['login' => 'Connexion', 'upload' => 'Dépôt', 'download' => 'Téléchargement', 'delete' => 'Suppression', 'denied' => 'Refus'];
    $lastLogin = $user->last_login_at ? \Illuminate\Support\Carbon::parse($user->last_login_at)->format('d/m/Y à H:i') : 'première connexion';
    $initials = strtoupper(substr($user->email, 0, 2));
@endphp

<div class="page-head">
    <div>
        <h1>Mon profil</h1>
        <p>Votre identité vient de Cloudflare Access : elle ne se modifie pas ici.</p>
    </div>
</div>

<div class="profile-grid">
    <section class="id-card" data-tilt>
        <div class="avatar-xl">{{ $initials }}</div>
        <h2>{{ $user->email }}</h2>
        <dl>
            <dt>Rôle</dt><dd>{{ \App\Support\Confidentiality::roleLabel($user->role) }}</dd>
            <dt>Dernière connexion</dt><dd>{{ $lastLogin }}</dd>
            <dt>Niveaux ouverts</dt>
            <dd>@foreach ($levels as $level){{ \App\Support\Confidentiality::label($level) }}@if (! $loop->last), @endif @endforeach</dd>
        </dl>
    </section>

    <section class="card">
        <h2>Apparence</h2>
        <p class="muted">Le choix est mémorisé sur cet appareil.</p>
        <div class="swatches">
            <button type="button" class="swatch" data-palette="violet" aria-pressed="false"><span class="bar-s pal-violet"></span>Violet</button>
            <button type="button" class="swatch" data-palette="ocean" aria-pressed="false"><span class="bar-s pal-ocean"></span>Océan</button>
            <button type="button" class="swatch" data-palette="sunset" aria-pressed="false"><span class="bar-s pal-sunset"></span>Soleil couchant</button>
            <button type="button" class="swatch" data-palette="forest" aria-pressed="false"><span class="bar-s pal-forest"></span>Forêt</button>
        </div>
        <div class="mode-row">
            <button type="button" data-set-theme="light">Mode clair</button>
            <button type="button" data-set-theme="dark">Mode sombre</button>
        </div>
    </section>
</div>

<section class="card" style="margin-top:1.2rem">
    <h2>Mon activité récente</h2>
    @if ($activity->isEmpty())
        <p class="muted">Aucune action enregistrée pour le moment.</p>
    @else
        <ul class="activity">
            @foreach ($activity as $log)
                <li>
                    <span>
                        <span class="badge act-{{ $log->action }}">{{ $actionLabels[$log->action] ?? $log->action }}</span>
                        <small>{{ $log->document?->title ?? '-' }}</small>
                    </span>
                    <small>{{ $log->created_at->format('d/m/Y à H:i') }}</small>
                </li>
            @endforeach
        </ul>
    @endif
</section>
@endsection
