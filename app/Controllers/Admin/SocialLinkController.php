<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Database;
use App\Core\Flash;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\Validator;
use App\Models\SocialLink;

final class SocialLinkController extends AdminController
{
    public function index(Request $request): Response|string
    {
        return $this->view('social-links/index', [
            'links' => SocialLink::allOrdered(),
        ], [], 'Social links');
    }

    public function create(Request $request): Response|string
    {
        return $this->view('social-links/form', [
            'link' => null,
        ], $this->takeErrors(), 'New social link');
    }

    public function store(Request $request): Response
    {
        return $this->save($request, null);
    }

    public function edit(Request $request, string $id = ''): Response|string
    {
        return $this->view('social-links/form', [
            'link' => SocialLink::findOrFail((int) $id),
        ], $this->takeErrors(), 'Edit social link');
    }

    public function update(Request $request, string $id = ''): Response
    {
        return $this->save($request, (int) $id);
    }

    private function save(Request $request, ?int $id): Response
    {
        $input = [
            'label' => $request->string('label'),
            'url' => $request->string('url'),
            'icon' => $request->string('icon'),
            'sort_order' => $request->string('sort_order', '0'),
            'is_active' => $this->bool($request->post('is_active')),
        ];

        $v = new Validator($input);
        $v->required('label', 'Label')->max('label', 100, 'Label')
            ->required('url', 'URL')->max('url', 500, 'URL')
            ->emailOrUrl('url', 'URL')
            ->max('icon', 50, 'Icon')
            ->integer('sort_order', 'Sort order');
        if ($v->fails()) {
            return $this->failBack($id ? 'admin/social-links/' . $id . '/edit' : 'admin/social-links/create', $v->errors(), $input);
        }

        $data = [
            'label' => $input['label'],
            'url' => $input['url'],
            'icon' => $input['icon'] !== '' ? $input['icon'] : null,
            'sort_order' => (int) $input['sort_order'],
            'is_active' => (int) $input['is_active'],
        ];

        Session::remove('_old_input');
        if ($id !== null) {
            Database::update('social_links', $data, 'id = :id', ['id' => $id]);
            Flash::success('Social link updated.');
            return $this->redirect('admin/social-links/' . $id . '/edit');
        }
        $newId = Database::insert('social_links', $data);
        Flash::success('Social link created.');
        return $this->redirect('admin/social-links/' . $newId . '/edit');
    }

    public function destroy(Request $request, string $id = ''): Response
    {
        SocialLink::findOrFail((int) $id);
        SocialLink::deleteById((int) $id);
        Flash::success('Social link deleted.');
        return $this->redirect('admin/social-links');
    }
}
