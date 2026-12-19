<?php

declare(strict_types=1);

namespace App\Controllers\Front;

use App\Core\HttpException;
use App\Core\Request;
use App\Core\Response;
use App\Models\Page;
use App\Models\Tag;

final class PageController extends FrontController
{
    public function about(Request $request): Response|string
    {
        return $this->showSlug($request, 'about');
    }

    public function show(Request $request, string $slug = ''): Response|string
    {
        return $this->showSlug($request, $slug);
    }

    private function showSlug(Request $request, string $slug): Response|string
    {
        $preview = $this->isPreview($request);
        $page = Page::findBySlug($slug);
        $page = $this->abortIfNotPublished($page, $preview);
        $content = $this->content((string) $page['content'], $preview && $page['publish_status'] !== 'published');

        $backlinks = [];
        if ($slug === 'about') {
            $backlinks = [
                ['label' => 'Experience', 'url' => url('experience'), 'note' => 'Where I have worked and what I built.'],
                ['label' => 'Projects', 'url' => url('projects'), 'note' => 'Selected software and infrastructure work.'],
            ];
        }

        $breadcrumbs = $slug === 'about'
            ? [['label' => 'about', 'url' => url('about')]]
            : [['label' => 'pages', 'url' => url('')], ['label' => $slug, 'url' => url('pages/' . $slug)]];

        return $this->render('page', [
            'page' => $page,
            'pageHtml' => $content['html'],
            'tags' => Tag::forContent('page', (int) $page['id']),
        ], [
            'title' => (($page['meta_title'] ?: $page['title']) . ' — ' . setting('site_title', 'theologicos')),
            'metaDescription' => (string) ($page['meta_description'] ?: $page['excerpt']),
            'toc' => $content['toc'],
            'backlinks' => $backlinks,
            'readingTime' => $this->readingTime((string) $page['content']),
            'breadcrumbs' => $breadcrumbs,
            'pageClass' => 'page-doc',
        ]);
    }
}
