<?php

return [
    'paths' => ['api/*', 'storage/*'],

    'allowed_methods' => ['*'],

    // Alamat website Vue. Di production isi CORS_ALLOWED_ORIGINS di .env, contoh: https://melessi.com
    'allowed_origins' => array_map('trim', explode(',', env(
        'CORS_ALLOWED_ORIGINS',
        'http://localhost:5173,http://127.0.0.1:5173'
    ))),

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    // Memakai token Bearer (bukan cookie), jadi tidak perlu credentials.
    'supports_credentials' => false,
];
