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
        'permission' => 'Permission manquante',
        'account_disabled' => 'Compte désactivé',
        'autre' => 'Autre raison',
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


@php
    // ----- Courbe : activité sur 7 jours -----
    $cw = 560; $ch = 210; $pl = 30; $pr = 26; $pt = 14; $pb = 28;
    $n = count($daily);
    $maxY = max(3, ...array_map(fn ($d) => max($d['logins'], $d['downloads'], $d['denied']), $daily));
    $px = fn ($i) => $pl + ($cw - $pl - $pr) * ($n > 1 ? $i / ($n - 1) : 0.5);
    $py = fn ($v) => $pt + ($ch - $pt - $pb) * (1 - $v / $maxY);
    $line = function ($key) use ($daily, $px, $py) {
        $p = '';
        foreach ($daily as $i => $d) { $p .= ($i ? 'L' : 'M').round($px($i), 1).' '.round($py($d[$key]), 1).' '; }
        return trim($p);
    };
    $series = [
        ['key' => 'logins', 'label' => 'Connexions', 'color' => 'var(--violet)'],
        ['key' => 'downloads', 'label' => 'Téléchargements', 'color' => 'var(--sun)'],
        ['key' => 'denied', 'label' => 'Refus', 'color' => 'var(--coral)'],
    ];
    $areaPath = $line('logins').' L'.round($px($n - 1), 1).' '.($ch - $pb).' L'.round($px(0), 1).' '.($ch - $pb).' Z';
    $ticks = [0, (int) ceil($maxY / 2), $maxY];

    // ----- Anneau : refus par raison -----
    $palette = ['var(--coral)', 'var(--magenta)', 'var(--sun)', 'var(--violet)', 'var(--mint)'];
    $totalDenied = max(1, $byReason->sum());
    $offset = 0;
    $segments = [];
    $ci = 0;
    foreach ($byReason as $reasonKey => $count) {
        $pct = $count / $totalDenied * 100;
        $segments[] = ['key' => $reasonKey, 'count' => $count, 'pct' => $pct, 'offset' => $offset, 'color' => $palette[$ci % count($palette)]];
        $offset += $pct; $ci++;
    }
@endphp

<div class="charts">
    <section class="card">
        <h2>Activité des 7 derniers jours</h2>
        <svg class="chart-svg" viewBox="0 0 {{ $cw }} {{ $ch }}" role="img" aria-label="Courbe des connexions, téléchargements et refus">
            <defs>
                <linearGradient id="areaFill" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0" style="stop-color:var(--violet);stop-opacity:.35"/>
                    <stop offset="1" style="stop-color:var(--violet);stop-opacity:0"/>
                </linearGradient>
            </defs>
            @foreach ($ticks as $t)
                <line class="grid-line" x1="{{ $pl }}" x2="{{ $cw - $pr }}" y1="{{ round($py($t), 1) }}" y2="{{ round($py($t), 1) }}"/>
                <text x="{{ $pl - 8 }}" y="{{ round($py($t), 1) + 4 }}" text-anchor="end">{{ $t }}</text>
            @endforeach
            @foreach ($daily as $i => $d)
                <text x="{{ round($px($i), 1) }}" y="{{ $ch - 8 }}" text-anchor="middle">{{ $d['label'] }}</text>
            @endforeach
            <path class="area" d="{{ $areaPath }}" fill="url(#areaFill)"/>
            @foreach ($series as $s)
                <path class="draw" pathLength="1" d="{{ $line($s['key']) }}" style="stroke:{{ $s['color'] }}"/>
                @foreach ($daily as $i => $d)
                    <circle cx="{{ round($px($i), 1) }}" cy="{{ round($py($d[$s['key']]), 1) }}" r="3.6" style="fill:{{ $s['color'] }}"><title>{{ $d['label'] }} : {{ $d[$s['key']] }} {{ strtolower($s['label']) }}</title></circle>
                @endforeach
            @endforeach
        </svg>
        <div class="legend">
            @foreach ($series as $s)
                <span><i style="--c:{{ $s['color'] }}"></i>{{ $s['label'] }}</span>
            @endforeach
        </div>
    </section>

    <section class="card">
        <h2>Pourquoi les accès sont refusés</h2>
        @if (count($segments) === 0)
            <p class="muted">Aucun refus sur la période. Le graphique apparaîtra au premier refus.</p>
        @else
            <div class="donut-wrap">
                <div class="donut-center">
                    <svg class="donut" viewBox="0 0 120 120" aria-hidden="true">
                        <circle cx="60" cy="60" r="42" style="stroke:var(--line)"/>
                        @foreach ($segments as $seg)
                            <circle class="seg" cx="60" cy="60" r="42" pathLength="100" stroke-dasharray="{{ round($seg['pct'], 2) }} {{ round(100 - $seg['pct'], 2) }}" stroke-dashoffset="{{ round(-$seg['offset'], 2) }}" style="stroke:{{ $seg['color'] }};animation-delay:{{ $loop->index * .15 }}s"/>
                        @endforeach
                    </svg>
                    <b>{{ $byReason->sum() }}</b>
                </div>
                <div class="legend col">
                    @foreach ($segments as $seg)
                        <span><i style="--c:{{ $seg['color'] }}"></i>{{ $reasons[$seg['key']] ?? 'Autre raison' }} ({{ $seg['count'] }})</span>
                    @endforeach
                </div>
            </div>
        @endif
    </section>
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
