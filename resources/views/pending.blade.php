<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Demande en attente - SecureVault</title>
    @include('partials.head')
    <meta http-equiv="refresh" content="30">
</head>
<body class="err">
<main class="err-inner">
    <div class="err-art">
        <svg viewBox="0 0 170 170" fill="none">
            <circle cx="85" cy="85" r="64" stroke="rgba(255,255,255,.25)" stroke-width="3" stroke-dasharray="3 9"/>
            <g class="hourglass">
                <path d="M55 35 h60 M55 135 h60 M60 35 c0 28 25 34 25 50 c0 16 -25 22 -25 50 M110 35 c0 28 -25 34 -25 50 c0 16 25 22 25 50" stroke="#fff" stroke-width="7" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M70 52 q15 14 30 0" stroke="#ffcf4a" stroke-width="6" stroke-linecap="round"/>
                <path class="sand" d="M85 92 v34" stroke="#ffcf4a" stroke-width="5" stroke-linecap="round"/>
            </g>
        </svg>
    </div>
    <h1>Votre demande est envoyée</h1>
    <p>Votre identité est confirmée ({{ $user->email }}), mais un administrateur doit encore approuver votre accès à SecureVault.</p>
    <p class="wait-hint">Cette page se met à jour toute seule. Vous arriverez directement dans le coffre dès l'approbation.</p>
    <div class="lp-cta">
        <a class="btn btn-primary" href="{{ route('pending') }}">Vérifier maintenant</a>
    </div>
</main>
<script src="/js/vault.js" defer></script>
</body>
</html>
