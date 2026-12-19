<?php

declare(strict_types=1);

namespace App\Controllers\Front;

use App\Core\HttpException;
use App\Core\Request;
use App\Core\Response;
use App\Models\Article;
use App\Models\Category;
use App\Models\Project;
use App\Models\Tag;

final class CategoryController extends FrontController
{
    public function show(Request $request, string $slug = ''): Response|string
    {
        $category = Category::findBySlug($slug);
        if ($category === null) {
            throw new HttpException(404, 'Category not found.');
        }

        $projects = [];
        $articles = [];
        if ($category['type'] !== 'article') {
            $projects = Project::published(['category' => $category['slug']]);
        }
        if ($category['type'] !== 'project') {
            $articles = Article::published(['category' => $category['slug']]);
        }

        return $this->render('tags/category', [
            'category' => $category,
            'projects' => $projects,
            'articles' => $articles,
            'tags' => Tag::publishedWithCounts(),
        ], [
            'title' => $category['name'] . ' — ' . setting('site_title', 'theologicos'),
            'metaDescription' => (string) ($category['description'] ?: 'Content in ' . $category['name'] . '.'),
            'breadcrumbs' => [
                ['label' => 'categories', 'url' => url('projects')],
                ['label' => (string) $category['slug'], 'url' => url('categories/' . $category['slug'])],
            ],
            'pageClass' => 'page-list',
        ]);
    }
}
