<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SecureVault - Sécurité</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 960px; margin: 2rem auto; padding: 0 1rem; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem; margin-bottom: 1.5rem; }
        .stat { border: 1px solid #ddd; border-radius: 8px; padding: 1rem; text-align: center; }
        .stat strong { display: block; font-size: 2rem; }
        .stat.danger strong { color: #b00020; }
        .card { border: 1px solid #ddd; border-radius: 8px; padding: 1.5rem; margin-bottom: 1.5rem; }
        .badge { background: #eef; padding: .2rem .6rem; border-radius: 99px; font-size: .85rem; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: .5rem; border-bottom: 1px solid #eee; }
    </style>
</head>
<body>
    <p><a href="{{ route('dashboard') }}">Accueil</a> · <a href="{{ route('documents.index') }}">Documents</a>
        @if ($user->role === 'admin') · <a href="{{ route('security.audit') }}">Journal d'audit</a> @endif
        · {{ $user->email }} <span class="badge">{{ $user->role }}</span></p>

    <h1>Tableau de bord sécurité <small>(7 derniers jours)</small></h1>

    <div class="grid">
        <div class="stat"><strong>{{ $stats['users'] }}</strong>Utilisateurs</div>
        <div class="stat"><strong>{{ $stats['documents'] }}</strong>Documents</div>
        <div class="stat"><strong>{{ $stats['logins'] }}</strong>Connexions</div>
        <div class="stat"><strong>{{ $stats['downloads'] }}</strong>Téléchargements</div>
        <div class="stat danger"><strong>{{ $stats['denied'] }}</strong>Accès refusés</div>
    </div>

    <div class="card">
        <h2>Documents les plus téléchargés</h2>
        <table>
            <thead><tr><th>Document</th><th>Niveau</th><th>Téléchargements</th></tr></thead>
            <tbody>
            @forelse ($topDocuments as $row)
                <tr>
                    <td>{{ $row->document?->title ?? '(supprimé)' }}</td>
                    <td>{{ $row->document?->confidentiality }}</td>
                    <td>{{ $row->total }}</td>
                </tr>
            @empty
                <tr><td colspan="3">Aucun téléchargement.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="card">
        <h2>Derniers accès refusés</h2>
        <table>
            <thead><tr><th>Date</th><th>Email</th><th>IP</th><th>Raison</th></tr></thead>
            <tbody>
            @forelse ($recentDenied as $log)
                <tr>
                    <td>{{ $log->created_at }}</td>
                    <td>{{ $log->email ?? '-' }}</td>
                    <td>{{ $log->ip }}</td>
                    <td>{{ $log->details['reason'] ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="4">Aucun refus.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
