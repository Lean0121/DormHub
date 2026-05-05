<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    // Inside AdminMiddleware.php
    public function handle(Request $request, Closure $next) 
    {
        if (Auth::check() && trim(strtolower((string) Auth::user()->role)) === 'admin') {
            return $next($request);
        }
        return redirect()->route('dashboard')->with('error', 'Unauthorized access.');
    }
}
