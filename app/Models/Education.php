<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Education extends Model
{
    protected static string $table = 'education';

    /** @return array<int, array<string, mixed>> */
    public static function published(): array
    {
        return Database::fetchAll(
            "SELECT * FROM education WHERE publish_status = 'published' ORDER BY sort_order ASC, COALESCE(start_date, created_at) DESC, id DESC"
        );
    }

    /** @return array<int, array<string, mixed>> */
    public static function allOrdered(): array
    {
        return Database::fetchAll('SELECT * FROM education ORDER BY sort_order ASC, COALESCE(start_date, created_at) DESC, id DESC');
    }
}
