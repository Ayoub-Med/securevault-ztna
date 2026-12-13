<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SecureVault - Audit</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 1100px; margin: 2rem auto; padding: 0 1rem; }
        .card { border: 1px solid #ddd; border-radius: 8px; padding: 1.5rem; margin-bottom: 1.5rem; overflow-x: auto; }
        .badge { background: #eef; padding: .2rem .6rem; border-radius: 99px; font-size: .85rem; }
        .badge.denied { background: #fdeaea; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: .5rem; border-bottom: 1px solid #eee; font-size: .9rem; }
    </style>
</head>
<body>
    <p><a href="{{ route('dashboard') }}">Accueil</a> · <a href="{{ route('security.dashboard') }}">Sécurité</a> · <a href="{{ route('documents.index') }}">Documents</a>
        · {{ $user->email }} <span class="badge">{{ $user->role }}</span></p>

    <h1>Journal d'audit</h1>

    <form method="GET" action="{{ route('security.audit') }}">
        <label>Action :
            <select name="action" onchange="this.form.submit()">
                <option value="">Toutes</option>
                @foreach ($actions as $a)
                    <option value="{{ $a }}" @selected(request('action') === $a)>{{ $a }}</option>
                @endforeach
            </select>
        </label>
    </form>

    <div class="card">
        <table>
            <thead><tr><th>#</th><th>Date</th><th>Action</th><th>Email</th><th>Document</th><th>IP</th><th>Détails</th></tr></thead>
            <tbody>
            @foreach ($logs as $log)
                <tr>
                    <td>{{ $log->id }}</td>
                    <td>{{ $log->created_at }}</td>
                    <td><span class="badge {{ $log->action === 'denied' ? 'denied' : '' }}">{{ $log->action }}</span></td>
                    <td>{{ $log->email ?? '-' }}</td>
                    <td>{{ $log->document?->title ?? ($log->document_id ? '#'.$log->document_id : '-') }}</td>
                    <td>{{ $log->ip }}</td>
                    <td>{{ $log->details ? json_encode($log->details, JSON_UNESCAPED_UNICODE) : '' }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <p>{{ $logs->links() }}</p>
    </div>
</body>
</html>
