<?php

declare(strict_types=1);

namespace App\Core;

use App\Models\User;

final class Auth
{
    /** @var array<string, mixed>|null */
    private static ?array $user = null;

    public static function check(): bool
    {
        return self::user() !== null;
    }

    /** @return array<string, mixed>|null */
    public static function user(): ?array
    {
        $id = Session::get('user_id');
        if (!is_int($id) && !ctype_digit((string) $id)) {
            return null;
        }
        if (self::$user !== null && (int) self::$user['id'] === (int) $id) {
            return self::$user;
        }
        self::$user = User::find((int) $id);
        return self::$user;
    }

    public static function id(): ?int
    {
        $user = self::user();
        return $user ? (int) $user['id'] : null;
    }

    public static function attempt(string $email, string $password): bool
    {
        $user = User::findByEmail($email);
        if (!$user || !password_verify($password, (string) $user['password_hash'])) {
            return false;
        }
        if (password_needs_rehash((string) $user['password_hash'], PASSWORD_DEFAULT)) {
            User::updatePassword((int) $user['id'], $password);
        }

        Session::regenerate();
        Csrf::regenerate();
        Session::set('user_id', (int) $user['id']);
        self::$user = $user;
        User::touchLastLogin((int) $user['id']);
        return true;
    }

    public static function loginById(int $id): void
    {
        Session::regenerate();
        Csrf::regenerate();
        Session::set('user_id', $id);
        self::$user = User::find($id);
    }

    public static function logout(): void
    {
        self::$user = null;
        Session::remove('user_id');
        Session::regenerate();
        Csrf::regenerate();
    }

    public static function clearCache(): void
    {
        self::$user = null;
    }

    /** Simple session-based throttling to slow down password guessing. */
    public static function tooManyAttempts(): bool
    {
        $attempts = Session::get('_login_attempts', []);
        if (!is_array($attempts)) {
            return false;
        }
        $cutoff = time() - 900;
        $attempts = array_values(array_filter($attempts, static fn ($t): bool => is_int($t) && $t > $cutoff));
        Session::set('_login_attempts', $attempts);
        return count($attempts) >= 5;
    }

    public static function recordFailedAttempt(): void
    {
        $attempts = Session::get('_login_attempts', []);
        if (!is_array($attempts)) {
            $attempts = [];
        }
        $attempts[] = time();
        Session::set('_login_attempts', $attempts);
    }

    public static function clearAttempts(): void
    {
        Session::remove('_login_attempts');
    }
}
