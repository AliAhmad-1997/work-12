<?php
namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\LeaveBalance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EmployeeManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = Employee::query();
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('full_name', 'like', "%{$request->search}%")
                  ->orWhere('employee_number', 'like', "%{$request->search}%");
            });
        }
        if ($request->department) $query->where('department', $request->department);
        if ($request->status)     $query->where('status', $request->status);

        $employees   = $query->orderBy('employee_number')->paginate(15);
        $departments = Employee::distinct()->pluck('department');
        return view('hr.employees.index', compact('employees', 'departments'));
    }

    public function create() {
        $departments = Employee::distinct()->pluck('department');
        return view('hr.employees.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_number' => 'required|unique:employees',
            'full_name'       => 'required|string|max:100',
            'department'      => 'required|string|max:50',
            'job_title'       => 'required|string|max:100',
            'email'           => 'nullable|email|unique:employees',
            'hire_date'       => 'required|date',
            'role'            => 'required|in:employee,hr,admin',
        ]);

        $emp = Employee::create([
            ...$request->only(['employee_number','full_name','department','job_title','email','phone','hire_date','role']),
            'password' => Hash::make('Pass@2024'),
            'status'   => 'active',
        ]);

        // إنشاء رصيد إجازات لهذا العام
        LeaveBalance::create([
            'employee_id'    => $emp->id,
            'year'           => now()->year,
            'annual_total'   => 21,
            'sick_total'     => 30,
            'emergency_total'=> 6,
        ]);

        return redirect()->route('hr.employees.index')
            ->with('success', "تم إضافة الموظف {$emp->full_name} بنجاح. كلمة المرور الافتراضية: Pass@2024");
    }

    public function edit(Employee $employee) {
        $departments = Employee::distinct()->pluck('department');
        return view('hr.employees.edit', compact('employee', 'departments'));
    }

    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'full_name'  => 'required|string|max:100',
            'department' => 'required|string|max:50',
            'job_title'  => 'required|string|max:100',
            'email'      => 'nullable|email|unique:employees,email,' . $employee->id,
        ]);

        $employee->update($request->only(['full_name','department','job_title','email','phone','hire_date','role']));

        if ($request->filled('new_password')) {
            $employee->update(['password' => Hash::make($request->new_password)]);
        }

        return redirect()->route('hr.employees.index')->with('success', 'تم تحديث بيانات الموظف');
    }

    public function toggleStatus(Employee $employee)
    {
        $newStatus = $employee->status === 'active' ? 'suspended' : 'active';
        $employee->update(['status' => $newStatus]);
        $label = $newStatus === 'active' ? 'تفعيل' : 'تعطيل';
        return back()->with('success', "تم {$label} حساب {$employee->full_name}");
    }

    public function destroy(Employee $employee) {
        // لا نحذف — نوقف فقط
        $employee->update(['status' => 'resigned']);
        return redirect()->route('hr.employees.index')->with('success', 'تم تحديد الموظف كمستقيل');
    }
}
