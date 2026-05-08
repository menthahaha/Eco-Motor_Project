<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Проверка роли администратора для всех маршрутов /api/admin/*.
        if (! $request->user() || ! $request->user()->isAdmin()) {
            return response()->json([
                'message' => 'Доступ запрещен',
            ], 403);
        }

        return $next($request);
    }
}
