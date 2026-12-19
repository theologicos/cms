<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Flash;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\Validator;
use App\Models\Category;
use App\Models\Project;
use App\Models\Tag;
use App\Services\UploadService;

final class ProjectController extends AdminController
{
    public function index(Request $request): Response|string
    {
        return $this->view('projects/index', [
            'projects' => Project::allWithMeta(),
        ], [], 'Projects');
    }

    public function create(Request $request): Response|string
    {
        return $this->view('projects/form', [
            'project' => null,
            'categories' => Category::forType('project'),
            'allTags' => Tag::all(),
            'selectedTagIds' => [],
        ], $this->takeErrors(), 'New project');
    }

    public function store(Request $request): Response
    {
        return $this->save($request, null);
    }

    public function edit(Request $request, string $id = ''): Response|string
    {
        $project = Project::findWithMeta((int) $id);
        if ($project === null) {
            throw new \App\Core\HttpException(404, 'Project not found.');
        }
        return $this->view('projects/form', [
            'project' => $project,
            'categories' => Category::forType('project'),
            'allTags' => Tag::all(),
            'selectedTagIds' => Tag::idsFor('project', (int) $project['id']),
        ], $this->takeErrors(), 'Edit project');
    }

    public function update(Request $request, string $id = ''): Response
    {
        return $this->save($request, (int) $id);
    }

    private function save(Request $request, ?int $id): Response
    {
        $existing = $id !== null ? Project::find($id) : null;
        $tagIds = $request->post('tag_ids', []);
        $tagIds = is_array($tagIds) ? array_values(array_filter($tagIds, 'is_scalar')) : [];

        $input = [
            'title' => $request->string('title'),
            'slug' => strtolower($request->string('slug')),
            'short_description' => $request->string('short_description'),
            'description' => $request->string('description'),
            'technologies' => $request->string('technologies'),
            'category_id' => $request->string('category_id'),
            'project_status' => $request->string('project_status'),
            'publish_status' => $request->string('publish_status', 'draft'),
            'repo_url' => $request->string('repo_url'),
            'live_url' => $request->string('live_url'),
            'project_date' => $request->string('project_date'),
            'featured' => $this->bool($request->post('featured')),
            'sort_order' => $request->string('sort_order', '0'),
            'published_at' => $request->string('published_at'),
            'tag_ids' => $tagIds,
            'new_tags' => $request->string('new_tags'),
        ];

        $v = new Validator($input);
        $v->required('title', 'Title')->max('title', 200, 'Title')
            ->in('publish_status', ['draft', 'published'], 'Status')
            ->url('repo_url', 'Repository URL')
            ->url('live_url', 'Live URL')
            ->date('project_date', 'Project date')
            ->integer('sort_order', 'Sort order')
            ->integer('category_id', 'Category')
            ->max('project_status', 50, 'Project status');
        if ($input['slug'] !== '') {
            $v->slug('slug', 'Slug');
            if (Project::slugExists($input['slug'], $id)) {
                $v->addError('slug', 'That slug is already in use.');
            }
        }
        if ($input['category_id'] !== '') {
            $category = Category::find((int) $input['category_id']);
            if ($category === null) {
                $v->addError('category_id', 'The selected category does not exist.');
            }
        }
        if ($v->fails()) {
            return $this->failBack($id ? 'admin/projects/' . $id . '/edit' : 'admin/projects/create', $v->errors(), $input);
        }

        $cover = (string) ($existing['cover_image'] ?? '');
        if ($request->hasFile('cover_image')) {
            try {
                $media = UploadService::store((array) $request->file('cover_image'), Auth::id(), $input['title'] . ' cover');
                $cover = (string) $media['path'];
            } catch (\RuntimeException $e) {
                return $this->failBack($id ? 'admin/projects/' . $id . '/edit' : 'admin/projects/create', ['cover_image' => $e->getMessage()], $input);
            }
        }
        if ($request->string('remove_cover') === '1') {
            $cover = '';
        }

        $gallery = decode_string_list($existing['gallery'] ?? null);
        $removeGallery = $request->post('remove_gallery', []);
        if (is_array($removeGallery)) {
            $gallery = array_values(array_filter($gallery, static fn (string $path): bool => !in_array($path, $removeGallery, true)));
        }
        $galleryFiles = $request->files('gallery_files');
        $galleryError = null;
        foreach ($galleryFiles as $file) {
            if ((int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            try {
                $media = UploadService::store($file, Auth::id(), $input['title'] . ' gallery');
                $gallery[] = (string) $media['path'];
            } catch (\RuntimeException $e) {
                $galleryError = $e->getMessage();
                break;
            }
        }
        if ($galleryError !== null) {
            return $this->failBack($id ? 'admin/projects/' . $id . '/edit' : 'admin/projects/create', ['gallery_files' => $galleryError], $input);
        }

        $technologies = preg_split('/[\r\n,]+/', $input['technologies']) ?: [];
        $technologies = array_values(array_filter(array_map('trim', $technologies), static fn (string $t): bool => $t !== ''));

        $publishedAt = $this->nowOrPublished($input['published_at']);
        if ($input['publish_status'] === 'published' && $publishedAt === null) {
            $publishedAt = (string) ($existing['published_at'] ?? date('Y-m-d H:i:s'));
        }

        $slug = $input['slug'] !== '' ? $input['slug'] : Project::uniqueSlug($input['title'], $id);
        $data = [
            'title' => $input['title'],
            'slug' => $slug,
            'short_description' => $input['short_description'] !== '' ? $input['short_description'] : null,
            'description' => $input['description'] !== '' ? $input['description'] : null,
            'technologies' => $technologies !== [] ? json_encode($technologies, JSON_UNESCAPED_UNICODE) : null,
            'category_id' => $input['category_id'] !== '' ? (int) $input['category_id'] : null,
            'project_status' => $input['project_status'] !== '' ? $input['project_status'] : null,
            'publish_status' => $input['publish_status'],
            'cover_image' => $cover !== '' ? $cover : null,
            'gallery' => $gallery !== [] ? json_encode(array_values($gallery), JSON_UNESCAPED_UNICODE) : null,
            'repo_url' => $input['repo_url'] !== '' ? $input['repo_url'] : null,
            'live_url' => $input['live_url'] !== '' ? $input['live_url'] : null,
            'project_date' => $this->dateOrNull($input['project_date']),
            'featured' => (int) $input['featured'],
            'sort_order' => (int) $input['sort_order'],
            'published_at' => $publishedAt,
        ];

        if ($id !== null) {
            Database::update('projects', $data, 'id = :id', ['id' => $id]);
            $projectId = $id;
            $message = 'Project updated.';
        } else {
            $projectId = Database::insert('projects', $data);
            $message = 'Project created.';
        }

        $resolvedTags = Tag::resolveIds($tagIds, $input['new_tags']);
        Tag::sync('project', $projectId, $resolvedTags);

        Session::remove('_old_input');
        Flash::success($message);
        return $this->redirect('admin/projects/' . $projectId . '/edit');
    }

    public function destroy(Request $request, string $id = ''): Response
    {
        $project = Project::findOrFail((int) $id);
        Tag::sync('project', (int) $project['id'], []);
        Project::deleteById((int) $project['id']);
        Flash::success('Project deleted.');
        return $this->redirect('admin/projects');
    }
}
