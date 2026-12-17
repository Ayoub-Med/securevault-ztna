<!DOCTYPE html>
<html lang="fr">
<head>
    <title>@yield('code') - SecureVault</title>
    @include('partials.head')
</head>
<body class="err">
<main class="err-inner">
    <div class="err-art">
        @yield('art')
    </div>
    <div class="code">@yield('code')</div>
    <h1>@yield('heading')</h1>
    <p>@yield('message')</p>
    <div class="lp-cta">
        <a class="btn btn-primary" href="/dashboard">Retour à l'accueil</a>
        <a class="btn btn-outline-light" href="javascript:history.back()">Page précédente</a>
    </div>
</main>
<script src="/js/vault.js" defer></script>
</body>
</html>
