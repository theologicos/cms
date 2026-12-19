<?php

declare(strict_types=1);

namespace App\Controllers\Front;

use App\Core\Request;
use App\Core\Response;
use App\Services\SearchService;

final class SearchController extends FrontController
{
    public function index(Request $request): Response
    {
        $query = trim((string) $request->query('q', ''));
        if (mb_strlen($query) > 100) {
            $query = mb_substr($query, 0, 100);
        }
        if (mb_strlen($query) < 2) {
            return Response::json(['query' => $query, 'results' => [], 'count' => 0]);
        }

        $results = SearchService::search($query, 24);
        return Response::json([
            'query' => $query,
            'results' => $results,
            'count' => count($results),
        ]);
    }
}
