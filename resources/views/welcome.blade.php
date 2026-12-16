<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SecureVault - coffre de documents protégé</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/vault.css">
</head>
<body class="lp">
<header class="lp-hero">
    <div class="lp-top">
        <a class="brand" href="/">
            <span class="brand-mark">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l7 3v5c0 4.6-3 8.3-7 10-4-1.7-7-5.4-7-10V6l7-3z"/><path d="M9 12l2 2 4-4"/></svg>
            </span>
            <span class="brand-name">SecureVault</span>
        </a>
        <a class="btn btn-outline-light btn-sm" href="{{ route('dashboard') }}">Se connecter</a>
    </div>

    <div class="lp-grid">
        <div>
            <h1>Chaque accès est vérifié. Chaque ouverture est notée.</h1>
            <p class="lp-sub">SecureVault ne laisse entrer que les personnes autorisées, montre à chacun ce que son rôle permet et garde la trace de chaque document ouvert.</p>
            <div class="lp-cta">
                <a class="btn btn-primary" href="{{ route('dashboard') }}">Ouvrir mon coffre</a>
                <a class="btn btn-outline-light" href="#comment">Comment ça marche</a>
            </div>
        </div>

        <div class="vault" aria-hidden="true">
            <svg viewBox="0 0 400 400" fill="none">
                <defs>
                    <linearGradient id="gA" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#6a4dff"/><stop offset=".55" stop-color="#c23cff"/><stop offset="1" stop-color="#ff3d8b"/></linearGradient>
                    <linearGradient id="gB" x1="0" y1="1" x2="1" y2="0"><stop offset="0" stop-color="#12d8a8"/><stop offset="1" stop-color="#6a4dff"/></linearGradient>
                </defs>
                <g class="ring-a">
                    <circle cx="200" cy="200" r="188" stroke="rgba(255,255,255,.16)" stroke-width="1.5"/>
                    <path d="M200 12 A188 188 0 0 1 388 200" stroke="url(#gB)" stroke-width="5" stroke-linecap="round"/>
                    <circle cx="200" cy="12" r="7" fill="#12d8a8"/>
                </g>
                <g class="ring-b">
                    <circle cx="200" cy="200" r="160" stroke="rgba(255,255,255,.28)" stroke-width="12" stroke-dasharray="1.5 9.1"/>
                </g>
                <g class="ring-c">
                    <circle cx="200" cy="200" r="128" stroke="url(#gA)" stroke-width="7" stroke-linecap="round" stroke-dasharray="560 244"/>
                </g>
                <circle class="lock-pulse" cx="200" cy="200" r="96" stroke="#12d8a8" stroke-width="3"/>
                <g class="core">
                    <circle cx="200" cy="200" r="98" fill="url(#gA)"/>
                    <circle cx="200" cy="200" r="86" fill="#1d1a52"/>
                    <path d="M200 148 l44 17 v32 c0 29 -19 50 -44 60 c-25 -10 -44 -31 -44 -60 v-32 z" fill="rgba(255,255,255,.07)" stroke="#fff" stroke-width="5" stroke-linejoin="round"/>
                    <path class="check" d="M180 202 l16 16 l28 -34" stroke="#12d8a8" stroke-width="9" stroke-linecap="round" stroke-linejoin="round"/>
                </g>
            </svg>
            <span class="pill pill-1"><i></i>Identité vérifiée</span>
            <span class="pill pill-2"><i></i>Aucun port ouvert</span>
            <span class="pill pill-3"><i></i>Jeton contrôlé</span>
            <span class="pill pill-4"><i></i>Accès consigné</span>
        </div>
    </div>
</header>

<section class="lp-section" id="comment">
    <h2 class="reveal">Ce qui se passe avant qu'un document s'ouvre</h2>
    <p class="lead reveal">Quatre contrôles se suivent. Si l'un d'eux échoue, la porte reste fermée et le refus est enregistré.</p>
    <ol class="flow">
        <li class="reveal"><h3>Vous prouvez qui vous êtes</h3><p>Cloudflare Access envoie un code à votre adresse e-mail avant toute chose.</p></li>
        <li class="reveal"><h3>La requête passe par un tunnel</h3><p>Aucun port n'est ouvert sur le serveur : la connexion part de l'intérieur.</p></li>
        <li class="reveal"><h3>Le jeton est contrôlé</h3><p>L'application vérifie la signature, l'émetteur, l'audience et la date de validité.</p></li>
        <li class="reveal"><h3>Votre rôle décide</h3><p>Employé, manager ou administrateur : chacun ouvre son niveau, pas plus.</p></li>
    </ol>
</section>

<section class="lp-section" style="padding-top:0">
    <h2 class="reveal">Chaque rôle voit son niveau, pas plus</h2>
    <div class="roles">
        <article class="role-card r-mint reveal">
            <span class="badge lvl-public_interne">Public interne</span>
            <h3>Pour tous les employés</h3>
            <ul><li>Notes de service</li><li>Procédures</li><li>Documents partagés</li></ul>
        </article>
        <article class="role-card r-sun reveal">
            <span class="badge lvl-confidentiel">Confidentiel</span>
            <h3>Managers et administrateurs</h3>
            <ul><li>Rapports internes</li><li>Données d'équipe</li><li>Tableau de bord de sécurité</li></ul>
        </article>
        <article class="role-card r-magenta reveal">
            <span class="badge lvl-direction">Direction</span>
            <h3>Administrateurs seulement</h3>
            <ul><li>Budgets</li><li>Décisions stratégiques</li><li>Journal d'audit complet</li></ul>
        </article>
    </div>
</section>

<section class="lp-band">
    <h2>Votre coffre vous attend.</h2>
    <a class="btn btn-light" href="{{ route('dashboard') }}">Ouvrir mon coffre</a>
</section>
<footer class="lp-foot">SecureVault - mini projet DUT GRS, EST Oujda</footer>

<script src="/js/vault.js" defer></script>
</body>
</html>
