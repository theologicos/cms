<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Database;
use App\Core\Flash;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\Validator;
use App\Models\Tag;

final class TagController extends AdminController
{
    public function index(Request $request): Response|string
    {
        return $this->view('tags/index', [
            'tags' => Tag::allWithCounts(),
        ], [], 'Tags');
    }

    public function create(Request $request): Response|string
    {
        return $this->view('tags/form', [
            'tag' => null,
        ], $this->takeErrors(), 'New tag');
    }

    public function store(Request $request): Response
    {
        return $this->save($request, null);
    }

    public function edit(Request $request, string $id = ''): Response|string
    {
        return $this->view('tags/form', [
            'tag' => Tag::findOrFail((int) $id),
        ], $this->takeErrors(), 'Edit tag');
    }

    public function update(Request $request, string $id = ''): Response
    {
        return $this->save($request, (int) $id);
    }

    private function save(Request $request, ?int $id): Response
    {
        $input = [
            'name' => $request->string('name'),
            'slug' => strtolower($request->string('slug')),
        ];

        $v = new Validator($input);
        $v->required('name', 'Name')->max('name', 120, 'Name');
        if ($input['slug'] !== '') {
            $v->slug('slug', 'Slug');
            if (Tag::slugExists($input['slug'], $id)) {
                $v->addError('slug', 'That slug is already in use.');
            }
        }
        if ($v->fails()) {
            return $this->failBack($id ? 'admin/tags/' . $id . '/edit' : 'admin/tags/create', $v->errors(), $input);
        }

        $slug = $input['slug'] !== '' ? $input['slug'] : Tag::uniqueSlug($input['name'], $id);
        $data = ['name' => $input['name'], 'slug' => $slug];

        Session::remove('_old_input');
        if ($id !== null) {
            Database::update('tags', $data, 'id = :id', ['id' => $id]);
            Flash::success('Tag updated.');
            return $this->redirect('admin/tags/' . $id . '/edit');
        }
        $newId = Database::insert('tags', $data);
        Flash::success('Tag created.');
        return $this->redirect('admin/tags/' . $newId . '/edit');
    }

    public function destroy(Request $request, string $id = ''): Response
    {
        Tag::findOrFail((int) $id);
        Tag::deleteById((int) $id);
        Flash::success('Tag deleted.');
        return $this->redirect('admin/tags');
    }
}
