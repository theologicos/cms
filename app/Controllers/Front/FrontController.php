<?php

declare(strict_types=1);

namespace App\Controllers\Front;

use App\Core\Auth;
use App\Core\HttpException;
use App\Core\Request;
use App\Core\View;
use App\Services\Markdown;
use App\Services\NavigationService;

abstract class FrontController
{
    /**
     * @param array<string, mixed> $data
     * @param array<string, mixed> $layout
     */
    protected function render(string $view, array $data = [], array $layout = []): string
    {
        $content = View::render('public/' . $view, $data);
        $nav = NavigationService::explorer();
        $settings = NavigationService::settings();

        $payload = array_merge([
            'title' => $settings['site_title'] ?? config('app.name', 'Portfolio'),
            'metaDescription' => '',
            'explorer' => $nav['items'],
            'settings' => $settings,
            'socialLinks' => NavigationService::socialLinks(),
            'toc' => [],
            'related' => [],
            'relatedTitle' => 'Related',
            'backlinks' => [],
            'breadcrumbs' => [],
            'readingTime' => 0,
            'pageClass' => '',
            'noIndex' => false,
        ], $layout);

        $payload['content'] = $content;
        return View::render('layouts/public', $payload);
    }

    /** True when a signed-in editor is previewing unpublished content. */
    protected function isPreview(Request $request): bool
    {
        return $request->query('preview') === '1' && Auth::check();
    }

    /**
     * Render markdown for an editor page, adding a preview banner.
     *
     * @return array{html: string, toc: array<int, array{id: string, text: string, level: int}>}
     */
    protected function content(string $markdown, bool $isPreview = false): array
    {
        $result = markdown_with_toc($markdown);
        if ($isPreview) {
            $banner = '<div class="preview-banner"><strong>Preview</strong> — this content is not published and is only visible to signed-in editors. '
                . '<a href="' . e(url('admin')) . '">Back to dashboard</a></div>';
            $result['html'] = $banner . $result['html'];
        }
        return $result;
    }

    protected function readingTime(string $markdown): int
    {
        $words = str_word_count(Markdown::plainText($markdown));
        return max(1, (int) ceil($words / 200));
    }

    protected function abortIfNotPublished(?array $item, bool $preview, string $message = 'Page not found.'): array
    {
        if ($item === null) {
            throw new HttpException(404, $message);
        }
        if (($item['publish_status'] ?? 'draft') !== 'published' && !$preview) {
            throw new HttpException(404, $message);
        }
        return $item;
    }
}
