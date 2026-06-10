<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Employee;
use App\Models\Payslip;
use App\Models\LeaveBalance;
use App\Models\LeaveRequest;
use App\Models\LoanRequest;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ---- موظفو الإدارة ----
        $admin = Employee::create([
            'employee_number' => 'ADM001',
            'full_name'       => 'محمد أحمد الخطيب',
            'department'      => 'تقنية المعلومات',
            'job_title'       => 'مدير النظام',
            'email'           => 'admin@homs-refinery.sy',
            'phone'           => '0933000001',
            'hire_date'       => '2010-03-15',
            'status'          => 'active',
            'password'        => Hash::make('Admin@2024'),
            'role'            => 'admin',
        ]);

        $hr = Employee::create([
            'employee_number' => 'HR001',
            'full_name'       => 'سمر علي الزعبي',
            'department'      => 'الموارد البشرية',
            'job_title'       => 'مسؤولة الموارد البشرية',
            'email'           => 'hr@homs-refinery.sy',
            'phone'           => '0933000002',
            'hire_date'       => '2012-06-01',
            'status'          => 'active',
            'password'        => Hash::make('HR@2024'),
            'role'            => 'hr',
        ]);

        // ---- موظفون عاديون ----
        $employees_data = [
            ['EMP001', 'خالد محمود السيد',    'الإنتاج',          'مهندس تكرير',       '0933100001', '2015-01-10', 450000, 80000],
            ['EMP002', 'فاطمة حسن نور',       'المحاسبة',         'محاسبة أولى',       '0933100002', '2016-03-20', 380000, 60000],
            ['EMP003', 'عمر يوسف الحموي',     'الصيانة',          'فني صيانة',         '0933100003', '2018-07-05', 320000, 50000],
            ['EMP004', 'رنا سليم بكري',       'المختبرات',        'كيميائية',          '0933100004', '2017-09-12', 400000, 70000],
            ['EMP005', 'وسيم نادر قاسم',      'الأمن والسلامة',   'مسؤول سلامة',      '0933100005', '2014-11-30', 360000, 55000],
            ['EMP006', 'هند إبراهيم ملص',     'الإنتاج',          'مشغّل وحدة',        '0933100006', '2019-02-14', 300000, 45000],
            ['EMP007', 'باسل طارق عوض',       'الهندسة',          'مهندس ميكانيكي',    '0933100007', '2013-05-22', 480000, 90000],
            ['EMP008', 'ليلى جمال حداد',      'الموارد البشرية',  'موظفة شؤون',        '0933100008', '2020-08-01', 280000, 40000],
        ];

        $employees = [];
        foreach ($employees_data as $d) {
            $emp = Employee::create([
                'employee_number' => $d[0],
                'full_name'       => $d[1],
                'department'      => $d[2],
                'job_title'       => $d[3],
                'email'           => strtolower(str_replace(' ', '', $d[0])) . '@homs-refinery.sy',
                'phone'           => $d[4],
                'hire_date'       => $d[5],
                'status'          => 'active',
                'password'        => Hash::make('Pass@2024'),
                'role'            => 'employee',
            ]);
            $employees[] = ['model' => $emp, 'basic' => $d[6], 'allow' => $d[7]];

            // رصيد الإجازات لعام 2024
            LeaveBalance::create([
                'employee_id'      => $emp->id,
                'year'             => 2024,
                'annual_total'     => 21,
                'annual_used'      => rand(0, 10),
                'sick_total'       => 30,
                'sick_used'        => rand(0, 5),
                'emergency_total'  => 6,
                'emergency_used'   => rand(0, 2),
            ]);

            // رصيد الإجازات لعام 2025
            LeaveBalance::create([
                'employee_id'      => $emp->id,
                'year'             => 2025,
                'annual_total'     => 21,
                'annual_used'      => rand(0, 8),
                'sick_total'       => 30,
                'sick_used'        => rand(0, 3),
                'emergency_total'  => 6,
                'emergency_used'   => rand(0, 1),
            ]);
        }

        // ---- كشوفات الرواتب (12 شهراً لكل موظف) ----
        foreach ($employees as $e) {
            $emp   = $e['model'];
            $basic = $e['basic'];
            $allow = $e['allow'];

            for ($m = 1; $m <= 12; $m++) {
                $overtime   = rand(0, 30000);
                $deductions = rand(5000, 20000);
                $loan_ded   = 0;
                $net = $basic + $allow + $overtime - $deductions - $loan_ded;

                Payslip::create([
                    'employee_id'    => $emp->id,
                    'month'          => "2024-{$m}-01",
                    'basic_salary'   => $basic,
                    'allowances'     => $allow,
                    'overtime'       => $overtime,
                    'deductions'     => $deductions,
                    'loan_deduction' => $loan_ded,
                    'net_salary'     => $net,
                    'uploaded_by'    => $hr->id,
                ]);
            }

            // شهرين من 2025
            for ($m = 1; $m <= 2; $m++) {
                $net = $basic + $allow + rand(0, 25000) - rand(5000, 18000);
                Payslip::create([
                    'employee_id'    => $emp->id,
                    'month'          => "2025-{$m}-01",
                    'basic_salary'   => $basic,
                    'allowances'     => $allow,
                    'overtime'       => rand(0, 25000),
                    'deductions'     => rand(5000, 18000),
                    'loan_deduction' => 0,
                    'net_salary'     => $net,
                    'uploaded_by'    => $hr->id,
                ]);
            }
        }

        // ---- طلبات إجازات تجريبية ----
        LeaveRequest::create([
            'employee_id' => $employees[0]['model']->id,
            'leave_type'  => 'annual',
            'start_date'  => '2025-02-10',
            'end_date'    => '2025-02-14',
            'days_count'  => 5,
            'notes'       => 'إجازة عائلية',
            'status'      => 'approved',
            'reviewed_by' => $hr->id,
            'reviewed_at' => now(),
        ]);

        LeaveRequest::create([
            'employee_id' => $employees[1]['model']->id,
            'leave_type'  => 'sick',
            'start_date'  => '2025-02-20',
            'end_date'    => '2025-02-22',
            'days_count'  => 3,
            'status'      => 'pending',
        ]);

        LeaveRequest::create([
            'employee_id'      => $employees[2]['model']->id,
            'leave_type'       => 'annual',
            'start_date'       => '2025-03-01',
            'end_date'         => '2025-03-05',
            'days_count'       => 5,
            'status'           => 'rejected',
            'rejection_reason' => 'فترة ذروة الإنتاج، يرجى إعادة الجدولة',
            'reviewed_by'      => $hr->id,
            'reviewed_at'      => now(),
        ]);

        // ---- طلبات سلف تجريبية ----
        LoanRequest::create([
            'employee_id'      => $employees[3]['model']->id,
            'amount'           => 500000,
            'months'           => 10,
            'monthly_deduction'=> 50000,
            'reason'           => 'ترميم منزل',
            'status'           => 'approved',
            'paid_months'      => 2,
            'reviewed_by'      => $hr->id,
            'reviewed_at'      => now(),
        ]);

        LoanRequest::create([
            'employee_id'      => $employees[4]['model']->id,
            'amount'           => 300000,
            'months'           => 6,
            'monthly_deduction'=> 50000,
            'reason'           => 'مصاريف طبية',
            'status'           => 'pending',
        ]);

        $this->command->info('✅ تم إنشاء البيانات التجريبية بنجاح');
        $this->command->info('👤 Admin: ADM001 / Admin@2024');
        $this->command->info('👤 HR:    HR001  / HR@2024');
        $this->command->info('👤 موظف:  EMP001 / Pass@2024');
    }
}
