<?php

return [
    // Utilisé seulement en APP_ENV=local pour tester sans Cloudflare
    'dev_email' => env('ZTNA_DEV_EMAIL'),

    // Emails qui reçoivent le rôle admin à leur première connexion
    'admin_emails' => array_values(array_filter(array_map(
        'trim',
        explode(',', (string) env('ZTNA_ADMIN_EMAILS', ''))
    ))),
];
