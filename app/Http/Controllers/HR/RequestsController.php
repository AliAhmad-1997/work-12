<?php
namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use App\Models\LoanRequest;
use App\Models\LeaveBalance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RequestsController extends Controller
{
    public function index(Request $request)
    {
        $leaveQuery = LeaveRequest::with('employee');
        $loanQuery  = LoanRequest::with('employee');

        if ($request->status) {
            $leaveQuery->where('status', $request->status);
            $loanQuery->where('status', $request->status);
        } else {
            $leaveQuery->where('status', 'pending');
            $loanQuery->where('status', 'pending');
        }

        $leaves = $leaveQuery->latest()->paginate(10, ['*'], 'leave_page');
        $loans  = $loanQuery->latest()->paginate(10, ['*'], 'loan_page');

        return view('hr.requests.index', compact('leaves', 'loans'));
    }

    public function approveLeave(LeaveRequest $leave)
    {
        $leave->update([
            'status'      => 'approved',
            'reviewed_by' => Auth::guard('employee')->id(),
            'reviewed_at' => now(),
        ]);

        // تحديث رصيد الإجازات
        $balance = LeaveBalance::where('employee_id', $leave->employee_id)
            ->where('year', $leave->start_date->year)->first();

        if ($balance) {
            match($leave->leave_type) {
                'annual'    => $balance->increment('annual_used', $leave->days_count),
                'sick'      => $balance->increment('sick_used', $leave->days_count),
                'emergency' => $balance->increment('emergency_used', $leave->days_count),
                default     => null,
            };
        }

        return back()->with('success', "تمت الموافقة على إجازة {$leave->employee->full_name}");
    }

    public function rejectLeave(Request $request, LeaveRequest $leave)
    {
        $request->validate(['rejection_reason' => 'required|string|max:500']);
        $leave->update([
            'status'           => 'rejected',
            'rejection_reason' => $request->rejection_reason,
            'reviewed_by'      => Auth::guard('employee')->id(),
            'reviewed_at'      => now(),
        ]);
        return back()->with('success', "تم رفض طلب إجازة {$leave->employee->full_name}");
    }

    public function approveLoan(LoanRequest $loan)
    {
        $loan->update([
            'status'      => 'approved',
            'reviewed_by' => Auth::guard('employee')->id(),
            'reviewed_at' => now(),
        ]);
        return back()->with('success', "تمت الموافقة على سلفة {$loan->employee->full_name}");
    }

    public function rejectLoan(Request $request, LoanRequest $loan)
    {
        $request->validate(['rejection_reason' => 'required|string|max:500']);
        $loan->update([
            'status'           => 'rejected',
            'rejection_reason' => $request->rejection_reason,
            'reviewed_by'      => Auth::guard('employee')->id(),
            'reviewed_at'      => now(),
        ]);
        return back()->with('success', "تم رفض طلب سلفة {$loan->employee->full_name}");
    }
}
