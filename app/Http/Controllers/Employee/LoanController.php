<?php
namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\LoanRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoanController extends Controller
{
    public function index()
    {
        $employee = Auth::guard('employee')->user();
        $loans    = $employee->loanRequests()->orderByDesc('created_at')->paginate(10);
        return view('employee.loans.index', compact('loans'));
    }

    public function create()
    {
        $employee   = Auth::guard('employee')->user();
        $basicSalary = $employee->latestPayslip()?->basic_salary ?? 0;

        // التحقق: لا يوجد طلب معلق أو قرض نشط
        $hasActive = $employee->loanRequests()
            ->whereIn('status', ['pending', 'approved'])
            ->where(function($q) {
                $q->where('status', 'pending')
                  ->orWhere(function($q2) {
                      $q2->where('status', 'approved')
                         ->whereColumn('paid_months', '<', 'months');
                  });
            })->exists();

        return view('employee.loans.create', compact('employee', 'basicSalary', 'hasActive'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:10000|max:5000000',
            'months' => 'required|integer|min:1|max:24',
            'reason' => 'nullable|string|max:500',
        ], [
            'amount.required' => 'المبلغ المطلوب',
            'amount.min'      => 'الحد الأدنى للسلفة 10,000 ل.س',
            'months.required' => 'عدد أشهر التسديد مطلوب',
        ]);

        $employee         = Auth::guard('employee')->user();
        $monthlyDeduction = round($request->amount / $request->months);

        LoanRequest::create([
            'employee_id'       => $employee->id,
            'amount'            => $request->amount,
            'months'            => $request->months,
            'monthly_deduction' => $monthlyDeduction,
            'reason'            => $request->reason,
        ]);

        return redirect()->route('employee.loans')->with('success', 'تم تقديم طلب السلفة بنجاح. القسط الشهري: ' . number_format($monthlyDeduction) . ' ل.س');
    }
}
