<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param string|array $roles
     */
    public function handle(Request $request, Closure $next, string|array $roles): Response
    {
        if (!$request->user()) {
            abort(403, 'Unauthorized.');
        }

        $rolesArray = is_string($roles) ? explode(',', $roles) : (array) $roles;
        
        foreach ($rolesArray as $role) {
            if ($request->user()->hasRole(trim($role))) {
                return $next($request);
            }
        }

        abort(403, 'Unauthorized. You do not have the required role.');
    }
}
