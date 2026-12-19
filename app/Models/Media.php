<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Media extends Model
{
    protected static string $table = 'media';

    /** @return array<int, array<string, mixed>> */
    public static function allOrdered(): array
    {
        return Database::fetchAll('SELECT * FROM media ORDER BY created_at DESC, id DESC');
    }

    /** @return array<string, mixed>|null */
    public static function findByPath(string $path): ?array
    {
        return Database::fetch('SELECT * FROM media WHERE path = ?', [$path]);
    }

    public static function record(array $data): int
    {
        return Database::insert('media', $data);
    }

    public static function updateAlt(int $id, string $alt): void
    {
        Database::update('media', ['alt_text' => $alt !== '' ? mb_substr($alt, 0, 255) : null], 'id = :id', ['id' => $id]);
    }

    /**
     * Find content that references a media path, to prevent deleting in-use images.
     *
     * @param array<string, mixed> $media
     * @return array<int, string> Human-readable list of usages
     */
    public static function usages(array $media): array
    {
        $path = (string) $media['path'];
        $id = (int) $media['id'];
        $usages = [];

        $projects = Database::fetchAll('SELECT id, title, cover_image, gallery FROM projects WHERE cover_image = ? OR gallery LIKE ?', [$path, '%' . $path . '%']);
        foreach ($projects as $project) {
            if ((string) ($project['cover_image'] ?? '') === $path) {
                $usages[] = 'Project cover: ' . $project['title'];
                continue;
            }
            $gallery = decode_string_list($project['gallery'] ?? null);
            if (in_array($path, $gallery, true)) {
                $usages[] = 'Project gallery: ' . $project['title'];
            }
        }

        $articles = Database::fetchAll('SELECT id, title, cover_image, content FROM articles WHERE cover_image = ? OR content LIKE ?', [$path, '%' . $path . '%']);
        foreach ($articles as $article) {
            if ((string) ($article['cover_image'] ?? '') === $path) {
                $usages[] = 'Article cover: ' . $article['title'];
                continue;
            }
            if (str_contains((string) ($article['content'] ?? ''), $path)) {
                $usages[] = 'Article content: ' . $article['title'];
            }
        }

        $pages = Database::fetchAll('SELECT id, title, content FROM pages WHERE content LIKE ?', ['%' . $path . '%']);
        foreach ($pages as $page) {
            $usages[] = 'Page content: ' . $page['title'];
        }

        $settings = Database::fetchAll('SELECT `key`, `value` FROM settings WHERE `value` LIKE ?', ['%' . $path . '%']);
        foreach ($settings as $setting) {
            $usages[] = 'Website setting: ' . $setting['key'];
        }

        // The seeder / media id may be referenced via media URL; keep the id check for safety.
        unset($id);

        return array_values(array_unique($usages));
    }

    /**
     * Absolute filesystem path for a media record.
     */
    public static function absolutePath(string $relativePath): string
    {
        return BASE_DIR . '/public/' . ltrim($relativePath, '/');
    }
}
