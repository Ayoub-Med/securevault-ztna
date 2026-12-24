@extends('layouts.app')
@section('title', 'Documents - SecureVault')

@section('content')
@php
    $canUpload = \App\Support\Permissions::has($user, 'documents.upload');
    $canDeletePerm = \App\Support\Permissions::has($user, 'documents.delete');
@endphp
<div class="page-head">
    <div>
        <h1>Documents</h1>
        <p>Déposez, retrouvez et téléchargez les fichiers de votre niveau d'accès.</p>
    </div>
    <label class="search">
        <span class="sr-only">Rechercher un document</span>
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
        <input id="docSearch" type="search" placeholder="Rechercher un titre, une catégorie" autocomplete="off">
    </label>
</div>

<div class="docs-layout {{ $canUpload ? '' : 'single' }}">
    <div class="doc-list">
        @forelse ($documents as $doc)
            @php
                $ext = strtolower(pathinfo($doc->original_name, PATHINFO_EXTENSION));
                $extClass = match (true) {
                    $ext === 'pdf' => 'ext-pdf',
                    in_array($ext, ['doc', 'docx', 'txt', 'ppt', 'pptx']) => 'ext-doc',
                    in_array($ext, ['xls', 'xlsx']) => 'ext-xls',
                    in_array($ext, ['png', 'jpg', 'jpeg']) => 'ext-img',
                    default => 'ext-other',
                };
                $size = $doc->size >= 1048576
                    ? number_format($doc->size / 1048576, 1, ',', ' ').' Mo'
                    : max(1, round($doc->size / 1024)).' Ko';
                $canDelete = $canDeletePerm && ($user->role === 'admin' || $doc->owner_id === $user->id);
            @endphp
            <article class="doc" data-search="{{ strtolower($doc->title.' '.$doc->category.' '.$doc->original_name) }}">
                <div class="ext {{ $extClass }}">{{ strtoupper($ext ?: 'file') }}</div>
                <div>
                    <div class="doc-title">{{ $doc->title }}</div>
                    <div class="doc-meta">
                        <span class="badge lvl-{{ $doc->confidentiality }}">{{ \App\Support\Confidentiality::label($doc->confidentiality) }}</span>
                        @if ($doc->category)<span>{{ $doc->category }}</span>@endif
                        <span>{{ $size }}</span>
                        <span>{{ $doc->owner->email }}</span>
                    </div>
                </div>
                <div class="doc-actions">
                    <a class="btn btn-ghost btn-sm" href="{{ route('documents.download', $doc) }}">Télécharger</a>
                    @if ($canDelete)
                        <form method="POST" action="{{ route('documents.destroy', $doc) }}" onsubmit="return confirm('Supprimer ce document ?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" type="submit">Supprimer</button>
                        </form>
                    @endif
                </div>
            </article>
        @empty
            <div class="empty">
                <strong>Aucun document pour le moment</strong>
                Déposez votre premier fichier avec le formulaire.
            </div>
        @endforelse
        <div class="empty" id="noResult" hidden>
            <strong>Aucun résultat</strong>
            Essayez un autre mot du titre ou de la catégorie.
        </div>
    </div>

    @if ($canUpload)
    <aside class="panel">
        <h2>Ajouter un document</h2>
        <form method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="drop">
                <input type="file" name="file" required aria-label="Choisir un fichier">
                <strong>Glissez un fichier ici</strong>
                <span>ou cliquez pour choisir (5 Mo maximum)</span>
            </div>
            <label class="field">Titre
                <input type="text" name="title" value="{{ old('title') }}" required>
            </label>
            <label class="field">Catégorie
                <input type="text" name="category" value="{{ old('category') }}">
            </label>
            <label class="field">Description
                <textarea name="description" rows="2">{{ old('description') }}</textarea>
            </label>
            <label class="field">Niveau de confidentialité
                <select name="confidentiality">
                    @foreach ($levels as $level)
                        <option value="{{ $level }}" @selected(old('confidentiality') === $level)>{{ \App\Support\Confidentiality::label($level) }}</option>
                    @endforeach
                </select>
            </label>
            <button class="btn btn-primary" type="submit">Envoyer le document</button>
        </form>
    </aside>
    @else
    <aside class="panel notice">
        <h2>Lecture seule</h2>
        <p class="muted">Vous pouvez ouvrir et télécharger les documents de votre niveau. Pour en déposer, demandez la permission à un administrateur.</p>
    </aside>
    @endif
</div>
@endsection
