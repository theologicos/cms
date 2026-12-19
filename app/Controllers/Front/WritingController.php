<?php

declare(strict_types=1);

namespace App\Controllers\Front;

use App\Core\Request;
use App\Core\Response;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;

final class WritingController extends FrontController
{
    public function index(Request $request): Response|string
    {
        $category = trim((string) $request->query('category', ''));
        $tag = trim((string) $request->query('tag', ''));
        $filters = array_filter(['category' => $category, 'tag' => $tag]);
        $articles = Article::published($filters);

        $categories = array_values(array_filter(
            Category::forType('article'),
            static fn (array $c): bool => in_array($c['type'], ['article', 'general'], true)
        ));
        $activeTag = $tag !== '' ? Tag::findBySlug($tag) : null;

        return $this->render('writing/index', [
            'articles' => $articles,
            'categories' => $categories,
            'tags' => Tag::publishedWithCounts(),
            'activeCategory' => $category,
            'activeTag' => $tag,
            'activeTagName' => $activeTag['name'] ?? $tag,
        ], [
            'title' => 'Writing — ' . setting('site_title', 'theologicos'),
            'metaDescription' => 'Notes and essays on computer science, knowledge management, Linux and Catholic doctrine.',
            'breadcrumbs' => [['label' => 'writing', 'url' => url('writing')]],
            'pageClass' => 'page-list',
        ]);
    }

    public function show(Request $request, string $slug = ''): Response|string
    {
        $preview = $this->isPreview($request);
        $article = Article::findBySlug($slug);
        $article = $this->abortIfNotPublished($article, $preview);
        $content = $this->content((string) $article['content'], $preview && $article['publish_status'] !== 'published');
        $related = Article::related($article, 4);

        $breadcrumbs = [
            ['label' => 'writing', 'url' => url('writing')],
            ['label' => (string) $article['slug'], 'url' => url('writing/' . $article['slug'])],
        ];

        return $this->render('writing/show', [
            'article' => $article,
            'articleHtml' => $content['html'],
            'tags' => Tag::forContent('article', (int) $article['id']),
        ], [
            'title' => (string) $article['title'] . ' — Writing — ' . setting('site_title', 'theologicos'),
            'metaDescription' => excerpt((string) ($article['summary'] ?? $article['content']), 155),
            'toc' => $content['toc'],
            'related' => $related,
            'relatedTitle' => 'More writing',
            'readingTime' => $this->readingTime((string) $article['content']),
            'breadcrumbs' => $breadcrumbs,
            'pageClass' => 'page-detail',
        ]);
    }
}
