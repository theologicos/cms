<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Flash;
use App\Core\Request;
use App\Core\Response;
use App\Models\Media;
use App\Services\UploadService;

final class MediaController extends AdminController
{
    public function index(Request $request): Response|string
    {
        return $this->view('media/index', [
            'media' => Media::allOrdered(),
        ], [], 'Media library');
    }

    public function store(Request $request): Response
    {
        $files = $request->files('files');
        $alt = $request->string('alt_text');
        $uploaded = 0;
        $errors = [];

        foreach ($files as $file) {
            if ((int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            try {
                $media = UploadService::store($file, Auth::id(), $alt);
                if ($alt === '') {
                    Media::updateAlt((int) $media['id'], pathinfo((string) $file['name'], PATHINFO_FILENAME));
                }
                $uploaded++;
            } catch (\RuntimeException $e) {
                $errors[] = ((string) ($file['name'] ?? 'File')) . ': ' . $e->getMessage();
            }
        }

        if ($uploaded > 0) {
            Flash::success($uploaded === 1 ? 'Image uploaded.' : $uploaded . ' images uploaded.');
        }
        if ($errors !== []) {
            Flash::error(implode(' ', array_slice($errors, 0, 3)));
        }
        if ($uploaded === 0 && $errors === []) {
            Flash::error('Choose at least one image to upload.');
        }
        return $this->redirect('admin/media');
    }

    public function update(Request $request, string $id = ''): Response
    {
        $media = Media::findOrFail((int) $id);
        $alt = $request->string('alt_text');
        if (mb_strlen($alt) > 255) {
            Flash::error('Alt text must not exceed 255 characters.');
            return $this->redirect('admin/media');
        }
        Media::updateAlt((int) $media['id'], $alt);
        Flash::success('Alt text updated.');
        return $this->redirect('admin/media');
    }

    public function destroy(Request $request, string $id = ''): Response
    {
        $media = Media::findOrFail((int) $id);
        $usages = UploadService::deleteIfUnused($media);
        if ($usages !== []) {
            Flash::error('This image is in use and cannot be deleted: ' . implode('; ', array_slice($usages, 0, 4)));
            return $this->redirect('admin/media');
        }
        Flash::success('Image deleted.');
        return $this->redirect('admin/media');
    }
}
