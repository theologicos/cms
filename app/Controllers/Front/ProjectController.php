<?php

declare(strict_types=1);

namespace App\Controllers\Front;

use App\Core\Request;
use App\Core\Response;
use App\Models\Category;
use App\Models\Project;
use App\Models\Tag;

final class ProjectController extends FrontController
{
    public function index(Request $request): Response|string
    {
        $category = trim((string) $request->query('category', ''));
        $tag = trim((string) $request->query('tag', ''));
        $filters = array_filter(['category' => $category, 'tag' => $tag]);
        $projects = Project::published($filters);

        $categories = array_values(array_filter(
            Category::forType('project'),
            static fn (array $c): bool => in_array($c['type'], ['project', 'general'], true)
        ));

        $featured = array_slice(array_values(array_filter($projects, static fn (array $p): bool => (int) $p['featured'] === 1)), 0, 1);
        $rest = $projects;
        if ($featured !== []) {
            $rest = array_values(array_filter($projects, static fn (array $p): bool => (int) $p['id'] !== (int) $featured[0]['id']));
        }

        $activeTag = $tag !== '' ? Tag::findBySlug($tag) : null;

        return $this->render('projects/index', [
            'projects' => $projects,
            'featured' => $featured[0] ?? null,
            'rest' => $rest,
            'categories' => $categories,
            'tags' => Tag::publishedWithCounts(),
            'activeCategory' => $category,
            'activeTag' => $tag,
            'activeTagName' => $activeTag['name'] ?? $tag,
        ], [
            'title' => 'Projects — ' . setting('site_title', 'theologicos'),
            'metaDescription' => 'Software, web and infrastructure projects built by Theodore Adanza.',
            'breadcrumbs' => [['label' => 'projects', 'url' => url('projects')]],
            'pageClass' => 'page-list',
        ]);
    }

    public function show(Request $request, string $slug = ''): Response|string
    {
        $preview = $this->isPreview($request);
        $project = Project::findBySlug($slug);
        $project = $this->abortIfNotPublished($project, $preview);
        $content = $this->content((string) ($project['description'] ?? ''), $preview && $project['publish_status'] !== 'published');

        $gallery = array_values(array_filter(decode_string_list($project['gallery'] ?? null)));
        $technologies = decode_string_list($project['technologies'] ?? null);
        $related = Project::related($project, 4);

        $breadcrumbs = [
            ['label' => 'projects', 'url' => url('projects')],
            ['label' => (string) $project['slug'], 'url' => url('projects/' . $project['slug'])],
        ];

        return $this->render('projects/show', [
            'project' => $project,
            'projectHtml' => $content['html'],
            'technologies' => $technologies,
            'gallery' => $gallery,
            'tags' => Tag::forContent('project', (int) $project['id']),
        ], [
            'title' => (string) $project['title'] . ' — Projects — ' . setting('site_title', 'theologicos'),
            'metaDescription' => excerpt((string) ($project['short_description'] ?? ''), 155),
            'toc' => $content['toc'],
            'related' => $related,
            'relatedTitle' => 'More projects',
            'readingTime' => $this->readingTime((string) ($project['description'] ?? '')),
            'breadcrumbs' => $breadcrumbs,
            'pageClass' => 'page-detail',
        ]);
    }
}
