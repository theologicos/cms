<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Flash;
use App\Core\HttpException;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\Validator;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Services\UploadService;

final class ArticleController extends AdminController
{
    public function index(Request $request): Response|string
    {
        return $this->view('articles/index', [
            'articles' => Article::allWithMeta(),
        ], [], 'Writing');
    }

    public function create(Request $request): Response|string
    {
        return $this->view('articles/form', [
            'article' => null,
            'categories' => array_values(array_filter(Category::forType('article'), static fn (array $c): bool => in_array($c['type'], ['article', 'general'], true))),
            'allTags' => Tag::all(),
            'selectedTagIds' => [],
        ], $this->takeErrors(), 'New article');
    }

    public function store(Request $request): Response
    {
        return $this->save($request, null);
    }

    public function edit(Request $request, string $id = ''): Response|string
    {
        $article = Article::findWithMeta((int) $id);
        if ($article === null) {
            throw new HttpException(404, 'Article not found.');
        }
        return $this->view('articles/form', [
            'article' => $article,
            'categories' => array_values(array_filter(Category::forType('article'), static fn (array $c): bool => in_array($c['type'], ['article', 'general'], true))),
            'allTags' => Tag::all(),
            'selectedTagIds' => Tag::idsFor('article', (int) $article['id']),
        ], $this->takeErrors(), 'Edit article');
    }

    public function update(Request $request, string $id = ''): Response
    {
        return $this->save($request, (int) $id);
    }

    private function save(Request $request, ?int $id): Response
    {
        $existing = $id !== null ? Article::find($id) : null;
        $tagIds = $request->post('tag_ids', []);
        $tagIds = is_array($tagIds) ? array_values(array_filter($tagIds, 'is_scalar')) : [];

        $input = [
            'title' => $request->string('title'),
            'slug' => strtolower($request->string('slug')),
            'summary' => $request->string('summary'),
            'content' => $request->string('content'),
            'category_id' => $request->string('category_id'),
            'publish_status' => $request->string('publish_status', 'draft'),
            'featured' => $this->bool($request->post('featured')),
            'published_at' => $request->string('published_at'),
            'tag_ids' => $tagIds,
            'new_tags' => $request->string('new_tags'),
        ];

        $v = new Validator($input);
        $v->required('title', 'Title')->max('title', 200, 'Title')
            ->required('content', 'Content')
            ->in('publish_status', ['draft', 'published'], 'Status')
            ->integer('category_id', 'Category');
        if ($input['slug'] !== '') {
            $v->slug('slug', 'Slug');
            if (Article::slugExists($input['slug'], $id)) {
                $v->addError('slug', 'That slug is already in use.');
            }
        }
        if ($input['category_id'] !== '' && Category::find((int) $input['category_id']) === null) {
            $v->addError('category_id', 'The selected category does not exist.');
        }
        if ($v->fails()) {
            return $this->failBack($id ? 'admin/articles/' . $id . '/edit' : 'admin/articles/create', $v->errors(), $input);
        }

        $cover = (string) ($existing['cover_image'] ?? '');
        if ($request->hasFile('cover_image')) {
            try {
                $media = UploadService::store((array) $request->file('cover_image'), Auth::id(), $input['title'] . ' cover');
                $cover = (string) $media['path'];
            } catch (\RuntimeException $e) {
                return $this->failBack($id ? 'admin/articles/' . $id . '/edit' : 'admin/articles/create', ['cover_image' => $e->getMessage()], $input);
            }
        }
        if ($request->string('remove_cover') === '1') {
            $cover = '';
        }

        $publishedAt = $this->nowOrPublished($input['published_at']);
        if ($input['publish_status'] === 'published' && $publishedAt === null) {
            $publishedAt = (string) ($existing['published_at'] ?? date('Y-m-d H:i:s'));
        }

        $slug = $input['slug'] !== '' ? $input['slug'] : Article::uniqueSlug($input['title'], $id);
        $data = [
            'title' => $input['title'],
            'slug' => $slug,
            'summary' => $input['summary'] !== '' ? $input['summary'] : null,
            'content' => $input['content'],
            'category_id' => $input['category_id'] !== '' ? (int) $input['category_id'] : null,
            'cover_image' => $cover !== '' ? $cover : null,
            'publish_status' => $input['publish_status'],
            'featured' => (int) $input['featured'],
            'published_at' => $publishedAt,
        ];

        if ($id !== null) {
            Database::update('articles', $data, 'id = :id', ['id' => $id]);
            $articleId = $id;
            $message = 'Article updated.';
        } else {
            $articleId = Database::insert('articles', $data);
            $message = 'Article created.';
        }

        Tag::sync('article', $articleId, Tag::resolveIds($tagIds, $input['new_tags']));
        Session::remove('_old_input');
        Flash::success($message);
        return $this->redirect('admin/articles/' . $articleId . '/edit');
    }

    public function destroy(Request $request, string $id = ''): Response
    {
        $article = Article::findOrFail((int) $id);
        Tag::sync('article', (int) $article['id'], []);
        Article::deleteById((int) $article['id']);
        Flash::success('Article deleted.');
        return $this->redirect('admin/articles');
    }
}
