<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Article extends Model
{
    protected static string $table = 'articles';

    /**
     * @param array{category?: string, tag?: string} $filters
     * @return array<int, array<string, mixed>>
     */
    public static function published(array $filters = []): array
    {
        $sql = "SELECT a.*, c.name AS category_name, c.slug AS category_slug
                FROM articles a
                LEFT JOIN categories c ON c.id = a.category_id
                WHERE a.publish_status = 'published'";
        $params = [];

        if (!empty($filters['category'])) {
            $sql .= ' AND c.slug = ?';
            $params[] = $filters['category'];
        }
        if (!empty($filters['tag'])) {
            $sql .= " AND EXISTS (
                SELECT 1 FROM content_tags ct JOIN tags t ON t.id = ct.tag_id
                WHERE ct.taggable_type = 'article' AND ct.taggable_id = a.id AND t.slug = ?
            )";
            $params[] = $filters['tag'];
        }

        $sql .= ' ORDER BY a.featured DESC, COALESCE(a.published_at, a.created_at) DESC, a.id DESC';
        $rows = Database::fetchAll($sql, $params);
        return Tag::attach($rows, 'article');
    }

    /** @return array<int, array<string, mixed>> */
    public static function featuredPublished(int $limit = 3): array
    {
        $rows = Database::fetchAll(
            "SELECT a.*, c.name AS category_name, c.slug AS category_slug
             FROM articles a LEFT JOIN categories c ON c.id = a.category_id
             WHERE a.publish_status = 'published' AND a.featured = 1
             ORDER BY COALESCE(a.published_at, a.created_at) DESC, a.id DESC
             LIMIT " . max(1, $limit)
        );
        return Tag::attach($rows, 'article');
    }

    /** @return array<string, mixed>|null */
    public static function findBySlug(string $slug): ?array
    {
        return Database::fetch(
            'SELECT a.*, c.name AS category_name, c.slug AS category_slug
             FROM articles a LEFT JOIN categories c ON c.id = a.category_id
             WHERE a.slug = ?',
            [$slug]
        );
    }

    /** @return array<string, mixed>|null */
    public static function findPublishedBySlug(string $slug): ?array
    {
        return Database::fetch(
            "SELECT a.*, c.name AS category_name, c.slug AS category_slug
             FROM articles a LEFT JOIN categories c ON c.id = a.category_id
             WHERE a.slug = ? AND a.publish_status = 'published'",
            [$slug]
        );
    }

    /** @return array<int, array<string, mixed>> */
    public static function related(array $article, int $limit = 4): array
    {
        $limit = max(1, $limit);
        $rows = Database::fetchAll(
            "SELECT a.*, c.name AS category_name, c.slug AS category_slug,
                (SELECT COUNT(*) FROM content_tags ct
                 WHERE ct.taggable_type = 'article' AND ct.taggable_id = a.id
                   AND ct.tag_id IN (SELECT tag_id FROM content_tags WHERE taggable_type = 'article' AND taggable_id = ?)
                ) AS shared_tags
             FROM articles a
             LEFT JOIN categories c ON c.id = a.category_id
             WHERE a.publish_status = 'published' AND a.id != ?
             ORDER BY (CASE WHEN a.category_id IS NOT NULL AND a.category_id = ? THEN 1 ELSE 0 END) DESC,
                      shared_tags DESC, a.featured DESC, COALESCE(a.published_at, a.created_at) DESC
             LIMIT $limit",
            [(int) $article['id'], (int) $article['id'], $article['category_id']]
        );
        return Tag::attach($rows, 'article');
    }

    /** @return array<int, array<string, mixed>> */
    public static function allWithMeta(): array
    {
        return Database::fetchAll(
            'SELECT a.*, c.name AS category_name
             FROM articles a LEFT JOIN categories c ON c.id = a.category_id
             ORDER BY a.updated_at DESC, a.id DESC'
        );
    }

    /** @return array<string, mixed>|null */
    public static function findWithMeta(int $id): ?array
    {
        return Database::fetch(
            'SELECT a.*, c.name AS category_name
             FROM articles a LEFT JOIN categories c ON c.id = a.category_id
             WHERE a.id = ?',
            [$id]
        );
    }
}
