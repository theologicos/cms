<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Skill extends Model
{
    protected static string $table = 'skills';

    /** @return array<int, array<string, mixed>> */
    public static function published(): array
    {
        return Database::fetchAll(
            "SELECT * FROM skills WHERE publish_status = 'published' ORDER BY sort_order ASC, name ASC"
        );
    }

    /** @return array<int, array<string, mixed>> */
    public static function allOrdered(): array
    {
        return Database::fetchAll('SELECT * FROM skills ORDER BY category ASC, sort_order ASC, name ASC');
    }

    /**
     * Group skills by category, preserving a sensible documentation order.
     *
     * @param array<int, array<string, mixed>> $skills
     * @return array<string, array<int, array<string, mixed>>>
     */
    public static function groupByCategory(array $skills): array
    {
        $grouped = [];
        foreach ($skills as $skill) {
            $category = trim((string) ($skill['category'] ?? '')) ?: 'Other';
            $grouped[$category][] = $skill;
        }

        $preferred = [
            'Programming Languages',
            'Web Development',
            'Databases',
            'Development Tools',
            'Operating Systems',
            'Operating Systems & Infrastructure',
            'Other',
        ];
        $ordered = [];
        foreach ($preferred as $category) {
            if (isset($grouped[$category])) {
                $ordered[$category] = $grouped[$category];
                unset($grouped[$category]);
            }
        }
        ksort($grouped);
        foreach ($grouped as $category => $items) {
            $ordered[$category] = $items;
        }
        return $ordered;
    }
}
