<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class ExpertMiddleware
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

        if ( Auth::user()->role !== 'expert' ) {
            abort(403, 'Only Experts Allowed');
        }

        return $next($request);
    }
}
