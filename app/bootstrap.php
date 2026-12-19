<?php

declare(strict_types=1);

use App\Core\Env;

if (!defined('BASE_DIR')) {
    define('BASE_DIR', dirname(__DIR__));
}

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
    $file = BASE_DIR . '/app/' . $relative . '.php';
    if (is_file($file)) {
        require $file;
    }
});

Env::load(BASE_DIR . '/.env');
require BASE_DIR . '/app/Support/helpers.php';

\App\Core\App::boot();
