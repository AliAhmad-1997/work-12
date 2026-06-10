@extends('layouts.app')
@section('title', 'لوحتي — مصفاة حمص')

@section('sidebar-nav')
<a href="{{ route('employee.dashboard') }}" class="sidebar-link active">
    <i class="fas fa-home w-5"></i><span>الرئيسية</span>
</a>
<a href="{{ route('employee.payslips') }}" class="sidebar-link">
    <i class="fas fa-file-invoice-dollar w-5"></i><span>كشف الراتب</span>
</a>
<a href="{{ route('employee.leaves') }}" class="sidebar-link">
    <i class="fas fa-calendar-alt w-5"></i><span>الإجازات</span>
</a>
<a href="{{ route('employee.loans') }}" class="sidebar-link">
    <i class="fas fa-hand-holding-usd w-5"></i><span>السلف والقروض</span>
</a>
@endsection

@section('content')
<div class="max-w-5xl mx-auto">

    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">أهلاً، {{ $employee->full_name }} 👋</h1>
        <p class="text-slate-500 text-sm mt-1">{{ $employee->job_title }} — {{ $employee->department }}</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <!-- الراتب الصافي -->
        <div class="card text-center">
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-money-bill-wave text-blue-600 text-xl"></i>
            </div>
            <div class="text-2xl font-bold text-slate-800">
                {{ $latestPayslip ? number_format($latestPayslip->net_salary) : '—' }}
            </div>
            <div class="text-slate-500 text-xs mt-1">الراتب الصافي (ل.س)</div>
            @if($latestPayslip)
            <div class="text-blue-500 text-xs mt-1">{{ $latestPayslip->month->format('F Y') }}</div>
            @endif
        </div>

        <!-- رصيد الإجازة السنوية -->
        <div class="card text-center">
            <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-umbrella-beach text-emerald-600 text-xl"></i>
            </div>
            <div class="text-2xl font-bold text-slate-800">
                {{ $leaveBalance ? $leaveBalance->annualRemaining() : '—' }}
            </div>
            <div class="text-slate-500 text-xs mt-1">أيام إجازة متبقية</div>
        </div>

        <!-- طلبات معلقة -->
        <div class="card text-center">
            <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-clock text-amber-600 text-xl"></i>
            </div>
            <div class="text-2xl font-bold text-slate-800">{{ $pendingLeaves + $pendingLoans }}</div>
            <div class="text-slate-500 text-xs mt-1">طلبات قيد الانتظار</div>
        </div>

        <!-- سنوات الخدمة -->
        <div class="card text-center">
            <div class="w-12 h-12 bg-violet-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-award text-violet-600 text-xl"></i>
            </div>
            <div class="text-2xl font-bold text-slate-800">
                {{ $employee->hire_date->diffInYears(now()) }}
            </div>
            <div class="text-slate-500 text-xs mt-1">سنوات الخدمة</div>
        </div>
    </div>

    <div class="grid lg:grid-cols-2 gap-6">

        <!-- آخر كشف راتب -->
        <div class="card">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-bold text-slate-800">آخر كشف راتب</h2>
                <a href="{{ route('employee.payslips') }}" class="text-blue-500 text-sm hover:underline">عرض الكل</a>
            </div>
            @if($latestPayslip)
            <div class="space-y-3">
                <div class="flex justify-between text-sm py-2 border-b border-slate-100">
                    <span class="text-slate-500">الراتب الأساسي</span>
                    <span class="font-semibold">{{ number_format($latestPayslip->basic_salary) }} ل.س</span>
                </div>
                <div class="flex justify-between text-sm py-2 border-b border-slate-100">
                    <span class="text-slate-500">التعويضات</span>
                    <span class="font-semibold text-emerald-600">+ {{ number_format($latestPayslip->allowances) }}</span>
                </div>
                <div class="flex justify-between text-sm py-2 border-b border-slate-100">
                    <span class="text-slate-500">الاستقطاعات</span>
                    <span class="font-semibold text-red-500">- {{ number_format($latestPayslip->deductions) }}</span>
                </div>
                <div class="flex justify-between text-sm py-2 bg-blue-50 rounded-lg px-3">
                    <span class="font-bold text-slate-800">الصافي</span>
                    <span class="font-bold text-blue-700 text-base">{{ number_format($latestPayslip->net_salary) }} ل.س</span>
                </div>
            </div>
            <a href="{{ route('employee.payslips.pdf', $latestPayslip) }}" class="mt-4 flex items-center justify-center gap-2 w-full border border-blue-200 text-blue-600 hover:bg-blue-50 py-2.5 rounded-xl text-sm font-semibold transition">
                <i class="fas fa-download"></i> تحميل PDF
            </a>
            @else
            <p class="text-slate-400 text-sm text-center py-8">لا توجد كشوفات راتب بعد</p>
            @endif
        </div>

        <!-- رصيد الإجازات -->
        <div class="card">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-bold text-slate-800">رصيد الإجازات {{ now()->year }}</h2>
                <a href="{{ route('employee.leaves.create') }}" class="btn-primary text-sm py-1.5">+ طلب إجازة</a>
            </div>
            @if($leaveBalance)
            <div class="space-y-4">
                @php
                    $types = [
                        ['label' => 'سنوية', 'used' => $leaveBalance->annual_used, 'total' => $leaveBalance->annual_total, 'color' => 'blue'],
                        ['label' => 'صحية', 'used' => $leaveBalance->sick_used, 'total' => $leaveBalance->sick_total, 'color' => 'emerald'],
                        ['label' => 'طارئة', 'used' => $leaveBalance->emergency_used, 'total' => $leaveBalance->emergency_total, 'color' => 'amber'],
                    ];
                @endphp
                @foreach($types as $t)
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-slate-600">{{ $t['label'] }}</span>
                        <span class="font-semibold">{{ $t['total'] - $t['used'] }} / {{ $t['total'] }} يوم</span>
                    </div>
                    <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-{{ $t['color'] }}-500 rounded-full transition-all"
                             style="width: {{ $t['total'] > 0 ? (($t['total'] - $t['used']) / $t['total']) * 100 : 0 }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-slate-400 text-sm text-center py-8">لا توجد بيانات إجازات</p>
            @endif
        </div>

    </div>
</div>
@endsection
