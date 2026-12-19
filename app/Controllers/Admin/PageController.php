<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Database;
use App\Core\Flash;
use App\Core\HttpException;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\Validator;
use App\Models\Page;

final class PageController extends AdminController
{
    public function index(Request $request): Response|string
    {
        return $this->view('pages/index', [
            'pages' => Page::allOrdered(),
        ], [], 'Pages');
    }

    public function create(Request $request): Response|string
    {
        return $this->view('pages/form', [
            'page' => null,
        ], $this->takeErrors(), 'New page');
    }

    public function store(Request $request): Response
    {
        return $this->save($request, null);
    }

    public function edit(Request $request, string $id = ''): Response|string
    {
        $page = Page::findOrFail((int) $id);
        return $this->view('pages/form', [
            'page' => $page,
        ], $this->takeErrors(), 'Edit page');
    }

    public function update(Request $request, string $id = ''): Response
    {
        return $this->save($request, (int) $id);
    }

    private function save(Request $request, ?int $id): Response
    {
        $input = [
            'title' => $request->string('title'),
            'slug' => strtolower($request->string('slug')),
            'excerpt' => $request->string('excerpt'),
            'content' => $request->string('content'),
            'publish_status' => $request->string('publish_status', 'draft'),
            'meta_title' => $request->string('meta_title'),
            'meta_description' => $request->string('meta_description'),
            'sort_order' => $request->string('sort_order', '0'),
            'published_at' => $request->string('published_at'),
        ];

        $v = new Validator($input);
        $v->required('title', 'Title')->max('title', 200, 'Title')
            ->required('content', 'Content')
            ->in('publish_status', ['draft', 'published'], 'Status')
            ->integer('sort_order', 'Sort order');

        if ($input['slug'] !== '') {
            $v->slug('slug', 'Slug');
            if (Page::slugExists($input['slug'], $id)) {
                $v->addError('slug', 'That slug is already in use.');
            }
        }
        if ($v->fails()) {
            return $this->failBack($id ? 'admin/pages/' . $id . '/edit' : 'admin/pages/create', $v->errors(), $input);
        }

        $slug = $input['slug'] !== '' ? $input['slug'] : Page::uniqueSlug($input['title'], $id);
        $publishedAt = $this->nowOrPublished($input['published_at']);
        if ($input['publish_status'] === 'published' && $publishedAt === null) {
            $publishedAt = date('Y-m-d H:i:s');
        }

        $data = [
            'title' => $input['title'],
            'slug' => $slug,
            'excerpt' => $input['excerpt'] !== '' ? $input['excerpt'] : null,
            'content' => $input['content'],
            'publish_status' => $input['publish_status'],
            'meta_title' => $input['meta_title'] !== '' ? $input['meta_title'] : null,
            'meta_description' => $input['meta_description'] !== '' ? $input['meta_description'] : null,
            'sort_order' => (int) $input['sort_order'],
            'published_at' => $publishedAt,
        ];

        Session::remove('_old_input');
        if ($id !== null) {
            Database::update('pages', $data, 'id = :id', ['id' => $id]);
            Flash::success('Page updated.');
            return $this->redirect('admin/pages/' . $id . '/edit');
        }

        $newId = Database::insert('pages', $data);
        Flash::success('Page created.');
        return $this->redirect('admin/pages/' . $newId . '/edit');
    }

    public function destroy(Request $request, string $id = ''): Response
    {
        $page = Page::findOrFail((int) $id);
        if (in_array($page['slug'], ['home', 'about'], true)) {
            Flash::error('The built-in home and about pages cannot be deleted, but their content can be edited.');
            return $this->redirect('admin/pages');
        }
        Page::deleteById((int) $id);
        Flash::success('Page deleted.');
        return $this->redirect('admin/pages');
    }
}
