<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsGuest
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()) {
            $adminEmail = strtolower((string) config('app.admin_email'));
            $isAdmin = $request->user()->role === 'admin'
                || strtolower($request->user()->email) === $adminEmail;

            $route = $isAdmin ? 'admin.dashboard' : 'user.dashboard';

            return redirect()->route($route);
        }

        return $next($request);
    }
}
