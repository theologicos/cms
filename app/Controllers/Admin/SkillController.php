<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Database;
use App\Core\Flash;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\Validator;
use App\Models\Skill;

final class SkillController extends AdminController
{
    public function index(Request $request): Response|string
    {
        return $this->view('skills/index', [
            'skills' => Skill::allOrdered(),
        ], [], 'Skills');
    }

    public function create(Request $request): Response|string
    {
        return $this->view('skills/form', [
            'skill' => null,
            'categories' => $this->existingCategories(),
        ], $this->takeErrors(), 'New skill');
    }

    public function store(Request $request): Response
    {
        return $this->save($request, null);
    }

    public function edit(Request $request, string $id = ''): Response|string
    {
        return $this->view('skills/form', [
            'skill' => Skill::findOrFail((int) $id),
            'categories' => $this->existingCategories(),
        ], $this->takeErrors(), 'Edit skill');
    }

    public function update(Request $request, string $id = ''): Response
    {
        return $this->save($request, (int) $id);
    }

    private function save(Request $request, ?int $id): Response
    {
        $input = [
            'name' => $request->string('name'),
            'category' => $request->string('category', 'Other'),
            'description' => $request->string('description'),
            'publish_status' => $request->string('publish_status', 'draft'),
            'sort_order' => $request->string('sort_order', '0'),
            'published_at' => $request->string('published_at'),
        ];

        $v = new Validator($input);
        $v->required('name', 'Skill name')->max('name', 150, 'Skill name')
            ->max('category', 100, 'Category')
            ->in('publish_status', ['draft', 'published'], 'Status')
            ->integer('sort_order', 'Sort order');
        if ($v->fails()) {
            return $this->failBack($id ? 'admin/skills/' . $id . '/edit' : 'admin/skills/create', $v->errors(), $input);
        }

        $publishedAt = $this->nowOrPublished($input['published_at']);
        if ($input['publish_status'] === 'published' && $publishedAt === null) {
            $existing = $id !== null ? Skill::find($id) : null;
            $publishedAt = (string) ($existing['published_at'] ?? date('Y-m-d H:i:s'));
        }

        $data = [
            'name' => $input['name'],
            'category' => $input['category'] !== '' ? $input['category'] : 'Other',
            'description' => $input['description'] !== '' ? $input['description'] : null,
            'publish_status' => $input['publish_status'],
            'sort_order' => (int) $input['sort_order'],
            'published_at' => $publishedAt,
        ];

        Session::remove('_old_input');
        if ($id !== null) {
            Database::update('skills', $data, 'id = :id', ['id' => $id]);
            Flash::success('Skill updated.');
            return $this->redirect('admin/skills/' . $id . '/edit');
        }
        $newId = Database::insert('skills', $data);
        Flash::success('Skill created.');
        return $this->redirect('admin/skills/' . $newId . '/edit');
    }

    public function destroy(Request $request, string $id = ''): Response
    {
        Skill::findOrFail((int) $id);
        Skill::deleteById((int) $id);
        Flash::success('Skill deleted.');
        return $this->redirect('admin/skills');
    }

    /** @return array<int, string> */
    private function existingCategories(): array
    {
        $rows = Database::fetchAll('SELECT DISTINCT category FROM skills ORDER BY category ASC');
        return array_values(array_filter(array_map(static fn (array $r): string => (string) $r['category'], $rows)));
    }
}
