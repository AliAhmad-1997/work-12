<?php
namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\LoanRequest;
use App\Models\Payslip;

class HRDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_employees'   => Employee::where('role', 'employee')->where('status', 'active')->count(),
            'pending_leaves'    => LeaveRequest::where('status', 'pending')->count(),
            'pending_loans'     => LoanRequest::where('status', 'pending')->count(),
            'this_month_payroll'=> Payslip::where('month', now()->startOfMonth())->sum('net_salary'),
        ];

        $recentRequests = LeaveRequest::with('employee')
            ->where('status', 'pending')
            ->latest()->take(5)->get();

        $recentLoans = LoanRequest::with('employee')
            ->where('status', 'pending')
            ->latest()->take(5)->get();

        return view('hr.dashboard', compact('stats', 'recentRequests', 'recentLoans'));
    }
}
