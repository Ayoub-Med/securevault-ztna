@extends('layouts.app')
@section('title', 'Sécurité - SecureVault')

@section('content')
@php
    $max = max(1, (int) ($topDocuments->max('total') ?? 1));
    $reasons = [
        'confidentiality' => 'Niveau de confidentialité insuffisant',
        'role_required' => 'Rôle insuffisant pour cette page',
        'delete_forbidden' => 'Suppression non autorisée',
        'no_identity' => 'Identité absente',
        'missing_jwt' => 'Jeton Cloudflare absent',
        'invalid_jwt' => 'Jeton Cloudflare invalide',
    ];
@endphp

<div class="page-head">
    <div>
        <h1>Sécurité</h1>
        <p>Ce qui s'est passé sur les sept derniers jours.</p>
    </div>
    @if ($user->role === 'admin')
        <a class="btn btn-ghost" href="{{ route('security.audit') }}">Ouvrir le journal d'audit</a>
    @endif
</div>

<div class="stats">
    <div class="stat s-ink"><b data-count="{{ $stats['users'] }}">{{ $stats['users'] }}</b><span>Utilisateurs</span></div>
    <div class="stat s-violet"><b data-count="{{ $stats['documents'] }}">{{ $stats['documents'] }}</b><span>Documents</span></div>
    <div class="stat s-mint"><b data-count="{{ $stats['logins'] }}">{{ $stats['logins'] }}</b><span>Connexions</span></div>
    <div class="stat s-sun"><b data-count="{{ $stats['downloads'] }}">{{ $stats['downloads'] }}</b><span>Téléchargements</span></div>
    <div class="stat s-coral"><b data-count="{{ $stats['denied'] }}">{{ $stats['denied'] }}</b><span>Accès refusés</span></div>
</div>

<div class="two-col">
    <section class="card">
        <h2>Documents les plus téléchargés</h2>
        @forelse ($topDocuments as $row)
            <div class="bar-row">
                <div class="top">
                    <span>{{ $row->document?->title ?? 'Document supprimé' }}</span>
                    <small>{{ $row->total }} téléchargement{{ $row->total > 1 ? 's' : '' }}</small>
                </div>
                <div class="bar"><i data-w="{{ round($row->total / $max * 100) }}"></i></div>
            </div>
        @empty
            <p class="muted">Aucun téléchargement pour l'instant.</p>
        @endforelse
    </section>

    <section class="card">
        <h2>Derniers accès refusés</h2>
        @if ($recentDenied->isEmpty())
            <p class="muted">Aucun refus sur la période. Tout est calme.</p>
        @else
            <ul class="timeline">
                @foreach ($recentDenied as $log)
                    <li>
                        <time>{{ $log->created_at->format('d/m/Y à H:i') }} depuis {{ $log->ip }}</time>
                        <strong>{{ $log->email ?? 'Visiteur non identifié' }}</strong>
                        <span class="muted">{{ $reasons[$log->details['reason'] ?? ''] ?? 'Accès refusé' }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
</div>
@endsection
