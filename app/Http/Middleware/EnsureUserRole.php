<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureUserRole
{
    public function handle(Request $request, Closure $next)
    {
        // query: ?role=admin
        if ($request->query('role') !== 'admin') {
    return redirect('/accessdenied');
}
        return $next($request);
    }
}
