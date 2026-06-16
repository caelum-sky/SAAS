<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): mixed
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        if (!in_array($user->role, $roles)) {
            if ($user->role === 'customer') {
                return redirect()->route('dashboard')
                    ->with('error', 'That area is for shop owners only.');
            }
            abort(403, 'Unauthorized.');
        }

        return $next($request);
    }
}