<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Category extends Model
{
    protected static string $table = 'categories';

    /** @return array<int, array<string, mixed>> */
    public static function allOrdered(): array
    {
        return Database::fetchAll('SELECT * FROM categories ORDER BY type ASC, name ASC');
    }

    /**
     * Categories available for a given content type (including general).
     *
     * @return array<int, array<string, mixed>>
     */
    public static function forType(string $type): array
    {
        return Database::fetchAll(
            "SELECT * FROM categories WHERE type = ? OR type = 'general' ORDER BY name ASC",
            [$type]
        );
    }

    /** @return array<string, mixed>|null */
    public static function findBySlug(string $slug): ?array
    {
        return Database::fetch('SELECT * FROM categories WHERE slug = ?', [$slug]);
    }

    public static function typeLabel(string $type): string
    {
        return match ($type) {
            'project' => 'Project',
            'article' => 'Article',
            default => 'General',
        };
    }

    public static function usageCount(int $id): int
    {
        $projects = Database::fetch('SELECT COUNT(*) AS c FROM projects WHERE category_id = ?', [$id]);
        $articles = Database::fetch('SELECT COUNT(*) AS c FROM articles WHERE category_id = ?', [$id]);
        return (int) ($projects['c'] ?? 0) + (int) ($articles['c'] ?? 0);
    }
}
