<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                $role = Auth::guard($guard)->user()->role;

                if ($role === UserRole::Admin) {
                    return redirect()->route('admin.dashboard');
                }

                if ($role === UserRole::Agent) {
                    return redirect()->route('agent.dashboard');
                }

                return redirect()->route('dashboard');
            }
        }

        return $next($request);
    }
}
