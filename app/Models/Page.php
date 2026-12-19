<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Page extends Model
{
    protected static string $table = 'pages';

    /** @return array<int, array<string, mixed>> */
    public static function allOrdered(): array
    {
        return Database::fetchAll('SELECT * FROM pages ORDER BY sort_order ASC, id ASC');
    }

    /** @return array<int, array<string, mixed>> */
    public static function published(): array
    {
        return Database::fetchAll("SELECT * FROM pages WHERE publish_status = 'published' ORDER BY sort_order ASC, id ASC");
    }

    /** @return array<string, mixed>|null */
    public static function findBySlug(string $slug): ?array
    {
        return Database::fetch('SELECT * FROM pages WHERE slug = ?', [$slug]);
    }

    /** @return array<string, mixed>|null */
    public static function findPublishedBySlug(string $slug): ?array
    {
        return Database::fetch("SELECT * FROM pages WHERE slug = ? AND publish_status = 'published'", [$slug]);
    }
}
