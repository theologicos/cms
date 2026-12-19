<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

final class View
{
    /** @param array<string, mixed> $data */
    public static function render(string $template, array $data = []): string
    {
        $file = BASE_DIR . '/app/Views/' . ltrim($template, '/') . '.php';
        if (!is_file($file)) {
            throw new RuntimeException('View not found: ' . $template);
        }

        extract($data, EXTR_SKIP);
        ob_start();
        try {
            require $file;
        } catch (\Throwable $e) {
            ob_end_clean();
            throw $e;
        }
        return (string) ob_get_clean();
    }

    /** @param array<string, mixed> $data */
    public static function layout(string $layout, array $data, string $content): string
    {
        $data['content'] = $content;
        return self::render('layouts/' . ltrim($layout, '/'), $data);
    }
}
