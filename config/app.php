<?php

return [
    'name' => 'URL Shortener',
    'env' => 'production',
    'debug' => false,
    'url' => 'http://localhost:8080',
    'timezone' => 'UTC',
    'locale' => 'en',
    'fallback_locale' => 'en',
    'faker_locale' => 'en_US',
    'cipher' => 'AES-256-CBC',
    'key' => 'base64:gw+PNonMNYO3lfETGNjTo4NSRZKD13X5ZM5CKIuv72E=',
    'previous_keys' => [],
    'maintenance' => [
        'driver' => 'file',
    ],
];
