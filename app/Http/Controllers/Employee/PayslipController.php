<?php
namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Payslip;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class PayslipController extends Controller
{
    public function index()
    {
        $payslips = Auth::guard('employee')->user()
            ->payslips()->orderByDesc('month')->paginate(12);
        return view('employee.payslips.index', compact('payslips'));
    }

    public function show(Payslip $payslip)
    {
        $this->authorizePayslip($payslip);
        $employee = Auth::guard('employee')->user();
        return view('employee.payslips.show', compact('payslip', 'employee'));
    }

    public function downloadPdf(Payslip $payslip)
    {
        $this->authorizePayslip($payslip);
        $employee = Auth::guard('employee')->user();
        $pdf = Pdf::loadView('employee.payslips.pdf', compact('payslip', 'employee'));
        $filename = "payslip_{$employee->employee_number}_{$payslip->month->format('Y-m')}.pdf";
        return $pdf->download($filename);
    }

    private function authorizePayslip(Payslip $payslip): void
    {
        if ($payslip->employee_id !== Auth::guard('employee')->id()) {
            abort(403);
        }
    }
}
