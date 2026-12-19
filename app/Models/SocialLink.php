<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class SocialLink extends Model
{
    protected static string $table = 'social_links';

    /** @return array<int, array<string, mixed>> */
    public static function allOrdered(): array
    {
        return Database::fetchAll('SELECT * FROM social_links ORDER BY sort_order ASC, id ASC');
    }

    /** @return array<int, array<string, mixed>> */
    public static function activeOrdered(): array
    {
        return Database::fetchAll('SELECT * FROM social_links WHERE is_active = 1 ORDER BY sort_order ASC, id ASC');
    }
}
