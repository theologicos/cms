<?php

declare(strict_types=1);

namespace App\Controllers\Api;

use App\Core\Config;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;
use App\Models\Article;
use App\Models\Category;
use App\Models\Project;
use App\Models\Tag;

/**
 * Basic JSON API (v1).
 *
 * GET endpoints are public and only return published content.
 * POST endpoints require the API token from API_TOKEN in .env.
 */
final class V1Controller extends ApiController
{
    public function health(Request $request): Response
    {
        return $this->ok([
            'status' => 'ok',
            'name' => (string) Config::get('app.name', 'portfolio'),
            'version' => '1.0',
            'time' => date('c'),
        ]);
    }

    public function projects(Request $request): Response
    {
        $limit = $this->limit($request);
        $filters = array_filter([
            'category' => trim((string) $request->query('category', '')),
            'tag' => trim((string) $request->query('tag', '')),
        ], static fn (string $value): bool => $value !== '');

        $projects = array_slice(Project::published($filters), 0, $limit);

        return $this->ok([
            'count' => count($projects),
            'projects' => array_map(fn (array $row): array => $this->projectSummary($row), $projects),
        ]);
    }

    public function project(Request $request, string $slug = ''): Response
    {
        $project = Project::findPublishedBySlug($slug);
        if ($project === null) {
            return $this->error('Project not found.', 404);
        }
        $project = Tag::attach([$project], 'project')[0];

        return $this->ok(['project' => $this->projectDetail($project)]);
    }

    public function articles(Request $request): Response
    {
        $limit = $this->limit($request);
        $filters = array_filter([
            'category' => trim((string) $request->query('category', '')),
            'tag' => trim((string) $request->query('tag', '')),
        ], static fn (string $value): bool => $value !== '');

        $articles = array_slice(Article::published($filters), 0, $limit);

        return $this->ok([
            'count' => count($articles),
            'articles' => array_map(fn (array $row): array => $this->articleSummary($row), $articles),
        ]);
    }

    public function article(Request $request, string $slug = ''): Response
    {
        $article = Article::findPublishedBySlug($slug);
        if ($article === null) {
            return $this->error('Article not found.', 404);
        }
        $article = Tag::attach([$article], 'article')[0];

        return $this->ok(['article' => $this->articleDetail($article)]);
    }

    /**
     * Create an article. Defaults to a draft; send "publish_status": "published"
     * to publish immediately. Accepts JSON or form-encoded bodies.
     */
    public function createArticle(Request $request): Response
    {
        $authError = $this->requireToken($request);
        if ($authError !== null) {
            return $authError;
        }

        $title = $request->string('title');
        $rawContent = $request->post('content', '');
        $content = is_scalar($rawContent) ? (string) $rawContent : '';
        $summary = $request->string('summary');
        $slug = strtolower($request->string('slug'));
        $publishStatus = $request->string('publish_status', 'draft');
        $categoryId = $request->string('category_id');
        $publishedAt = $request->string('published_at');
        $tags = $request->post('tags', []);
        if (is_string($tags)) {
            $tags = explode(',', $tags);
        }
        if (!is_array($tags)) {
            $tags = [];
        }

        $v = new Validator([
            'title' => $title,
            'content' => $content,
            'slug' => $slug,
            'publish_status' => $publishStatus,
            'category_id' => $categoryId,
            'published_at' => $publishedAt,
        ]);
        $v->required('title', 'Title')->max('title', 200, 'Title')
            ->required('content', 'Content')
            ->in('publish_status', ['draft', 'published'], 'Publish status')
            ->integer('category_id', 'Category');

        if ($slug !== '') {
            $v->slug('slug', 'Slug');
            if (Article::slugExists($slug)) {
                $v->addError('slug', 'That slug is already in use.');
            }
        }
        if ($categoryId !== '' && Category::find((int) $categoryId) === null) {
            $v->addError('category_id', 'The selected category does not exist.');
        }

        $publishedAtSql = null;
        if ($publishedAt !== '') {
            $timestamp = strtotime($publishedAt);
            if ($timestamp === false) {
                $v->addError('published_at', 'Published at must be a valid date/time.');
            } else {
                $publishedAtSql = date('Y-m-d H:i:s', $timestamp);
            }
        }

        if ($v->fails()) {
            return $this->error('Validation failed.', 422, ['errors' => $v->errors()]);
        }

        $tagIds = [];
        foreach ($tags as $tag) {
            if (!is_scalar($tag)) {
                continue;
            }
            $name = trim((string) $tag);
            if ($name !== '') {
                $tagIds[] = Tag::findOrCreate(mb_substr($name, 0, 120));
            }
        }

        $finalSlug = $slug !== '' ? $slug : Article::uniqueSlug($title);
        if ($publishStatus === 'published' && $publishedAtSql === null) {
            $publishedAtSql = date('Y-m-d H:i:s');
        }

        $articleId = Database::insert('articles', [
            'title' => $title,
            'slug' => $finalSlug,
            'summary' => $summary !== '' ? $summary : null,
            'content' => $content,
            'category_id' => $categoryId !== '' ? (int) $categoryId : null,
            'publish_status' => $publishStatus,
            'featured' => 0,
            'published_at' => $publishedAtSql,
        ]);

        Tag::sync('article', $articleId, array_values(array_unique($tagIds)));

        $article = Article::findBySlug($finalSlug);
        if ($article === null) {
            return $this->error('Article was created but could not be loaded.', 500, ['id' => $articleId]);
        }
        $article = Tag::attach([$article], 'article')[0];

        return $this->ok(['article' => $this->articleDetail($article)], 201);
    }
}
