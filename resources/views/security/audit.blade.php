@extends('layouts.app')
@section('title', "Journal d'audit - SecureVault")

@section('content')
@php
    $actionLabels = ['login' => 'Connexion', 'signup' => "Demande d'accès", 'upload' => 'Dépôt', 'download' => 'Téléchargement', 'delete' => 'Suppression', 'denied' => 'Refus', 'user_update' => 'Gestion utilisateur'];
    $current = request('action');
@endphp

<div class="page-head">
    <div>
        <h1>Journal d'audit</h1>
        <p>Chaque connexion, dépôt, téléchargement et refus, avec l'heure et l'adresse IP.</p>
    </div>
    <a class="btn btn-ghost" href="{{ route('security.dashboard') }}">Retour à la sécurité</a>
</div>

<div class="chips">
    <a class="chip {{ $current ? '' : 'is-active' }}" href="{{ route('security.audit') }}">Tout</a>
    @foreach ($actions as $a)
        <a class="chip {{ $current === $a ? 'is-active' : '' }}" href="{{ route('security.audit', ['action' => $a]) }}">{{ $actionLabels[$a] ?? $a }}</a>
    @endforeach
</div>

<div class="table-wrap">
    <table class="audit">
        <thead>
            <tr><th>Date</th><th>Action</th><th>Utilisateur</th><th>Document</th><th>IP</th><th>Détails</th></tr>
        </thead>
        <tbody>
        @forelse ($logs as $log)
            <tr>
                <td>{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                <td><span class="badge act-{{ $log->action }}">{{ $actionLabels[$log->action] ?? $log->action }}</span></td>
                <td>{{ $log->email ?? 'Non identifié' }}</td>
                <td>{{ $log->document?->title ?? ($log->document_id ? 'n° '.$log->document_id : '-') }}</td>
                <td>{{ $log->ip }}</td>
                <td><code>{{ $log->details ? json_encode($log->details, JSON_UNESCAPED_UNICODE) : '' }}</code></td>
            </tr>
        @empty
            <tr><td colspan="6" class="muted" style="text-align:center;padding:2rem">Aucun évènement pour ce filtre.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="pager">
    <span>Page {{ $logs->currentPage() }} sur {{ $logs->lastPage() }} ({{ $logs->total() }} évènements)</span>
    <span style="display:flex;gap:.5rem">
        @if ($logs->previousPageUrl())<a class="btn btn-ghost btn-sm" href="{{ $logs->previousPageUrl() }}">Précédent</a>@endif
        @if ($logs->nextPageUrl())<a class="btn btn-ghost btn-sm" href="{{ $logs->nextPageUrl() }}">Suivant</a>@endif
    </span>
</div>
@endsection
