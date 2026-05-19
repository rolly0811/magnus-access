<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string|null  $guard
     * @return mixedmkj
     */
    public function handle($request, Closure $next, $guard = null)
    {
        if (Auth::guard($guard)->check()) {
            if(Auth::user()->account_type == 'career-manager') {
                return redirect('/cm/virtual-events');
            }
            elseif(Auth::user()->account_type == 'school') {
                return redirect('/applicants');
            }
            else {
                return redirect('/projects/requests/list');
            }
        }

        return $next($request);
    }
}
