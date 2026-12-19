<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Config;
use App\Models\Media;
use RuntimeException;

final class UploadService
{
    /**
     * Validate and store an uploaded image. Returns the created media row.
     *
     * @param array<string, mixed> $file Entry from $_FILES
     * @return array<string, mixed>
     */
    public static function store(array $file, ?int $userId = null, string $alt = ''): array
    {
        $error = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($error !== UPLOAD_ERR_OK) {
            throw new RuntimeException(self::uploadErrorMessage($error));
        }

        $tmp = (string) ($file['tmp_name'] ?? '');
        $size = (int) ($file['size'] ?? 0);
        $originalName = (string) ($file['name'] ?? 'image');

        if ($tmp === '' || !is_uploaded_file($tmp)) {
            throw new RuntimeException('The upload could not be verified. Please try again.');
        }

        $maxSize = (int) Config::get('upload.max_size', 5 * 1024 * 1024);
        if ($size <= 0) {
            throw new RuntimeException('The uploaded file is empty.');
        }
        if ($size > $maxSize) {
            throw new RuntimeException('The image is too large. Maximum allowed size is ' . format_bytes($maxSize) . '.');
        }

        $allowed = (array) Config::get('upload.allowed', []);
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = (string) $finfo->file($tmp);
        if (!isset($allowed[$mime])) {
            throw new RuntimeException('Unsupported image type. Allowed types: JPG, PNG, WebP, GIF.');
        }

        $imageInfo = @getimagesize($tmp);
        if ($imageInfo === false || !isset($imageInfo[0], $imageInfo[1])) {
            throw new RuntimeException('The uploaded file is not a valid image.');
        }
        $detectedMime = (string) ($imageInfo['mime'] ?? '');
        if ($detectedMime !== $mime || !isset($allowed[$detectedMime])) {
            throw new RuntimeException('The image type could not be verified.');
        }

        $extension = $allowed[$mime];
        $uploadRoot = (string) Config::get('upload.directory');
        if (!is_dir($uploadRoot) && !@mkdir($uploadRoot, 0775, true) && !is_dir($uploadRoot)) {
            throw new RuntimeException('The uploads directory is not writable.');
        }

        $subDir = date('Y') . '/' . date('m');
        $targetDir = $uploadRoot . '/' . $subDir;
        if (!is_dir($targetDir) && !@mkdir($targetDir, 0775, true) && !is_dir($targetDir)) {
            throw new RuntimeException('Could not create the upload directory.');
        }

        $base = pathinfo($originalName, PATHINFO_FILENAME);
        $base = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($base)) ?? '', '-');
        if ($base === '') {
            $base = 'image';
        }
        $base = substr($base, 0, 40);

        $filename = '';
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $candidate = $base . '-' . bin2hex(random_bytes(4)) . '.' . $extension;
            if (!file_exists($targetDir . '/' . $candidate)) {
                $filename = $candidate;
                break;
            }
        }
        if ($filename === '') {
            throw new RuntimeException('Could not generate a unique filename.');
        }

        $destination = $targetDir . '/' . $filename;
        if (!move_uploaded_file($tmp, $destination)) {
            throw new RuntimeException('The image could not be saved. Please try again.');
        }
        @chmod($destination, 0644);

        $relativePath = 'uploads/' . $subDir . '/' . $filename;

        try {
            $id = Media::record([
                'filename' => $filename,
                'original_name' => mb_substr($originalName, 0, 255),
                'path' => $relativePath,
                'mime_type' => $mime,
                'extension' => $extension,
                'size_bytes' => $size,
                'width' => (int) $imageInfo[0],
                'height' => (int) $imageInfo[1],
                'alt_text' => $alt !== '' ? mb_substr($alt, 0, 255) : null,
                'uploaded_by' => $userId,
            ]);
        } catch (\Throwable $e) {
            @unlink($destination);
            throw new RuntimeException('The image could not be recorded. Please try again.', 0, $e);
        }

        $media = Media::find($id);
        if ($media === null) {
            throw new RuntimeException('The image could not be recorded.');
        }
        return $media;
    }

    /**
     * Delete an uploaded image if it is not used by content.
     *
     * @param array<string, mixed> $media
     * @return array<int, string> Blocking usages (empty when deleted)
     */
    public static function deleteIfUnused(array $media): array
    {
        $usages = Media::usages($media);
        if ($usages !== []) {
            return $usages;
        }

        $absolute = Media::absolutePath((string) $media['path']);
        $uploadRoot = realpath((string) Config::get('upload.directory'));
        $realFile = realpath($absolute);
        if ($uploadRoot !== false && $realFile !== false && str_starts_with($realFile, $uploadRoot . DIRECTORY_SEPARATOR)) {
            @unlink($realFile);
        }
        Media::deleteById((int) $media['id']);
        return [];
    }

    public static function uploadErrorMessage(int $code): string
    {
        return match ($code) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'The image exceeds the server upload size limit.',
            UPLOAD_ERR_PARTIAL => 'The image was only partially uploaded. Please try again.',
            UPLOAD_ERR_NO_FILE => 'No image file was selected.',
            UPLOAD_ERR_NO_TMP_DIR, UPLOAD_ERR_CANT_WRITE, UPLOAD_ERR_EXTENSION => 'The server could not accept the upload.',
            default => 'The upload failed.',
        };
    }
}
