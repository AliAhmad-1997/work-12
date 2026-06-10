<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckAccountNotLocked
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth('employee')->user();
        if ($user && $user->isLocked()) {
            auth('employee')->logout();
            return redirect()->route('login')
                ->withErrors(['employee_number' => 'حسابك موقوف مؤقتاً. يرجى المحاولة لاحقاً أو التواصل مع الـ IT.']);
        }
        return $next($request);
    }
}
