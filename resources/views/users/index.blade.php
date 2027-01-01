@extends('layouts.app')
@section('title', 'Utilisateurs - SecureVault')

@section('content')
@php
    $statusLabels = ['pending' => 'En attente', 'active' => 'Actif', 'disabled' => 'Désactivé'];
@endphp

<div class="page-head">
    <div>
        <h1>Utilisateurs</h1>
        <p>Les nouveaux comptes attendent votre approbation. Activez-les, choisissez leur rôle et ajustez leurs permissions.</p>
    </div>
</div>

<div class="user-stats">
    <span class="us us-pending"><b>{{ $counts['pending'] }}</b> en attente</span>
    <span class="us us-active"><b>{{ $counts['active'] }}</b> actifs</span>
    <span class="us us-disabled"><b>{{ $counts['disabled'] }}</b> désactivés</span>
</div>

<div class="user-list">
@foreach ($users as $u)
    @php
        $isSelf = $u->id === $user->id;
        $isConfigAdmin = in_array($u->email, config('ztna.admin_emails'), true);
        $locked = $isSelf || $isConfigAdmin;
        $roleDefaults = \App\Support\Permissions::fromRole($u->role);
        $extras = \App\Support\Permissions::extras($u);
        $since = $u->created_at ? \Illuminate\Support\Carbon::parse($u->created_at)->format('d/m/Y') : '-';
        $last = $u->last_login_at ? \Illuminate\Support\Carbon::parse($u->last_login_at)->format('d/m/Y à H:i') : 'jamais';
    @endphp
    <form class="user-card st-{{ $u->status }}" method="POST" action="{{ route('users.update', $u) }}">
        @csrf
        @method('PATCH')
        <input type="hidden" name="_perm_form" value="1">

        <div class="uc-head">
            <span class="avatar">{{ strtoupper(substr($u->email, 0, 2)) }}</span>
            <div class="uc-id">
                <strong>{{ $u->email }}@if ($isSelf) <em>(vous)</em>@endif</strong>
                <small>Inscrit le {{ $since }} · dernière connexion {{ $last }}</small>
            </div>
            <span class="status-badge sb-{{ $u->status }}">{{ $statusLabels[$u->status] ?? $u->status }}</span>
        </div>

        <div class="uc-body">
            <label class="field uc-role">Rôle
                <select name="role" @if ($locked) disabled @endif>
                    @foreach (\App\Support\Confidentiality::ROLE_LABELS as $key => $label)
                        <option value="{{ $key }}" @selected($u->role === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>

            <fieldset class="perms">
                <legend>Droits</legend>
                @foreach (\App\Support\Permissions::LABELS as $key => $label)
                    @php $byRole = in_array($key, $roleDefaults, true); @endphp
                    <label class="perm {{ $byRole ? 'by-role' : '' }}">
                        <input type="checkbox" name="permissions[]" value="{{ $key }}"
                               @if ($byRole || in_array($key, $extras, true)) checked @endif
                               @if ($byRole || $locked) disabled @endif>
                        <span class="sw"></span>
                        <span>{{ $label }}@if ($byRole) <small>(inclus dans le rôle)</small>@endif</span>
                    </label>
                @endforeach
            </fieldset>
        </div>

        <div class="uc-actions">
            @if ($u->status === 'pending')
                <button class="btn btn-primary btn-sm" type="submit" name="action" value="approve">Approuver</button>
            @endif
            @if (! $locked)
                <button class="btn btn-ghost btn-sm" type="submit" name="action" value="save">Enregistrer</button>
            @endif
            @if ($u->status === 'disabled')
                <button class="btn btn-ghost btn-sm" type="submit" name="action" value="enable">Réactiver</button>
            @elseif (! $locked)
                <button class="btn btn-danger btn-sm" type="submit" name="action" value="disable">Désactiver</button>
            @endif
            @if ($locked)
                <small class="muted">Compte protégé : son rôle et son statut ne se modifient pas ici.</small>
            @endif
        </div>
    </form>
@endforeach
@if ($users->isEmpty())
    <p class="empty">Aucun compte à afficher.</p>
@endif
</div>

<div class="pager">
    <span>Page {{ $users->currentPage() }} sur {{ $users->lastPage() }} ({{ $users->total() }} comptes)</span>
    <span style="display:flex;gap:.5rem">
        @if ($users->previousPageUrl())<a class="btn btn-ghost btn-sm" href="{{ $users->previousPageUrl() }}">Précédent</a>@endif
        @if ($users->nextPageUrl())<a class="btn btn-ghost btn-sm" href="{{ $users->nextPageUrl() }}">Suivant</a>@endif
    </span>
</div>
@endsection
