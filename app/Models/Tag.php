<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Tag extends Model
{
    protected static string $table = 'tags';

    /** @return array<int, array<string, mixed>> */
    public static function allWithCounts(): array
    {
        return Database::fetchAll(
            'SELECT t.*, COUNT(ct.id) AS content_count
             FROM tags t
             LEFT JOIN content_tags ct ON ct.tag_id = t.id
             GROUP BY t.id
             ORDER BY t.name ASC'
        );
    }

    /** @return array<int, array<string, mixed>> */
    public static function publishedWithCounts(): array
    {
        return Database::fetchAll(
            "SELECT t.id, t.name, t.slug,
                (SELECT COUNT(*) FROM content_tags ct JOIN projects p ON ct.taggable_type = 'project' AND ct.taggable_id = p.id
                    WHERE ct.tag_id = t.id AND p.publish_status = 'published')
                + (SELECT COUNT(*) FROM content_tags ct JOIN articles a ON ct.taggable_type = 'article' AND ct.taggable_id = a.id
                    WHERE ct.tag_id = t.id AND a.publish_status = 'published')
                + (SELECT COUNT(*) FROM content_tags ct JOIN pages pg ON ct.taggable_type = 'page' AND ct.taggable_id = pg.id
                    WHERE ct.tag_id = t.id AND pg.publish_status = 'published')
                AS content_count
             FROM tags t
             HAVING content_count > 0
             ORDER BY t.name ASC"
        );
    }

    /** @return array<string, mixed>|null */
    public static function findBySlug(string $slug): ?array
    {
        return Database::fetch('SELECT * FROM tags WHERE slug = ?', [$slug]);
    }

    public static function findOrCreate(string $name): int
    {
        $name = trim($name);
        $slug = slugify($name);
        $existing = Database::fetch('SELECT id FROM tags WHERE slug = ? OR LOWER(name) = ?', [$slug, mb_strtolower($name)]);
        if ($existing !== null) {
            return (int) $existing['id'];
        }
        return Database::insert('tags', ['name' => $name, 'slug' => $slug]);
    }

    /**
     * Resolve posted tag checkboxes and comma-separated new tag names.
     *
     * @param array<int, mixed> $ids
     * @return array<int, int>
     */
    public static function resolveIds(array $ids, string $newTags = ''): array
    {
        $resolved = [];
        foreach ($ids as $id) {
            if (is_scalar($id) && ctype_digit((string) $id)) {
                $resolved[] = (int) $id;
            }
        }

        if (trim($newTags) !== '') {
            foreach (explode(',', $newTags) as $name) {
                $name = trim($name);
                if ($name !== '') {
                    $resolved[] = self::findOrCreate(mb_substr($name, 0, 120));
                }
            }
        }

        return array_values(array_unique($resolved));
    }

    /** @param array<int, int> $tagIds */
    public static function sync(string $type, int $contentId, array $tagIds): void
    {
        Database::delete('content_tags', 'taggable_type = ? AND taggable_id = ?', [$type, $contentId]);
        foreach (array_unique($tagIds) as $tagId) {
            $exists = Database::fetch('SELECT id FROM tags WHERE id = ?', [$tagId]);
            if ($exists === null) {
                continue;
            }
            Database::query(
                'INSERT IGNORE INTO content_tags (tag_id, taggable_type, taggable_id) VALUES (?, ?, ?)',
                [$tagId, $type, $contentId]
            );
        }
    }

    /** @return array<int, array<string, mixed>> */
    public static function forContent(string $type, int $contentId): array
    {
        return Database::fetchAll(
            'SELECT t.* FROM tags t
             JOIN content_tags ct ON ct.tag_id = t.id
             WHERE ct.taggable_type = ? AND ct.taggable_id = ?
             ORDER BY t.name ASC',
            [$type, $contentId]
        );
    }

    /**
     * Load tags for a list of content rows and attach them as $row['tags'].
     *
     * @param array<int, array<string, mixed>> $items
     * @return array<int, array<string, mixed>>
     */
    public static function attach(array $items, string $type): array
    {
        if ($items === []) {
            return $items;
        }
        $ids = array_map(static fn (array $row): int => (int) $row['id'], $items);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $rows = Database::fetchAll(
            "SELECT ct.taggable_id, t.id, t.name, t.slug
             FROM content_tags ct JOIN tags t ON t.id = ct.tag_id
             WHERE ct.taggable_type = ? AND ct.taggable_id IN ($placeholders)
             ORDER BY t.name ASC",
            array_merge([$type], $ids)
        );
        $grouped = [];
        foreach ($rows as $row) {
            $cid = (int) $row['taggable_id'];
            $grouped[$cid][] = ['id' => (int) $row['id'], 'name' => $row['name'], 'slug' => $row['slug']];
        }
        foreach ($items as &$item) {
            $item['tags'] = $grouped[(int) $item['id']] ?? [];
        }
        unset($item);
        return $items;
    }

    /** @return array<int, int> */
    public static function idsFor(string $type, int $contentId): array
    {
        $rows = Database::fetchAll(
            'SELECT tag_id FROM content_tags WHERE taggable_type = ? AND taggable_id = ?',
            [$type, $contentId]
        );
        return array_map(static fn (array $row): int => (int) $row['tag_id'], $rows);
    }
}
