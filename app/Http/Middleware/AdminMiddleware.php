<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            // User not logged in
            return redirect()->route('login.form')->with('message', 'Please login first.');
        }

        if (Auth::user()->is_admin != 1) {
            // User is logged in but not an admin
            return redirect('/user')->with('error', 'Access denied. Admins only.');
        }

        return $next($request);
    }
}
