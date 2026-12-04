<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsLoggedIn
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, ?string $role = null): Response //  untuk memeriksa apakah pengguna yang login memiliki peran tertentu (misalnya 'admin' atau 'user')
    {
        if (!$request->user()) {
            return redirect()->route('login');
        }

        if ($role !== null) {
            abort_unless($request->user()->role === $role, 403);
        }

        return $next($request);
    }
}
