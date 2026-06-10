<?php
namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $employee = Auth::guard('employee')->user();
        $latestPayslip = $employee->latestPayslip();
        $leaveBalance  = $employee->leaveBalance;
        $pendingLeaves = $employee->leaveRequests()->where('status', 'pending')->count();
        $pendingLoans  = $employee->loanRequests()->where('status', 'pending')->count();
        $activeLoans   = $employee->loanRequests()->where('status', 'approved')
                            ->where('paid_months', '<', \DB::raw('months'))->get();

        return view('employee.dashboard', compact(
            'employee', 'latestPayslip', 'leaveBalance',
            'pendingLeaves', 'pendingLoans', 'activeLoans'
        ));
    }
}
