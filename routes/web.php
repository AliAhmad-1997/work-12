<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Employee\DashboardController;
use App\Http\Controllers\Employee\PayslipController;
use App\Http\Controllers\Employee\LeaveController;
use App\Http\Controllers\Employee\LoanController;
use App\Http\Controllers\HR\HRDashboardController;
use App\Http\Controllers\HR\EmployeeManagementController;
use App\Http\Controllers\HR\PayrollController;
use App\Http\Controllers\HR\RequestsController;
use App\Http\Controllers\HR\ReportsController;

// ---- الصفحة الرئيسية ----
Route::get('/', fn() => redirect()->route('login'));

// ---- المصادقة ----
Route::middleware('guest:employee')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
});
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ---- لوحة الموظف ----
Route::middleware(['auth:employee', 'check.locked'])->prefix('employee')->name('employee.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // كشوفات الراتب
    Route::get('/payslips', [PayslipController::class, 'index'])->name('payslips');
    Route::get('/payslips/{payslip}', [PayslipController::class, 'show'])->name('payslips.show');
    Route::get('/payslips/{payslip}/pdf', [PayslipController::class, 'downloadPdf'])->name('payslips.pdf');

    // الإجازات
    Route::get('/leaves', [LeaveController::class, 'index'])->name('leaves');
    Route::get('/leaves/create', [LeaveController::class, 'create'])->name('leaves.create');
    Route::post('/leaves', [LeaveController::class, 'store'])->name('leaves.store');

    // السلف
    Route::get('/loans', [LoanController::class, 'index'])->name('loans');
    Route::get('/loans/create', [LoanController::class, 'create'])->name('loans.create');
    Route::post('/loans', [LoanController::class, 'store'])->name('loans.store');
});

// ---- لوحة HR والإدارة ----
Route::middleware(['auth:employee', 'check.locked', 'role.hr'])->prefix('hr')->name('hr.')->group(function () {
    Route::get('/dashboard', [HRDashboardController::class, 'index'])->name('dashboard');

    // إدارة الموظفين
    Route::resource('employees', EmployeeManagementController::class);
    Route::patch('/employees/{employee}/toggle-status', [EmployeeManagementController::class, 'toggleStatus'])->name('employees.toggle-status');

    // الرواتب
    Route::get('/payroll', [PayrollController::class, 'index'])->name('payroll');
    Route::get('/payroll/template', [PayrollController::class, 'downloadTemplate'])->name('payroll.template');
    Route::post('/payroll/upload', [PayrollController::class, 'upload'])->name('payroll.upload');

    // الطلبات
    Route::get('/requests', [RequestsController::class, 'index'])->name('requests');
    Route::patch('/requests/leave/{leave}/approve', [RequestsController::class, 'approveLeave'])->name('requests.leave.approve');
    Route::patch('/requests/leave/{leave}/reject', [RequestsController::class, 'rejectLeave'])->name('requests.leave.reject');
    Route::patch('/requests/loan/{loan}/approve', [RequestsController::class, 'approveLoan'])->name('requests.loan.approve');
    Route::patch('/requests/loan/{loan}/reject', [RequestsController::class, 'rejectLoan'])->name('requests.loan.reject');

    // التقارير
    Route::get('/reports', [ReportsController::class, 'index'])->name('reports');
    Route::get('/reports/payroll/export', [ReportsController::class, 'exportPayroll'])->name('reports.payroll.export');
    Route::get('/reports/leaves/export', [ReportsController::class, 'exportLeaves'])->name('reports.leaves.export');
});
