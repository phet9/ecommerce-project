<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * @param  string  $role
     */
    public function handle(Request $request, Closure $next, string $role): Response|RedirectResponse
    {
        if (!Auth::check()) {
            return redirect($role === 'admin' ? '/admin/login' : '/login');
        }

        if (Auth::user()->user_type !== $role) {
            abort(403);
        }

        return $next($request);
    }
}
