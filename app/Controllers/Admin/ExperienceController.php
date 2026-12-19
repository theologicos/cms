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
use App\Models\Experience;

final class ExperienceController extends AdminController
{
    public function index(Request $request): Response|string
    {
        return $this->view('experiences/index', [
            'experiences' => Experience::allOrdered(),
        ], [], 'Experience');
    }

    public function create(Request $request): Response|string
    {
        return $this->view('experiences/form', [
            'experience' => null,
            'linksText' => '',
        ], $this->takeErrors(), 'New experience');
    }

    public function store(Request $request): Response
    {
        return $this->save($request, null);
    }

    public function edit(Request $request, string $id = ''): Response|string
    {
        $experience = Experience::findOrFail((int) $id);
        $lines = [];
        foreach (decode_links($experience['links'] ?? null) as $link) {
            $lines[] = $link['label'] . ' | ' . $link['url'];
        }
        return $this->view('experiences/form', [
            'experience' => $experience,
            'linksText' => implode("\n", $lines),
        ], $this->takeErrors(), 'Edit experience');
    }

    public function update(Request $request, string $id = ''): Response
    {
        return $this->save($request, (int) $id);
    }

    private function save(Request $request, ?int $id): Response
    {
        $input = [
            'organization' => $request->string('organization'),
            'role' => $request->string('role'),
            'location' => $request->string('location'),
            'description' => $request->string('description'),
            'responsibilities' => $request->string('responsibilities'),
            'accomplishments' => $request->string('accomplishments'),
            'start_date' => $request->string('start_date'),
            'end_date' => $request->string('end_date'),
            'is_current' => $this->bool($request->post('is_current')),
            'links_text' => $request->string('links_text'),
            'publish_status' => $request->string('publish_status', 'draft'),
            'featured' => $this->bool($request->post('featured')),
            'sort_order' => $request->string('sort_order', '0'),
            'published_at' => $request->string('published_at'),
        ];

        $v = new Validator($input);
        $v->required('organization', 'Organization')->max('organization', 200, 'Organization')
            ->required('role', 'Role')->max('role', 200, 'Role')
            ->date('start_date', 'Start date')->date('end_date', 'End date')
            ->in('publish_status', ['draft', 'published'], 'Status')
            ->integer('sort_order', 'Sort order');

        if ($input['start_date'] !== '' && $input['end_date'] !== '' && $input['end_date'] < $input['start_date']) {
            $v->addError('end_date', 'End date cannot be earlier than the start date.');
        }

        $links = $this->parseLinks($input['links_text'], $linkError);
        if ($linkError !== null) {
            $v->addError('links_text', $linkError);
        }

        if ($v->fails()) {
            return $this->failBack($id ? 'admin/experiences/' . $id . '/edit' : 'admin/experiences/create', $v->errors(), $input);
        }

        $publishedAt = $this->nowOrPublished($input['published_at']);
        if ($input['publish_status'] === 'published' && $publishedAt === null) {
            $publishedAt = $id !== null ? (string) (Experience::find($id)['published_at'] ?? date('Y-m-d H:i:s')) : date('Y-m-d H:i:s');
        }

        $data = [
            'organization' => $input['organization'],
            'role' => $input['role'],
            'location' => $input['location'] !== '' ? $input['location'] : null,
            'description' => $input['description'] !== '' ? $input['description'] : null,
            'responsibilities' => $input['responsibilities'] !== '' ? $input['responsibilities'] : null,
            'accomplishments' => $input['accomplishments'] !== '' ? $input['accomplishments'] : null,
            'start_date' => $this->dateOrNull($input['start_date']),
            'end_date' => $this->dateOrNull($input['end_date']),
            'is_current' => (int) $input['is_current'],
            'links' => $links !== [] ? json_encode($links, JSON_UNESCAPED_UNICODE) : null,
            'publish_status' => $input['publish_status'],
            'featured' => (int) $input['featured'],
            'sort_order' => (int) $input['sort_order'],
            'published_at' => $publishedAt,
        ];

        Session::remove('_old_input');
        if ($id !== null) {
            Database::update('experiences', $data, 'id = :id', ['id' => $id]);
            Flash::success('Experience updated.');
            return $this->redirect('admin/experiences/' . $id . '/edit');
        }
        $newId = Database::insert('experiences', $data);
        Flash::success('Experience created.');
        return $this->redirect('admin/experiences/' . $newId . '/edit');
    }

    /** @return array<int, array{label: string, url: string}> */
    private function parseLinks(string $text, ?string &$error): array
    {
        $error = null;
        $links = [];
        foreach (preg_split('/\r?\n/', $text) ?: [] as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $parts = array_map('trim', explode('|', $line, 2));
            $label = $parts[0];
            $url = $parts[1] ?? '';
            if ($url === '' && preg_match('#^https?://#i', $label)) {
                $url = $label;
                $label = $label;
            }
            $pieces = explode('/', $url);
            $host = $pieces[2] ?? '';
            $scheme = strtolower($pieces[0] ?? '');
            if (!in_array($scheme, ['http:', 'https:'], true) || $host === '' || filter_var($url, FILTER_VALIDATE_URL) === false) {
                $error = 'Each link must use the format: Label | https://example.com';
                break;
            }
            $links[] = ['label' => $label !== '' ? $label : $url, 'url' => $url];
        }
        return $links;
    }

    public function destroy(Request $request, string $id = ''): Response
    {
        Experience::findOrFail((int) $id);
        Experience::deleteById((int) $id);
        Flash::success('Experience deleted.');
        return $this->redirect('admin/experiences');
    }
}
