<?php
namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Payslip;
use App\Models\LeaveBalance;
use Illuminate\Http\Request;

class ReportsController extends Controller
{
    public function index()
    {
        $payrollSummary = Payslip::selectRaw('DATE_FORMAT(month, "%Y-%m") as m, SUM(net_salary) as total, COUNT(*) as count')
            ->groupBy('m')->orderByDesc('m')->take(6)->get();

        $leaveStats = LeaveBalance::where('year', now()->year)
            ->selectRaw('SUM(annual_used) as annual, SUM(sick_used) as sick, SUM(emergency_used) as emergency')
            ->first();

        return view('hr.reports.index', compact('payrollSummary', 'leaveStats'));
    }

    public function exportPayroll(Request $request)
    {
        $month = $request->month ?? now()->format('Y-m');
        $payslips = Payslip::with('employee')
            ->where('month', $month . '-01')
            ->get();

        $headers = ['Content-Type' => 'text/csv; charset=UTF-8', 'Content-Disposition' => "attachment; filename=payroll_{$month}.csv"];
        $callback = function() use ($payslips) {
            $f = fopen('php://output', 'w');
            fprintf($f, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($f, ['الرقم الوظيفي', 'الاسم', 'القسم', 'الأساسي', 'التعويضات', 'الإضافي', 'الاستقطاعات', 'الصافي']);
            foreach ($payslips as $p) {
                fputcsv($f, [
                    $p->employee->employee_number, $p->employee->full_name, $p->employee->department,
                    $p->basic_salary, $p->allowances, $p->overtime, $p->deductions, $p->net_salary,
                ]);
            }
            fclose($f);
        };
        return response()->stream($callback, 200, $headers);
    }

    public function exportLeaves()
    {
        $balances = LeaveBalance::with('employee')->where('year', now()->year)->get();
        $headers  = ['Content-Type' => 'text/csv; charset=UTF-8', 'Content-Disposition' => 'attachment; filename=leaves_' . now()->year . '.csv'];
        $callback = function() use ($balances) {
            $f = fopen('php://output', 'w');
            fprintf($f, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($f, ['الرقم الوظيفي', 'الاسم', 'القسم', 'سنوية مستخدمة', 'سنوية متبقية', 'صحية مستخدمة', 'طارئة مستخدمة']);
            foreach ($balances as $b) {
                fputcsv($f, [
                    $b->employee->employee_number, $b->employee->full_name, $b->employee->department,
                    $b->annual_used, $b->annualRemaining(), $b->sick_used, $b->emergency_used,
                ]);
            }
            fclose($f);
        };
        return response()->stream($callback, 200, $headers);
    }
}
