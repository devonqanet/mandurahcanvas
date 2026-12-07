<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $role): Response
    {
        if (Auth::check() && Auth::user()->role->name === $role) {
            return $next($request);
        }

        if (!$request->expectsJson()) {
            return redirect()->back()->with('error', 'Sorry! Access Denied');
        }

        return response()->json([
            'status' => 403,
            'error'  => 'Sorry! Access Denied'
        ], 403);
    }
}
