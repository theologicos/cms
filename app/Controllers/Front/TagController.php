<?php

declare(strict_types=1);

namespace App\Controllers\Front;

use App\Core\HttpException;
use App\Core\Request;
use App\Core\Response;
use App\Models\Article;
use App\Models\Project;
use App\Models\Tag;

final class TagController extends FrontController
{
    public function index(Request $request): Response|string
    {
        return $this->render('tags/index', [
            'tags' => Tag::publishedWithCounts(),
        ], [
            'title' => 'Tags — ' . setting('site_title', 'theologicos'),
            'metaDescription' => 'Browse projects and writing by topic.',
            'breadcrumbs' => [['label' => 'tags', 'url' => url('tags')]],
            'pageClass' => 'page-list',
        ]);
    }

    public function show(Request $request, string $slug = ''): Response|string
    {
        $tag = Tag::findBySlug($slug);
        if ($tag === null) {
            throw new HttpException(404, 'Tag not found.');
        }

        return $this->render('tags/show', [
            'tag' => $tag,
            'projects' => Project::published(['tag' => $tag['slug']]),
            'articles' => Article::published(['tag' => $tag['slug']]),
        ], [
            'title' => '#' . $tag['name'] . ' — ' . setting('site_title', 'theologicos'),
            'metaDescription' => 'Content tagged “' . $tag['name'] . '”.',
            'breadcrumbs' => [
                ['label' => 'tags', 'url' => url('tags')],
                ['label' => (string) $tag['slug'], 'url' => url('tags/' . $tag['slug'])],
            ],
            'pageClass' => 'page-list',
        ]);
    }
}
