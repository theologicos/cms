<?php

declare(strict_types=1);

/**
 * InfinityFree / shared-hosting front controller.
 *
 * Upload the whole project into `htdocs/` so this file sits at `htdocs/index.php`
 * alongside `app/`, `config/`, `public/`, etc. The root `.htaccess` maps
 * `/assets` and `/uploads` to `public/` and sends application routes here.
 *
 * When the document root is `public/` (Apache, Nginx, Alwaysdata, local dev),
 * this file is unused.
 */

// Fallback for static files when the web server did not rewrite them into public/.
$uriPath = rawurldecode((string) (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/'));
$mimeTypes = [
    'css' => 'text/css; charset=UTF-8',
    'js' => 'application/javascript; charset=UTF-8',
    'json' => 'application/json; charset=UTF-8',
    'svg' => 'image/svg+xml',
    'png' => 'image/png',
    'jpg' => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'gif' => 'image/gif',
    'webp' => 'image/webp',
    'ico' => 'image/x-icon',
    'woff' => 'font/woff',
    'woff2' => 'font/woff2',
    'ttf' => 'font/ttf',
    'otf' => 'font/otf',
];
$extension = strtolower(pathinfo($uriPath, PATHINFO_EXTENSION));

if ($uriPath !== '/' && isset($mimeTypes[$extension])) {
    $publicDir = realpath(__DIR__ . '/public');
    $candidate = realpath(__DIR__ . '/public' . $uriPath);
    if (
        $publicDir !== false
        && $candidate !== false
        && str_starts_with($candidate, $publicDir . DIRECTORY_SEPARATOR)
        && is_file($candidate)
    ) {
        header('Content-Type: ' . $mimeTypes[$extension]);
        header('Content-Length: ' . (string) filesize($candidate));
        header('X-Content-Type-Options: nosniff');
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'HEAD') {
            readfile($candidate);
        }
        exit;
    }
}

require __DIR__ . '/public/index.php';
