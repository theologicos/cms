<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;

final class PreviewController extends AdminController
{
    public function preview(Request $request): Response
    {
        $markdown = (string) $request->post('markdown', '');
        if (strlen($markdown) > 200000) {
            return Response::json(['error' => 'Content is too large to preview.'], 413);
        }
        $result = markdown_with_toc($markdown);
        $words = str_word_count(\App\Services\Markdown::plainText($markdown));
        return Response::json([
            'html' => $result['html'],
            'toc' => $result['toc'],
            'reading_time' => max(1, (int) ceil($words / 200)),
        ]);
    }
}
