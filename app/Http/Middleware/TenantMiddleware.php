<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class TenantMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
   public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && trim(strtolower(Auth::user()->role)) === 'tenant') {
            return $next($request);
        }

        return redirect('/')->with('error', 'Unauthorized access.'); 
    }
}