<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string|int $roleId): Response
    {
        $user = Auth::user();
        if (! $user || $user->role_id !== (int) $roleId) {
            if ($request->wantsJson() || $request->is('api/*')) {
                return response()->json([
                    'error' => 'Unauthorized.',
                ], 403);
            }

            return abort(403, 'Unauthorized action.');
        }

        return $next($request);
    }
}
