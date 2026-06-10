<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureIsHR
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth('employee')->check() || !auth('employee')->user()->isHR()) {
            abort(403, 'غير مصرح لك بالوصول لهذه الصفحة');
        }
        return $next($request);
    }
}
