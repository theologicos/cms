<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Database;
use App\Core\Flash;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\Validator;
use App\Models\Category;

final class CategoryController extends AdminController
{
    public function index(Request $request): Response|string
    {
        $categories = Category::allOrdered();
        foreach ($categories as &$category) {
            $category['usage_count'] = Category::usageCount((int) $category['id']);
        }
        unset($category);
        return $this->view('categories/index', [
            'categories' => $categories,
        ], [], 'Categories');
    }

    public function create(Request $request): Response|string
    {
        return $this->view('categories/form', [
            'category' => null,
        ], $this->takeErrors(), 'New category');
    }

    public function store(Request $request): Response
    {
        return $this->save($request, null);
    }

    public function edit(Request $request, string $id = ''): Response|string
    {
        return $this->view('categories/form', [
            'category' => Category::findOrFail((int) $id),
        ], $this->takeErrors(), 'Edit category');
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
            'type' => $request->string('type', 'general'),
            'description' => $request->string('description'),
        ];

        $v = new Validator($input);
        $v->required('name', 'Name')->max('name', 120, 'Name')
            ->in('type', ['general', 'project', 'article'], 'Type');
        if ($input['slug'] !== '') {
            $v->slug('slug', 'Slug');
            if (Category::slugExists($input['slug'], $id)) {
                $v->addError('slug', 'That slug is already in use.');
            }
        }
        if ($v->fails()) {
            return $this->failBack($id ? 'admin/categories/' . $id . '/edit' : 'admin/categories/create', $v->errors(), $input);
        }

        $slug = $input['slug'] !== '' ? $input['slug'] : Category::uniqueSlug($input['name'], $id);
        $data = [
            'name' => $input['name'],
            'slug' => $slug,
            'type' => $input['type'],
            'description' => $input['description'] !== '' ? $input['description'] : null,
        ];

        Session::remove('_old_input');
        if ($id !== null) {
            Database::update('categories', $data, 'id = :id', ['id' => $id]);
            Flash::success('Category updated.');
            return $this->redirect('admin/categories/' . $id . '/edit');
        }
        $newId = Database::insert('categories', $data);
        Flash::success('Category created.');
        return $this->redirect('admin/categories/' . $newId . '/edit');
    }

    public function destroy(Request $request, string $id = ''): Response
    {
        Category::findOrFail((int) $id);
        Category::deleteById((int) $id);
        Flash::success('Category deleted. Content that used it is now uncategorized.');
        return $this->redirect('admin/categories');
    }
}
