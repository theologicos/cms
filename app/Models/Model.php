<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

abstract class Model
{
    protected static string $table = '';

    /** @return array<string, mixed>|null */
    public static function find(int $id): ?array
    {
        return Database::fetch('SELECT * FROM `' . static::$table . '` WHERE id = ?', [$id]);
    }

    /** @return array<string, mixed> */
    public static function findOrFail(int $id): array
    {
        $row = static::find($id);
        if ($row === null) {
            throw new \App\Core\HttpException(404, 'Record not found.');
        }
        return $row;
    }

    /** @return array<int, array<string, mixed>> */
    public static function all(string $orderBy = 'id ASC'): array
    {
        return Database::fetchAll('SELECT * FROM `' . static::$table . '` ORDER BY ' . $orderBy);
    }

    public static function deleteById(int $id): bool
    {
        return Database::delete(static::$table, 'id = ?', [$id]) > 0;
    }

    public static function slugExists(string $slug, ?int $ignoreId = null): bool
    {
        $sql = 'SELECT COUNT(*) AS c FROM `' . static::$table . '` WHERE slug = ?';
        $params = [$slug];
        if ($ignoreId !== null) {
            $sql .= ' AND id != ?';
            $params[] = $ignoreId;
        }
        $row = Database::fetch($sql, $params);
        return ((int) ($row['c'] ?? 0)) > 0;
    }

    /**
     * Create a unique slug from a base string.
     */
    public static function uniqueSlug(string $base, ?int $ignoreId = null): string
    {
        $slug = slugify($base);
        $candidate = $slug;
        $counter = 2;
        while (static::slugExists($candidate, $ignoreId)) {
            $candidate = $slug . '-' . $counter;
            $counter++;
        }
        return $candidate;
    }
}
