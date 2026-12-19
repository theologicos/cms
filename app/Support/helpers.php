<?php

declare(strict_types=1);

use App\Core\Auth;
use App\Core\Config;
use App\Core\Csrf;
use App\Core\Session;
use App\Models\Setting;
use App\Services\Markdown;

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function config(string $key, mixed $default = null): mixed
{
    return Config::get($key, $default);
}

function url(string $path = ''): string
{
    $base = rtrim((string) Config::get('app.url', ''), '/');
    if ($path === '') {
        return $base === '' ? '' : $base . '/';
    }
    if (preg_match('#^https?://#i', $path) || str_starts_with($path, 'mailto:') || str_starts_with($path, '#')) {
        return $path;
    }
    return $base . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    return url($path);
}

function current_path(): string
{
    $uri = (string) ($_SERVER['REQUEST_URI'] ?? '/');
    $path = parse_url($uri, PHP_URL_PATH);
    if (!is_string($path) || $path === '') {
        $path = '/';
    }
    $scriptName = (string) ($_SERVER['SCRIPT_NAME'] ?? '');
    $base = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
    if ($base !== '' && $base !== '.' && str_starts_with($path, $base)) {
        $path = substr($path, strlen($base));
    }
    $path = '/' . trim($path, '/');
    return $path === '/' ? '/' : rtrim($path, '/');
}

function is_current(string $path, bool $exact = false): bool
{
    $current = current_path();
    $target = '/' . trim($path, '/');
    if ($target === '/') {
        return $current === '/';
    }
    return $exact ? $current === $target : ($current === $target || str_starts_with($current, $target . '/'));
}

function setting(string $key, mixed $default = null): mixed
{
    try {
        return Setting::get($key, $default);
    } catch (\Throwable) {
        return $default;
    }
}

function csrf_token(): string
{
    return Csrf::token();
}

function csrf_field(): string
{
    return Csrf::field();
}

function markdown(string $text): string
{
    return Markdown::render($text);
}

/**
 * @return array{html: string, toc: array<int, array{id: string, text: string, level: int}>}
 */
function markdown_with_toc(string $text): array
{
    return Markdown::renderWithToc($text);
}

function excerpt(string $text, int $length = 160): string
{
    $plain = Markdown::plainText($text);
    if (mb_strlen($plain) <= $length) {
        return $plain;
    }
    return rtrim(mb_substr($plain, 0, $length - 1)) . '…';
}

function reading_minutes(string $markdown): int
{
    $words = str_word_count(Markdown::plainText($markdown));
    return max(1, (int) ceil($words / 200));
}

function format_date(?string $date, string $format = 'M j, Y'): string
{
    if ($date === null || $date === '') {
        return '';
    }
    try {
        return (new DateTimeImmutable($date))->format($format);
    } catch (\Throwable) {
        return $date;
    }
}

function date_range(?string $start, ?string $end, bool $current = false): string
{
    $startLabel = $start ? format_date($start, 'F Y') : '';
    $endLabel = $current ? 'Present' : ($end ? format_date($end, 'F Y') : '');
    if ($startLabel !== '' && $endLabel !== '') {
        return $startLabel . ' — ' . $endLabel;
    }
    return $startLabel !== '' ? $startLabel : $endLabel;
}

function slugify(string $text): string
{
    $text = trim($text);
    if (function_exists('iconv')) {
        $converted = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);
        if (is_string($converted) && $converted !== '') {
            $text = $converted;
        }
    }
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';
    $text = trim($text, '-');
    return $text !== '' ? $text : 'item';
}

function auth_user(): ?array
{
    return Auth::user();
}

function old(string $key, mixed $default = ''): mixed
{
    $old = Session::get('_old_input', []);
    if (is_array($old) && array_key_exists($key, $old)) {
        return $old[$key];
    }
    return $default;
}

function selected(mixed $value, mixed $current): string
{
    return (string) $value === (string) $current ? ' selected' : '';
}

function checked(mixed $value, mixed $current): string
{
    return (string) $value === (string) $current ? ' checked' : '';
}

function format_bytes(int $bytes): string
{
    if ($bytes < 1024) {
        return $bytes . ' B';
    }
    if ($bytes < 1024 * 1024) {
        return round($bytes / 1024, 1) . ' KB';
    }
    return round($bytes / (1024 * 1024), 2) . ' MB';
}

function is_external_url(string $url): bool
{
    return (bool) preg_match('#^https?://#i', $url);
}

/**
 * Decode a JSON list field (links, technologies, gallery) into an array.
 *
 * @return array<int, mixed>
 */
function decode_list(?string $json): array
{
    if ($json === null || trim($json) === '') {
        return [];
    }
    $decoded = json_decode($json, true);
    return is_array($decoded) ? $decoded : [];
}

/** @return array<int, string> */
function decode_string_list(?string $json): array
{
    $items = decode_list($json);
    $result = [];
    foreach ($items as $item) {
        if (is_scalar($item) && trim((string) $item) !== '') {
            $result[] = trim((string) $item);
        }
    }
    return $result;
}

/** @return array<int, array{label: string, url: string}> */
function decode_links(?string $json): array
{
    $items = decode_list($json);
    $result = [];
    foreach ($items as $item) {
        if (is_array($item) && isset($item['url']) && trim((string) $item['url']) !== '') {
            $result[] = [
                'label' => trim((string) ($item['label'] ?? '')) ?: (string) $item['url'],
                'url' => trim((string) $item['url']),
            ];
        }
    }
    return $result;
}

function media_url(?string $path): string
{
    $path = trim((string) $path);
    if ($path === '') {
        return '';
    }
    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }
    return asset(ltrim($path, '/'));
}

function status_label(string $status): string
{
    return $status === 'published' ? 'Published' : 'Draft';
}

function preview_url(string $type, array $item): string
{
    $slug = (string) ($item['slug'] ?? '');
    $query = '?preview=1';
    return match ($type) {
        'project' => url('projects/' . rawurlencode($slug)) . $query,
        'article' => url('writing/' . rawurlencode($slug)) . $query,
        'page' => match ($slug) {
            'home' => url('') . $query,
            'about' => url('about') . $query,
            default => url('pages/' . rawurlencode($slug)) . $query,
        },
        default => url('admin'),
    };
}
