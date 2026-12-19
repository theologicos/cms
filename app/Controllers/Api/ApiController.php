<?php

declare(strict_types=1);

namespace App\Controllers\Api;

use App\Core\Config;
use App\Core\Request;
use App\Core\Response;

/**
 * Small base controller for the JSON API.
 *
 * Reads are public (published content only). Writes require the API token
 * configured through API_TOKEN in .env.
 */
abstract class ApiController
{
    /** @param array<string, mixed> $payload */
    protected function ok(array $payload, int $status = 200): Response
    {
        return Response::json($payload, $status);
    }

    /** @param array<string, mixed> $extra */
    protected function error(string $message, int $status, array $extra = []): Response
    {
        return Response::json(array_merge(['error' => $message], $extra), $status);
    }

    /**
     * Validate the bearer token (or X-API-Key) for write requests.
     * Returns an error response when access should be denied.
     */
    protected function requireToken(Request $request): ?Response
    {
        $configured = trim((string) Config::get('api.token', ''));
        if ($configured === '') {
            return $this->error('API write access is disabled. Set API_TOKEN in the .env file.', 503);
        }

        $provided = $this->bearerToken($request);

        if ($provided === '' || !hash_equals($configured, $provided)) {
            return $this->error(
                'A valid API token is required. Send "Authorization: Bearer <token>" or "X-API-Key: <token>".',
                401
            );
        }

        return null;
    }

    private function bearerToken(Request $request): string
    {
        $header = trim($request->header('Authorization'));
        if (preg_match('/^Bearer\s+(.+)$/i', $header, $matches) === 1) {
            return trim($matches[1]);
        }

        $key = trim($request->header('X-API-Key'));
        if ($key !== '') {
            return $key;
        }

        // Some Apache/FastCGI setups only expose the header via this key.
        $redirect = trim((string) ($_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? ''));
        if (preg_match('/^Bearer\s+(.+)$/i', $redirect, $matches) === 1) {
            return trim($matches[1]);
        }

        return '';
    }

    protected function limit(Request $request, int $default = 20, int $max = 50): int
    {
        $limit = (int) $request->query('limit', $default);
        return max(1, min($max, $limit > 0 ? $limit : $default));
    }

    /**
     * @param array<string, mixed> $row
     * @return array{name: string, slug: string}|null
     */
    protected function category(array $row): ?array
    {
        if (empty($row['category_name']) || empty($row['category_slug'])) {
            return null;
        }
        return [
            'name' => (string) $row['category_name'],
            'slug' => (string) $row['category_slug'],
        ];
    }

    /**
     * @param array<string, mixed> $row
     * @return array<int, array{name: string, slug: string}>
     */
    protected function tagList(array $row): array
    {
        return array_map(
            static fn (array $tag): array => [
                'name' => (string) $tag['name'],
                'slug' => (string) $tag['slug'],
            ],
            $row['tags'] ?? []
        );
    }

    /**
     * @param array<string, mixed> $row
     * @return array<string, mixed>
     */
    protected function projectSummary(array $row): array
    {
        return [
            'id' => (int) $row['id'],
            'title' => (string) $row['title'],
            'slug' => (string) $row['slug'],
            'short_description' => $row['short_description'] !== null ? (string) $row['short_description'] : null,
            'category' => $this->category($row),
            'project_status' => $row['project_status'] !== null ? (string) $row['project_status'] : null,
            'technologies' => decode_string_list($row['technologies'] ?? null),
            'featured' => (bool) (int) $row['featured'],
            'project_date' => $row['project_date'] !== null ? (string) $row['project_date'] : null,
            'published_at' => $row['published_at'] !== null ? (string) $row['published_at'] : null,
            'repo_url' => $row['repo_url'] !== null ? (string) $row['repo_url'] : null,
            'live_url' => $row['live_url'] !== null ? (string) $row['live_url'] : null,
            'cover_image' => !empty($row['cover_image']) ? media_url((string) $row['cover_image']) : null,
            'tags' => $this->tagList($row),
            'url' => url('projects/' . rawurlencode((string) $row['slug'])),
        ];
    }

    /**
     * @param array<string, mixed> $row
     * @return array<string, mixed>
     */
    protected function projectDetail(array $row): array
    {
        $data = $this->projectSummary($row);
        $markdown = (string) ($row['description'] ?? '');
        $rendered = markdown_with_toc($markdown);

        $data['description'] = $markdown;
        $data['description_html'] = $rendered['html'];
        $data['reading_time'] = reading_minutes($markdown);
        $data['gallery'] = array_map(
            static fn (string $path): string => media_url($path),
            array_values(array_filter(decode_string_list($row['gallery'] ?? null)))
        );

        return $data;
    }

    /**
     * @param array<string, mixed> $row
     * @return array<string, mixed>
     */
    protected function articleSummary(array $row): array
    {
        return [
            'id' => (int) $row['id'],
            'title' => (string) $row['title'],
            'slug' => (string) $row['slug'],
            'summary' => $row['summary'] !== null ? (string) $row['summary'] : null,
            'category' => $this->category($row),
            'featured' => (bool) (int) $row['featured'],
            'published_at' => $row['published_at'] !== null ? (string) $row['published_at'] : null,
            'reading_time' => reading_minutes((string) ($row['content'] ?? '')),
            'tags' => $this->tagList($row),
            'url' => url('writing/' . rawurlencode((string) $row['slug'])),
        ];
    }

    /**
     * @param array<string, mixed> $row
     * @return array<string, mixed>
     */
    protected function articleDetail(array $row): array
    {
        $data = $this->articleSummary($row);
        $markdown = (string) ($row['content'] ?? '');
        $rendered = markdown_with_toc($markdown);

        $data['content'] = $markdown;
        $data['content_html'] = $rendered['html'];
        $data['toc'] = $rendered['toc'];

        return $data;
    }
}
