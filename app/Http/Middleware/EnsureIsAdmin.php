<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureIsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth('employee')->check() || !auth('employee')->user()->isAdmin()) {
            abort(403, 'هذه الصفحة للمدراء فقط');
        }
        return $next($request);
    }
}
