<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SecureVault - Documents</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 960px; margin: 2rem auto; padding: 0 1rem; }
        .card { border: 1px solid #ddd; border-radius: 8px; padding: 1.5rem; margin-bottom: 1.5rem; }
        .badge { background: #eef; padding: .2rem .6rem; border-radius: 99px; font-size: .85rem; }
        .ok { background: #e7f7ea; padding: .6rem 1rem; border-radius: 6px; }
        .err { background: #fdeaea; padding: .6rem 1.5rem; border-radius: 6px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: .5rem; border-bottom: 1px solid #eee; vertical-align: top; }
        label { display: block; margin-top: .8rem; }
        input, select, textarea { width: 100%; padding: .4rem; box-sizing: border-box; }
        button { padding: .4rem .9rem; cursor: pointer; }
    </style>
</head>
<body>
    <p><a href="{{ route('dashboard') }}">Tableau de bord</a> · {{ $user->email }} <span class="badge">{{ $user->role }}</span></p>
    <h1>Documents</h1>

    @if (session('status'))
        <p class="ok">{{ session('status') }}</p>
    @endif
    @if ($errors->any())
        <ul class="err">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <div class="card">
        <h2>Ajouter un document</h2>
        <form method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data">
            @csrf
            <label>Titre <input type="text" name="title" value="{{ old('title') }}" required></label>
            <label>Catégorie <input type="text" name="category" value="{{ old('category') }}"></label>
            <label>Description <textarea name="description" rows="2">{{ old('description') }}</textarea></label>
            <label>Niveau de confidentialité
                <select name="confidentiality">
                    @foreach ($levels as $level)
                        <option value="{{ $level }}" @selected(old('confidentiality') === $level)>{{ $level }}</option>
                    @endforeach
                </select>
            </label>
            <label>Fichier (max 5 Mo) <input type="file" name="file" required></label>
            <p><button type="submit">Envoyer</button></p>
        </form>
    </div>

    <div class="card">
        <h2>Documents accessibles</h2>
        <table>
            <thead>
                <tr><th>Titre</th><th>Catégorie</th><th>Niveau</th><th>Propriétaire</th><th>Taille</th><th></th></tr>
            </thead>
            <tbody>
            @forelse ($documents as $doc)
                <tr>
                    <td>{{ $doc->title }}</td>
                    <td>{{ $doc->category }}</td>
                    <td><span class="badge">{{ $doc->confidentiality }}</span></td>
                    <td>{{ $doc->owner->email }}</td>
                    <td>{{ number_format($doc->size / 1024, 1) }} Ko</td>
                    <td>
                        <a href="{{ route('documents.download', $doc) }}">Télécharger</a>
                        @if ($user->role === 'admin' || $doc->owner_id === $user->id)
                            <form method="POST" action="{{ route('documents.destroy', $doc) }}" style="display:inline" onsubmit="return confirm('Supprimer ce document ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Supprimer</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">Aucun document.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
