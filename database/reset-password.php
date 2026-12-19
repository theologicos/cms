<?php

declare(strict_types=1);

/**
 * Reset a CMS user's password from the command line.
 *
 * Usage:
 *   php database/reset-password.php user@example.com
 *   php database/reset-password.php user@example.com 'new-password'
 *   NEW_PASSWORD='new-password' php database/reset-password.php user@example.com
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("CLI only.\n");
}

require dirname(__DIR__) . '/app/bootstrap.php';

use App\Core\Database;
use App\Core\Env;

$email = isset($argv[1]) ? strtolower(trim((string) $argv[1])) : '';
if ($email === '') {
    fwrite(STDERR, "Usage: php database/reset-password.php <email> [new-password]\n");
    exit(1);
}

$password = isset($argv[2]) ? (string) $argv[2] : (string) Env::get('NEW_PASSWORD', '');
if ($password === '' && defined('STDIN') && function_exists('posix_isatty') && @posix_isatty(STDIN)) {
    echo 'New password: ';
    $line = fgets(STDIN);
    $password = $line === false ? '' : trim($line);
}
if ($password === '') {
    $line = defined('STDIN') ? fgets(STDIN) : false;
    $password = $line === false ? '' : trim($line);
}

if (strlen($password) < 8) {
    fwrite(STDERR, "Password must be at least 8 characters long.\n");
    exit(1);
}

$user = Database::fetch('SELECT id, name, email FROM users WHERE email = ?', [$email]);
if ($user === null) {
    fwrite(STDERR, "No user found for {$email}.\n");
    exit(1);
}

Database::update('users', [
    'password_hash' => password_hash($password, PASSWORD_DEFAULT),
], 'id = :id', ['id' => (int) $user['id']]);

echo "Password updated for {$user['email']}.\n";
