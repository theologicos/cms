<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Setting
{
    /** @var array<string, string>|null */
    private static ?array $cache = null;

    /** @return array<string, string> */
    public static function all(): array
    {
        if (self::$cache !== null) {
            return self::$cache;
        }
        $rows = Database::fetchAll('SELECT `key`, `value` FROM settings');
        $values = [];
        foreach ($rows as $row) {
            $values[(string) $row['key']] = (string) ($row['value'] ?? '');
        }
        self::$cache = $values;
        return $values;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $values = self::all();
        return array_key_exists($key, $values) ? $values[$key] : $default;
    }

    public static function set(string $key, ?string $value): void
    {
        Database::query(
            'INSERT INTO settings (`key`, `value`) VALUES (?, ?) ON DUPLICATE KEY UPDATE `value` = VALUES(`value`)',
            [$key, $value]
        );
        self::$cache = null;
    }

    /** @param array<string, ?string> $values */
    public static function setMany(array $values): void
    {
        $pdo = Database::connection();
        $pdo->beginTransaction();
        try {
            foreach ($values as $key => $value) {
                self::set((string) $key, $value);
            }
            $pdo->commit();
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
        self::$cache = null;
    }

    public static function forgetCache(): void
    {
        self::$cache = null;
    }
}
