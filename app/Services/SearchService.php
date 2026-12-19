<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;

final class SearchService
{
    /**
     * Search all published portfolio content.
     *
     * @return array<int, array{type: string, title: string, excerpt: string, url: string, meta: string, score: int}>
     */
    public static function search(string $term, int $limit = 30): array
    {
        $term = trim($term);
        if (mb_strlen($term) < 2) {
            return [];
        }

        $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $term) . '%';
        $tagLike = $like;
        $results = [];
        $typeOrder = ['Page' => 1, 'Project' => 2, 'Article' => 3, 'Experience' => 4, 'Education' => 5, 'Skill' => 6];

        // Pages.
        $rows = Database::fetchAll(
            "SELECT title, slug, excerpt, content FROM pages
             WHERE publish_status = 'published'
               AND (title LIKE ? OR excerpt LIKE ? OR content LIKE ?)
             LIMIT 10",
            [$like, $like, $like]
        );
        foreach ($rows as $row) {
            $url = match ($row['slug']) {
                'home' => url(''),
                'about' => url('about'),
                default => url('pages/' . rawurlencode((string) $row['slug'])),
            };
            $results[] = self::makeResult('Page', (string) $row['title'], (string) ($row['excerpt'] ?: $row['content']), $url, '', $term, (string) $row['title']);
        }

        // Projects (including category and tag names).
        $rows = Database::fetchAll(
            "SELECT p.title, p.slug, p.short_description, p.description, p.technologies, p.project_status,
                    c.name AS category_name
             FROM projects p LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.publish_status = 'published'
               AND (p.title LIKE ? OR p.short_description LIKE ? OR p.description LIKE ? OR p.technologies LIKE ?
                    OR c.name LIKE ?
                    OR EXISTS (SELECT 1 FROM content_tags ct JOIN tags t ON t.id = ct.tag_id
                               WHERE ct.taggable_type = 'project' AND ct.taggable_id = p.id AND (t.name LIKE ? OR t.slug LIKE ?)))
             LIMIT 12",
            [$like, $like, $like, $like, $like, $tagLike, $tagLike]
        );
        foreach ($rows as $row) {
            $source = (string) (($row['short_description'] ?? '') !== '' ? $row['short_description'] : $row['description']);
            $metaParts = array_filter([$row['category_name'] ?? '', $row['project_status'] ?? '']);
            $results[] = self::makeResult('Project', (string) $row['title'], $source, url('projects/' . rawurlencode((string) $row['slug'])), implode(' · ', $metaParts), $term, (string) $row['title'] . ' ' . (string) ($row['technologies'] ?? ''));
        }

        // Articles.
        $rows = Database::fetchAll(
            "SELECT a.title, a.slug, a.summary, a.content, c.name AS category_name
             FROM articles a LEFT JOIN categories c ON c.id = a.category_id
             WHERE a.publish_status = 'published'
               AND (a.title LIKE ? OR a.summary LIKE ? OR a.content LIKE ? OR c.name LIKE ?
                    OR EXISTS (SELECT 1 FROM content_tags ct JOIN tags t ON t.id = ct.tag_id
                               WHERE ct.taggable_type = 'article' AND ct.taggable_id = a.id AND (t.name LIKE ? OR t.slug LIKE ?)))
             LIMIT 12",
            [$like, $like, $like, $like, $tagLike, $tagLike]
        );
        foreach ($rows as $row) {
            $source = (string) (($row['summary'] ?? '') !== '' ? $row['summary'] : $row['content']);
            $results[] = self::makeResult('Article', (string) $row['title'], $source, url('writing/' . rawurlencode((string) $row['slug'])), (string) ($row['category_name'] ?? ''), $term, (string) $row['title']);
        }

        // Experiences.
        $rows = Database::fetchAll(
            "SELECT id, organization, role, description, responsibilities, accomplishments FROM experiences
             WHERE publish_status = 'published'
               AND (organization LIKE ? OR role LIKE ? OR description LIKE ? OR responsibilities LIKE ? OR accomplishments LIKE ?)
             LIMIT 10",
            [$like, $like, $like, $like, $like]
        );
        foreach ($rows as $row) {
            $source = (string) (($row['description'] ?? '') !== '' ? $row['description'] : $row['responsibilities']);
            $results[] = self::makeResult('Experience', (string) $row['role'] . ' — ' . (string) $row['organization'], $source, url('experience') . '#experience-' . (int) $row['id'], 'Experience', $term, (string) $row['organization'] . ' ' . (string) $row['role']);
        }

        // Education.
        $rows = Database::fetchAll(
            "SELECT id, institution, degree, field_of_study, description, accomplishments, additional_info FROM education
             WHERE publish_status = 'published'
               AND (institution LIKE ? OR degree LIKE ? OR field_of_study LIKE ? OR description LIKE ? OR accomplishments LIKE ? OR additional_info LIKE ?)
             LIMIT 10",
            [$like, $like, $like, $like, $like, $like]
        );
        foreach ($rows as $row) {
            $title = (string) $row['degree'] . (($row['institution'] ?? '') !== '' ? ' — ' . $row['institution'] : '');
            $source = (string) (($row['description'] ?? '') !== '' ? $row['description'] : $row['additional_info']);
            $results[] = self::makeResult('Education', $title, $source, url('education') . '#education-' . (int) $row['id'], (string) ($row['field_of_study'] ?? 'Education'), $term, (string) $row['degree'] . ' ' . (string) ($row['institution'] ?? ''));
        }

        // Skills.
        $rows = Database::fetchAll(
            "SELECT id, name, category, description FROM skills
             WHERE publish_status = 'published'
               AND (name LIKE ? OR category LIKE ? OR description LIKE ?)
             LIMIT 12",
            [$like, $like, $like]
        );
        foreach ($rows as $row) {
            $results[] = self::makeResult('Skill', (string) $row['name'], (string) ($row['description'] ?? ''), url('skills') . '#skill-' . (int) $row['id'], (string) $row['category'], $term, (string) $row['name']);
        }

        usort($results, static function (array $a, array $b) use ($typeOrder): int {
            return [$b['score'], $typeOrder[$a['type']] ?? 99, $a['title']] <=> [$a['score'], $typeOrder[$b['type']] ?? 99, $b['title']];
        });

        return array_slice($results, 0, max(1, $limit));
    }

    /**
     * @return array{type: string, title: string, excerpt: string, url: string, meta: string, score: int}
     */
    private static function makeResult(string $type, string $title, string $source, string $url, string $meta, string $term, string $titleHaystack): array
    {
        $score = 10;
        $lowerTitle = mb_strtolower($title);
        $lowerTerm = mb_strtolower($term);
        if ($lowerTitle === $lowerTerm) {
            $score = 100;
        } elseif (str_starts_with($lowerTitle, $lowerTerm)) {
            $score = 80;
        } elseif (str_contains($lowerTitle, $lowerTerm)) {
            $score = 65;
        } elseif (str_contains(mb_strtolower($titleHaystack), $lowerTerm)) {
            $score = 45;
        }

        $plain = Markdown::plainText($source);
        $snippet = self::snippet($plain, $term, 165);
        return [
            'type' => $type,
            'title' => $title,
            'excerpt' => $snippet,
            'url' => $url,
            'meta' => $meta,
            'score' => $score,
        ];
    }

    private static function snippet(string $text, string $term, int $length): string
    {
        if ($text === '') {
            return '';
        }
        $pos = mb_stripos($text, $term);
        if ($pos === false || mb_strlen($text) <= $length) {
            $cut = mb_substr($text, 0, $length);
            return mb_strlen($text) > $length ? rtrim($cut) . '…' : $cut;
        }
        $start = max(0, $pos - 55);
        $cut = mb_substr($text, $start, $length);
        return ($start > 0 ? '…' : '') . trim($cut) . ($start + $length < mb_strlen($text) ? '…' : '');
    }
}
