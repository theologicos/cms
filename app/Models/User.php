<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class User extends Model
{
    protected static string $table = 'users';

    /** @return array<string, mixed>|null */
    public static function findByEmail(string $email): ?array
    {
        return Database::fetch('SELECT * FROM users WHERE email = ?', [strtolower(trim($email))]);
    }

    public static function count(): int
    {
        $row = Database::fetch('SELECT COUNT(*) AS c FROM users');
        return (int) ($row['c'] ?? 0);
    }

    public static function create(string $name, string $email, string $password, string $role = 'admin'): int
    {
        return Database::insert('users', [
            'name' => trim($name),
            'email' => strtolower(trim($email)),
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'role' => $role,
        ]);
    }

    public static function updateProfile(int $id, string $name, string $email): void
    {
        Database::update('users', [
            'name' => trim($name),
            'email' => strtolower(trim($email)),
        ], 'id = :id', ['id' => $id]);
    }

    public static function updatePassword(int $id, string $password): void
    {
        Database::update('users', [
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        ], 'id = :id', ['id' => $id]);
    }

    public static function touchLastLogin(int $id): void
    {
        Database::update('users', ['last_login_at' => date('Y-m-d H:i:s')], 'id = :id', ['id' => $id]);
    }

    public static function emailExists(string $email, ?int $ignoreId = null): bool
    {
        $sql = 'SELECT COUNT(*) AS c FROM users WHERE email = ?';
        $params = [strtolower(trim($email))];
        if ($ignoreId !== null) {
            $sql .= ' AND id != ?';
            $params[] = $ignoreId;
        }
        $row = Database::fetch($sql, $params);
        return ((int) ($row['c'] ?? 0)) > 0;
    }
}
