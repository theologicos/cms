<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Project extends Model
{
    protected static string $table = 'projects';

    /**
     * @param array{category?: string, tag?: string} $filters
     * @return array<int, array<string, mixed>>
     */
    public static function published(array $filters = []): array
    {
        $sql = "SELECT p.*, c.name AS category_name, c.slug AS category_slug
                FROM projects p
                LEFT JOIN categories c ON c.id = p.category_id
                WHERE p.publish_status = 'published'";
        $params = [];

        if (!empty($filters['category'])) {
            $sql .= ' AND c.slug = ?';
            $params[] = $filters['category'];
        }
        if (!empty($filters['tag'])) {
            $sql .= " AND EXISTS (
                SELECT 1 FROM content_tags ct JOIN tags t ON t.id = ct.tag_id
                WHERE ct.taggable_type = 'project' AND ct.taggable_id = p.id AND t.slug = ?
            )";
            $params[] = $filters['tag'];
        }

        $sql .= ' ORDER BY p.featured DESC, p.sort_order ASC, COALESCE(p.project_date, p.created_at) DESC, p.id DESC';
        $rows = Database::fetchAll($sql, $params);
        return Tag::attach($rows, 'project');
    }

    /** @return array<int, array<string, mixed>> */
    public static function featuredPublished(int $limit = 4): array
    {
        $rows = Database::fetchAll(
            "SELECT p.*, c.name AS category_name, c.slug AS category_slug
             FROM projects p LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.publish_status = 'published' AND p.featured = 1
             ORDER BY p.sort_order ASC, COALESCE(p.project_date, p.created_at) DESC, p.id DESC
             LIMIT " . max(1, $limit)
        );
        return Tag::attach($rows, 'project');
    }

    /** @return array<string, mixed>|null */
    public static function findBySlug(string $slug): ?array
    {
        return Database::fetch(
            'SELECT p.*, c.name AS category_name, c.slug AS category_slug
             FROM projects p LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.slug = ?',
            [$slug]
        );
    }

    /** @return array<string, mixed>|null */
    public static function findPublishedBySlug(string $slug): ?array
    {
        return Database::fetch(
            "SELECT p.*, c.name AS category_name, c.slug AS category_slug
             FROM projects p LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.slug = ? AND p.publish_status = 'published'",
            [$slug]
        );
    }

    /** @return array<int, array<string, mixed>> */
    public static function related(array $project, int $limit = 4): array
    {
        $limit = max(1, $limit);
        $rows = Database::fetchAll(
            "SELECT p.*, c.name AS category_name, c.slug AS category_slug,
                (SELECT COUNT(*) FROM content_tags ct
                 WHERE ct.taggable_type = 'project' AND ct.taggable_id = p.id
                   AND ct.tag_id IN (SELECT tag_id FROM content_tags WHERE taggable_type = 'project' AND taggable_id = ?)
                ) AS shared_tags
             FROM projects p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.publish_status = 'published' AND p.id != ?
             ORDER BY (CASE WHEN p.category_id IS NOT NULL AND p.category_id = ? THEN 1 ELSE 0 END) DESC,
                      shared_tags DESC, p.featured DESC, p.sort_order ASC, p.id DESC
             LIMIT $limit",
            [(int) $project['id'], (int) $project['id'], $project['category_id']]
        );
        return Tag::attach($rows, 'project');
    }

    /** @return array<int, array<string, mixed>> */
    public static function allWithMeta(): array
    {
        return Database::fetchAll(
            'SELECT p.*, c.name AS category_name
             FROM projects p LEFT JOIN categories c ON c.id = p.category_id
             ORDER BY p.updated_at DESC, p.id DESC'
        );
    }

    /** @return array<string, mixed>|null */
    public static function findWithMeta(int $id): ?array
    {
        return Database::fetch(
            'SELECT p.*, c.name AS category_name
             FROM projects p LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.id = ?',
            [$id]
        );
    }
}
