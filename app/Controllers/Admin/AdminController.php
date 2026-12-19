<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Config;
use App\Core\Flash;
use App\Core\Response;
use App\Core\Session;
use App\Core\View;

abstract class AdminController
{
    /**
     * @param array<string, mixed> $data
     * @param array<string, string> $errors
     */
    protected function view(string $template, array $data = [], array $errors = [], string $title = 'Admin'): string
    {
        $shared = [
            'errors' => $errors,
            'settings' => \App\Services\NavigationService::settings(),
        ];
        $content = View::render('admin/' . $template, array_merge($data, $shared));

        return View::render('layouts/admin', array_merge([
            'title' => $title,
            'content' => $content,
            'adminUser' => Auth::user(),
            'currentPath' => current_path(),
            'flashes' => Flash::pull(),
        ], $shared, $data));
    }

    /**
     * @return array<string, string>
     */
    protected function takeErrors(): array
    {
        $errors = Session::pull('_errors', []);
        if (!is_array($errors)) {
            return [];
        }
        $clean = [];
        foreach ($errors as $field => $message) {
            $clean[(string) $field] = (string) $message;
        }
        return $clean;
    }

    /** @param array<string, mixed> $data */
    protected function rememberInput(array $data): void
    {
        unset($data['_token'], $data['_method']);
        Session::set('_old_input', $data);
    }

    /** @param array<string, string> $errors */
    protected function rememberErrors(array $errors): void
    {
        Session::set('_errors', $errors);
    }

    /** @param array<string, mixed> $input */
    protected function failBack(string $url, array $errors, array $input): Response
    {
        $this->rememberErrors($errors);
        $this->rememberInput($input);
        if ($errors !== []) {
            Flash::error('Please correct the highlighted fields.');
        }
        return $this->redirect($url);
    }

    protected function redirect(string $path): Response
    {
        return Response::redirect(url($path));
    }

    /**
     * Read a checkbox/boolean value.
     */
    protected function bool(mixed $value): int
    {
        return filter_var($value, FILTER_VALIDATE_BOOLEAN) ? 1 : 0;
    }

    /**
     * Convert an empty date input to NULL.
     */
    protected function dateOrNull(mixed $value): ?string
    {
        $value = trim((string) $value);
        return $value !== '' ? $value : null;
    }

    protected function nowOrPublished(mixed $value): ?string
    {
        $value = trim((string) $value);
        if ($value === '') {
            return null;
        }
        $normalized = str_replace('T', ' ', $value);
        if (strlen($normalized) === 16) {
            $normalized .= ':00';
        }
        return $normalized;
    }
}
