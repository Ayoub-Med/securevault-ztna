<?php

return [
    // Utilisé seulement en APP_ENV=local pour tester sans Cloudflare
    'dev_email' => env('ZTNA_DEV_EMAIL'),

    // Emails qui reçoivent le rôle admin à leur première connexion
    'admin_emails' => array_values(array_filter(array_map(
        fn (string $email) => strtolower(trim($email)),
        explode(',', (string) env('ZTNA_ADMIN_EMAILS', ''))
    ))),

    // Ex : plain-cell-8caa.cloudflareaccess.com (sans https://)
    'team_domain' => env('ZTNA_TEAM_DOMAIN'),

    // AUD tag de l'application Access (Zero Trust > Access > Applications)
    'aud' => env('ZTNA_AUD'),

    // JWT obligatoire partout sauf en local (fail-closed)
    'require_jwt' => filter_var(
        env('ZTNA_REQUIRE_JWT', env('APP_ENV') !== 'local'),
        FILTER_VALIDATE_BOOLEAN
    ),
];
