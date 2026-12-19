<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Auth;
use App\Core\Flash;
use App\Core\Request;
use App\Core\Response;

final class AuthMiddleware
{
    public function handle(Request $request): ?Response
    {
        if (Auth::check()) {
            return null;
        }

        if (str_starts_with($request->path(), '/api/')) {
            return Response::json(['error' => 'Unauthenticated.'], 401);
        }

        Flash::error('Please sign in to access the administration panel.');
        return Response::redirect(url('admin/login'));
    }
}
