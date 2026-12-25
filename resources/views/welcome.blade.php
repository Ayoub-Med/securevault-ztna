<!DOCTYPE html>
<html lang="fr">
<head>
    <title>SecureVault - coffre de documents protégé</title>
    @include('partials.head')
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
        <div class="right">
            @include('partials.appearance')
            <a class="btn btn-outline-light btn-sm" href="{{ route('dashboard') }}">Se connecter</a>
        </div>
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
                    <linearGradient id="gA" x1="0" y1="0" x2="1" y2="1"><stop offset="0" style="stop-color:var(--violet)"/><stop offset=".55" style="stop-color:var(--grad-mid)"/><stop offset="1" style="stop-color:var(--magenta)"/></linearGradient>
                    <linearGradient id="gB" x1="0" y1="1" x2="1" y2="0"><stop offset="0" style="stop-color:var(--mint)"/><stop offset="1" style="stop-color:var(--violet)"/></linearGradient>
                </defs>
                <g class="ring-a">
                    <circle cx="200" cy="200" r="188" stroke="rgba(255,255,255,.16)" stroke-width="1.5"/>
                    <path d="M200 12 A188 188 0 0 1 388 200" stroke="url(#gB)" stroke-width="5" stroke-linecap="round"/>
                    <circle cx="200" cy="12" r="7" style="fill:var(--mint)"/>
                </g>
                <g class="ring-b">
                    <circle cx="200" cy="200" r="160" stroke="rgba(255,255,255,.28)" stroke-width="12" stroke-dasharray="1.5 9.1"/>
                </g>
                <g class="ring-c">
                    <circle cx="200" cy="200" r="128" stroke="url(#gA)" stroke-width="7" stroke-linecap="round" stroke-dasharray="560 244"/>
                </g>
                <circle class="lock-pulse" cx="200" cy="200" r="96" style="stroke:var(--mint)" stroke-width="3"/>
                <g class="core">
                    <circle cx="200" cy="200" r="98" fill="url(#gA)"/>
                    <circle cx="200" cy="200" r="86" style="fill:color-mix(in srgb, var(--ink) 78%, white)"/>
                    <path d="M200 148 l44 17 v32 c0 29 -19 50 -44 60 c-25 -10 -44 -31 -44 -60 v-32 z" fill="rgba(255,255,255,.07)" stroke="#fff" stroke-width="5" stroke-linejoin="round"/>
                    <path class="check" d="M180 202 l16 16 l28 -34" style="stroke:var(--mint)" stroke-width="9" stroke-linecap="round" stroke-linejoin="round"/>
                </g>
            </svg>
            <span class="pill pill-1"><i></i>Identité vérifiée</span>
            <span class="pill pill-2"><i></i>Aucun port ouvert</span>
            <span class="pill pill-3"><i></i>Jeton contrôlé</span>
            <span class="pill pill-4"><i></i>Accès consigné</span>
        </div>
    </div>
</header>

<section class="story" id="comment">
    <div class="story-sticky">
        <div>
            <h2>Ce qui se passe avant qu'un document s'ouvre</h2>
            <p class="lead">Faites défiler : quatre contrôles se suivent. Si l'un échoue, la porte reste fermée et le refus est enregistré.</p>
            <ol class="story-steps">
                <li class="is-on"><h3>Vous prouvez qui vous êtes</h3><p>Cloudflare Access envoie un code à votre adresse e-mail avant toute chose.</p></li>
                <li><h3>La requête passe par un tunnel</h3><p>Aucun port n'est ouvert sur le serveur : la connexion part de l'intérieur.</p></li>
                <li><h3>Le jeton est contrôlé</h3><p>L'application vérifie la signature, l'émetteur, l'audience et la date de validité.</p></li>
                <li><h3>Votre rôle décide</h3><p>Employé, manager ou administrateur : chacun ouvre son niveau, pas plus.</p></li>
            </ol>
        </div>

        <div class="story-visual" aria-hidden="true">
            <div class="story-card sc-1 is-on">
                <h3>Exemple : code reçu par e-mail</h3>
                <p class="sub">Un code à usage unique prouve que l'adresse est bien la vôtre.</p>
                <div class="code-row">
                    <span class="digit" style="--i:0">4</span><span class="digit" style="--i:1">8</span><span class="digit" style="--i:2">1</span><span class="digit" style="--i:3">5</span><span class="digit" style="--i:4">2</span><span class="digit" style="--i:5">9</span>
                </div>
                <span class="ok-chip"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5 9-10"/></svg>Identité confirmée</span>
            </div>
            <div class="story-card sc-2">
                <h3>Un tunnel qui part de l'intérieur</h3>
                <p class="sub">Le serveur appelle Cloudflare. Personne ne peut l'appeler directement.</p>
                <div class="tunnel">
                    <span class="node cf">Cloudflare</span>
                    <span class="wire"><i></i></span>
                    <span class="node">Votre serveur</span>
                </div>
                <span class="closed">Port entrant <b>fermé</b></span>
            </div>
            <div class="story-card sc-3">
                <h3>Le jeton est vérifié</h3>
                <p class="sub">Un faux en-tête ne suffit pas : seul un jeton signé par Cloudflare est accepté.</p>
                <ul class="checks">
                    <li>Signature <span class="tick" style="--i:0"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5 9-10"/></svg></span></li>
                    <li>Émetteur <span class="tick" style="--i:1"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5 9-10"/></svg></span></li>
                    <li>Audience <span class="tick" style="--i:2"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5 9-10"/></svg></span></li>
                    <li>Date de validité <span class="tick" style="--i:3"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5 9-10"/></svg></span></li>
                </ul>
            </div>
            <div class="story-card sc-4">
                <h3>Ce que voit un employé</h3>
                <p class="sub">Chaque niveau s'ouvre selon le rôle. Le reste reste verrouillé.</p>
                <div class="lock-rows">
                    <div class="lock-row"><span>Public interne</span><span class="lk">ouvert</span></div>
                    <div class="lock-row off"><span>Confidentiel</span><span class="lk">verrouillé</span></div>
                    <div class="lock-row off"><span>Direction</span><span class="lk">verrouillé</span></div>
                </div>
            </div>
        </div>
    </div>
    <div class="story-progress"><i></i></div>
</section>

<section class="lp-section">
    <h2 class="reveal">Des garanties qu'on peut compter</h2>
    <div class="facts">
        <div class="fact reveal"><b data-count="4" data-lazy>4</b><span>contrôles avant chaque ouverture</span></div>
        <div class="fact reveal"><b data-count="0" data-lazy>0</b><span>port ouvert sur le serveur</span></div>
        <div class="fact reveal"><b data-count="100" data-suffix=" %" data-lazy>100 %</b><span>des accès et des refus enregistrés</span></div>
    </div>
</section>

<section class="lp-section" style="padding-top:0">
    <h2 class="reveal">Chaque rôle voit son niveau, pas plus</h2>
    <div class="roles">
        <article class="role-card r-mint reveal" data-tilt>
            <span class="badge lvl-public_interne">Public interne</span>
            <h3>Pour tous les employés</h3>
            <ul><li>Notes de service</li><li>Procédures</li><li>Documents partagés</li></ul>
        </article>
        <article class="role-card r-sun reveal" data-tilt>
            <span class="badge lvl-confidentiel">Confidentiel</span>
            <h3>Managers et administrateurs</h3>
            <ul><li>Rapports internes</li><li>Données d'équipe</li><li>Tableau de bord de sécurité</li></ul>
        </article>
        <article class="role-card r-magenta reveal" data-tilt>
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
