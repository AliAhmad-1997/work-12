<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    private const MAX_ATTEMPTS = 5;
    private const LOCKOUT_MINUTES = 30;

    public function showLoginForm()
    {
        if (Auth::guard('employee')->check()) {
            return $this->redirectBasedOnRole();
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'employee_number' => 'required|string',
            'password'        => 'required|string',
        ], [
            'employee_number.required' => 'الرقم الوظيفي مطلوب',
            'password.required'        => 'كلمة المرور مطلوبة',
        ]);

        $employee = Employee::where('employee_number', $request->employee_number)->first();

        // موظف غير موجود
        if (!$employee) {
            return back()->withErrors(['employee_number' => 'الرقم الوظيفي أو كلمة المرور غير صحيحة']);
        }

        // حساب موقوف
        if ($employee->status !== 'active') {
            return back()->withErrors(['employee_number' => 'حسابك غير نشط. تواصل مع الموارد البشرية.']);
        }

        // حساب مقفل
        if ($employee->isLocked()) {
            $minutes = now()->diffInMinutes($employee->locked_until);
            return back()->withErrors(['employee_number' => "حسابك موقوف. المحاولة مجدداً بعد {$minutes} دقيقة."]);
        }

        // كلمة مرور خاطئة
        if (!Hash::check($request->password, $employee->password)) {
            $employee->increment('failed_login_attempts');

            if ($employee->failed_login_attempts >= self::MAX_ATTEMPTS) {
                $employee->update(['locked_until' => now()->addMinutes(self::LOCKOUT_MINUTES)]);
                return back()->withErrors(['employee_number' => 'تم قفل حسابك بعد ' . self::MAX_ATTEMPTS . ' محاولات فاشلة. المحاولة بعد ' . self::LOCKOUT_MINUTES . ' دقيقة.']);
            }

            $remaining = self::MAX_ATTEMPTS - $employee->failed_login_attempts;
            return back()->withErrors(['employee_number' => "كلمة المرور غير صحيحة. متبقي {$remaining} محاولة."]);
        }

        // نجح الدخول
        $employee->update([
            'failed_login_attempts' => 0,
            'locked_until'          => null,
            'last_login_at'         => now(),
        ]);

        Auth::guard('employee')->login($employee, $request->boolean('remember'));
        $request->session()->regenerate();

        return $this->redirectBasedOnRole();
    }

    public function logout(Request $request)
    {
        Auth::guard('employee')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'تم تسجيل الخروج بنجاح');
    }

    private function redirectBasedOnRole()
    {
        $role = Auth::guard('employee')->user()->role;
        return match($role) {
            'admin', 'hr' => redirect()->route('hr.dashboard'),
            default       => redirect()->route('employee.dashboard'),
        };
    }
}
