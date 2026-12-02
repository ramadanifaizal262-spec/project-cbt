<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user()) {
            return redirect()->route('login');
        }

        $user = $request->user();
        $adminEmail = strtolower((string) config('app.admin_email'));
        $isAdmin = $user->role === 'admin' || strtolower($user->email) === $adminEmail;

        // Ditambahkan: admin ditentukan dari email yang sudah ditetapkan
        if ($isAdmin && $user->role !== 'admin') {
            $user->forceFill(['role' => 'admin'])->save();
        }

        abort_unless($isAdmin, 403);

        return $next($request);
    }
}
