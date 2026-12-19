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
use App\Models\Education;

final class EducationController extends AdminController
{
    public function index(Request $request): Response|string
    {
        return $this->view('education/index', [
            'entries' => Education::allOrdered(),
        ], [], 'Education');
    }

    public function create(Request $request): Response|string
    {
        return $this->view('education/form', [
            'entry' => null,
        ], $this->takeErrors(), 'New education entry');
    }

    public function store(Request $request): Response
    {
        return $this->save($request, null);
    }

    public function edit(Request $request, string $id = ''): Response|string
    {
        return $this->view('education/form', [
            'entry' => Education::findOrFail((int) $id),
        ], $this->takeErrors(), 'Edit education entry');
    }

    public function update(Request $request, string $id = ''): Response
    {
        return $this->save($request, (int) $id);
    }

    private function save(Request $request, ?int $id): Response
    {
        $input = [
            'institution' => $request->string('institution'),
            'degree' => $request->string('degree'),
            'field_of_study' => $request->string('field_of_study'),
            'location' => $request->string('location'),
            'start_date' => $request->string('start_date'),
            'end_date' => $request->string('end_date'),
            'description' => $request->string('description'),
            'accomplishments' => $request->string('accomplishments'),
            'additional_info' => $request->string('additional_info'),
            'publish_status' => $request->string('publish_status', 'draft'),
            'sort_order' => $request->string('sort_order', '0'),
            'published_at' => $request->string('published_at'),
        ];

        $v = new Validator($input);
        $v->required('degree', 'Degree / program')->max('degree', 200, 'Degree / program')
            ->max('institution', 200, 'Institution')
            ->date('start_date', 'Start date')->date('end_date', 'End date')
            ->in('publish_status', ['draft', 'published'], 'Status')
            ->integer('sort_order', 'Sort order');
        if ($input['start_date'] !== '' && $input['end_date'] !== '' && $input['end_date'] < $input['start_date']) {
            $v->addError('end_date', 'End date cannot be earlier than the start date.');
        }
        if ($v->fails()) {
            return $this->failBack($id ? 'admin/education/' . $id . '/edit' : 'admin/education/create', $v->errors(), $input);
        }

        $publishedAt = $this->nowOrPublished($input['published_at']);
        if ($input['publish_status'] === 'published' && $publishedAt === null) {
            $existing = $id !== null ? Education::find($id) : null;
            $publishedAt = (string) ($existing['published_at'] ?? date('Y-m-d H:i:s'));
        }

        $data = [
            'institution' => $input['institution'] !== '' ? $input['institution'] : null,
            'degree' => $input['degree'],
            'field_of_study' => $input['field_of_study'] !== '' ? $input['field_of_study'] : null,
            'location' => $input['location'] !== '' ? $input['location'] : null,
            'start_date' => $this->dateOrNull($input['start_date']),
            'end_date' => $this->dateOrNull($input['end_date']),
            'description' => $input['description'] !== '' ? $input['description'] : null,
            'accomplishments' => $input['accomplishments'] !== '' ? $input['accomplishments'] : null,
            'additional_info' => $input['additional_info'] !== '' ? $input['additional_info'] : null,
            'publish_status' => $input['publish_status'],
            'sort_order' => (int) $input['sort_order'],
            'published_at' => $publishedAt,
        ];

        Session::remove('_old_input');
        if ($id !== null) {
            Database::update('education', $data, 'id = :id', ['id' => $id]);
            Flash::success('Education entry updated.');
            return $this->redirect('admin/education/' . $id . '/edit');
        }
        $newId = Database::insert('education', $data);
        Flash::success('Education entry created.');
        return $this->redirect('admin/education/' . $newId . '/edit');
    }

    public function destroy(Request $request, string $id = ''): Response
    {
        Education::findOrFail((int) $id);
        Education::deleteById((int) $id);
        Flash::success('Education entry deleted.');
        return $this->redirect('admin/education');
    }
}
