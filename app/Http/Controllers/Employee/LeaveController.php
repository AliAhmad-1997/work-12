<?php
namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use App\Models\LeaveBalance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeaveController extends Controller
{
    public function index()
    {
        $employee = Auth::guard('employee')->user();
        $leaves   = $employee->leaveRequests()->orderByDesc('created_at')->paginate(10);
        $balance  = $employee->leaveBalance;
        return view('employee.leaves.index', compact('leaves', 'balance'));
    }

    public function create()
    {
        $balance = Auth::guard('employee')->user()->leaveBalance;
        return view('employee.leaves.create', compact('balance'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'leave_type' => 'required|in:annual,sick,emergency,maternity,unpaid',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'notes'      => 'nullable|string|max:500',
        ], [
            'leave_type.required' => 'نوع الإجازة مطلوب',
            'start_date.required' => 'تاريخ البداية مطلوب',
            'start_date.after_or_equal' => 'تاريخ البداية يجب أن يكون اليوم أو بعده',
            'end_date.required'   => 'تاريخ النهاية مطلوب',
            'end_date.after_or_equal' => 'تاريخ النهاية يجب أن يكون بعد أو مساوي لتاريخ البداية',
        ]);

        $employee  = Auth::guard('employee')->user();
        $startDate = \Carbon\Carbon::parse($request->start_date);
        $endDate   = \Carbon\Carbon::parse($request->end_date);
        $days      = $startDate->diffInWeekdays($endDate) + 1;

        // التحقق من الرصيد
        $balance = $employee->leaveBalance;
        if ($balance && $request->leave_type !== 'unpaid' && $request->leave_type !== 'maternity') {
            $field = $request->leave_type . '_remaining';
            $remaining = match($request->leave_type) {
                'annual'    => $balance->annualRemaining(),
                'sick'      => $balance->sickRemaining(),
                'emergency' => $balance->emergencyRemaining(),
                default     => 999,
            };
            if ($days > $remaining) {
                return back()->withErrors(['days' => "رصيد الإجازة غير كافٍ. المتاح: {$remaining} يوم، المطلوب: {$days} أيام."]);
            }
        }

        LeaveRequest::create([
            'employee_id' => $employee->id,
            'leave_type'  => $request->leave_type,
            'start_date'  => $request->start_date,
            'end_date'    => $request->end_date,
            'days_count'  => $days,
            'notes'       => $request->notes,
        ]);

        return redirect()->route('employee.leaves')->with('success', 'تم تقديم طلب الإجازة بنجاح. سيتم إشعارك بالقرار قريباً.');
    }
}
