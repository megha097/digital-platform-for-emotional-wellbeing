<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class UserMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    : Response
    {
        if ( !Auth::check() ) {
            return redirect('/login');
        }

        if ( Auth::user()->role !== 'user' ) {
            abort(403, 'Only Users Allowed');
        }

        return $next($request);
    }
}
