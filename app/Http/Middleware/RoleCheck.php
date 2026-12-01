<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleCheck
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        if (Auth::user()->role !== $role) {
            $target = match (Auth::user()->role) {
                'admin' => route('admin.dashboard'),
                'school' => route('school.dashboard'),
                'parent' => route('parent.dashboard'),
                default => route('homepage'),
            };

            return redirect($target)->with('error', 'You do not have permission to access this page.');
        }

        return $next($request);
    }
}
