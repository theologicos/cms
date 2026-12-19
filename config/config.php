<?php

declare(strict_types=1);

use App\Core\Env;

return [
    'app' => [
        'name' => (string) Env::get('APP_NAME', 'Portfolio'),
        'env' => (string) Env::get('APP_ENV', 'production'),
        'debug' => filter_var(Env::get('APP_DEBUG', false), FILTER_VALIDATE_BOOL),
        'url' => rtrim((string) Env::get('APP_URL', 'http://localhost:8000'), '/'),
        'timezone' => (string) Env::get('APP_TIMEZONE', 'UTC'),
    ],
    'db' => [
        'host' => (string) Env::get('DB_HOST', '127.0.0.1'),
        'port' => (int) Env::get('DB_PORT', 3306),
        'database' => (string) Env::get('DB_DATABASE', 'portfolio_cms'),
        'username' => (string) Env::get('DB_USERNAME', 'root'),
        'password' => (string) Env::get('DB_PASSWORD', ''),
        'charset' => 'utf8mb4',
    ],
    'session' => [
        'name' => (string) Env::get('SESSION_NAME', 'portfolio_session'),
        'lifetime' => (int) Env::get('SESSION_LIFETIME', 7200),
        'secure' => filter_var(Env::get('SESSION_SECURE', false), FILTER_VALIDATE_BOOL),
    ],
    'api' => [
        // Required for write endpoints (POST). Read endpoints are public.
        'token' => (string) Env::get('API_TOKEN', ''),
    ],
    'upload' => [
        'max_size' => (int) Env::get('UPLOAD_MAX_SIZE', 5 * 1024 * 1024),
        'directory' => BASE_DIR . '/public/uploads',
        'allowed' => [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            'image/gif' => 'gif',
        ],
    ],
];
