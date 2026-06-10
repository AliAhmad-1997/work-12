<?php
namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Payslip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class PayrollController extends Controller
{
    public function index()
    {
        $months = Payslip::selectRaw('DATE_FORMAT(month, "%Y-%m") as month_key, month, COUNT(*) as count, SUM(net_salary) as total')
            ->groupBy('month_key', 'month')
            ->orderByDesc('month')
            ->paginate(12);
        return view('hr.payroll.index', compact('months'));
    }

    public function downloadTemplate()
    {
        // إنشاء Template Excel للتحميل
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="payroll_template_' . now()->format('Y_m') . '.csv"',
        ];

        $columns = ['employee_number', 'basic_salary', 'allowances', 'overtime', 'deductions', 'notes'];
        $sample  = ['EMP001', '450000', '80000', '15000', '10000', 'ملاحظة اختيارية'];

        $callback = function() use ($columns, $sample) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM for Arabic
            fputcsv($file, $columns);
            fputcsv($file, $sample);
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function upload(Request $request)
    {
        $request->validate([
            'payroll_file' => 'required|file|mimes:csv,xlsx,xls|max:10240',
            'month'        => 'required|date_format:Y-m',
        ], [
            'payroll_file.required' => 'الملف مطلوب',
            'payroll_file.mimes'    => 'يجب أن يكون الملف CSV أو Excel',
            'month.required'        => 'الشهر مطلوب',
        ]);

        $file      = $request->file('payroll_file');
        $monthDate = $request->month . '-01';
        $hrId      = Auth::guard('employee')->id();
        $processed = 0;
        $errors    = [];

        // قراءة CSV
        $handle = fopen($file->getRealPath(), 'r');
        $header = fgetcsv($handle); // تخطي الـ header

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) < 5) continue;
            [$empNum, $basic, $allow, $overtime, $deductions, $notes] = array_pad($row, 6, '');

            $employee = Employee::where('employee_number', trim($empNum))->first();
            if (!$employee) {
                $errors[] = "رقم موظف غير موجود: {$empNum}";
                continue;
            }

            $net = floatval($basic) + floatval($allow) + floatval($overtime) - floatval($deductions);

            Payslip::updateOrCreate(
                ['employee_id' => $employee->id, 'month' => $monthDate],
                [
                    'basic_salary'   => floatval($basic),
                    'allowances'     => floatval($allow),
                    'overtime'       => floatval($overtime),
                    'deductions'     => floatval($deductions),
                    'loan_deduction' => 0,
                    'net_salary'     => $net,
                    'notes'          => $notes,
                    'uploaded_by'    => $hrId,
                ]
            );
            $processed++;
        }
        fclose($handle);

        $msg = "تم معالجة {$processed} موظف بنجاح لشهر {$request->month}.";
        if ($errors) $msg .= " أخطاء: " . implode(' | ', array_slice($errors, 0, 3));

        return back()->with('success', $msg);
    }
}
