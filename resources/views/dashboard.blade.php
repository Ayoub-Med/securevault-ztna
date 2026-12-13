<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>SecureVault</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 640px; margin: 4rem auto; padding: 0 1rem; }
        .card { border: 1px solid #ddd; border-radius: 8px; padding: 1.5rem; }
        .badge { background: #eef; padding: .2rem .6rem; border-radius: 99px; }
    </style>
</head>
<body>
    <div class="card">
        <h1>SecureVault</h1>
        <p>Connecté via Zero Trust : <strong>{{ $user->email }}</strong></p>
        <p>Rôle : <span class="badge">{{ $user->role }}</span></p>
        <p>Dernière connexion : {{ $user->last_login_at }}</p>
        <p><a href="{{ route('documents.index') }}">Mes documents</a>@if (in_array($user->role, ['admin', 'manager'])) · <a href="{{ route('security.dashboard') }}">Sécurité</a>@endif @if ($user->role === 'admin') · <a href="{{ route('security.audit') }}">Journal d'audit</a>@endif</p>
    </div>
</body>
</html>
