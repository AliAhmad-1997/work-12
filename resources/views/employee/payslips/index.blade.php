@extends('layouts.app')
@section('title', 'كشوفات الراتب')
@section('sidebar-nav')
<a href="{{ route('employee.dashboard') }}" class="sidebar-link"><i class="fas fa-home w-5"></i><span>الرئيسية</span></a>
<a href="{{ route('employee.payslips') }}" class="sidebar-link active"><i class="fas fa-file-invoice-dollar w-5"></i><span>كشف الراتب</span></a>
<a href="{{ route('employee.leaves') }}" class="sidebar-link"><i class="fas fa-calendar-alt w-5"></i><span>الإجازات</span></a>
<a href="{{ route('employee.loans') }}" class="sidebar-link"><i class="fas fa-hand-holding-usd w-5"></i><span>السلف</span></a>
@endsection
@section('content')
<div class="max-w-4xl mx-auto">
    <h1 class="text-2xl font-bold text-slate-800 mb-6">كشوفات الراتب</h1>
    <div class="card">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200">
                        <th class="text-right py-3 px-4 text-slate-500 font-semibold">الشهر</th>
                        <th class="text-right py-3 px-4 text-slate-500 font-semibold">الأساسي</th>
                        <th class="text-right py-3 px-4 text-slate-500 font-semibold">التعويضات</th>
                        <th class="text-right py-3 px-4 text-slate-500 font-semibold">الاستقطاعات</th>
                        <th class="text-right py-3 px-4 text-slate-500 font-semibold">الصافي</th>
                        <th class="py-3 px-4"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($payslips as $p)
                    <tr class="hover:bg-slate-50">
                        <td class="py-3 px-4 font-semibold text-slate-800">{{ $p->month->format('F Y') }}</td>
                        <td class="py-3 px-4 text-slate-600">{{ number_format($p->basic_salary) }}</td>
                        <td class="py-3 px-4 text-emerald-600">+{{ number_format($p->allowances) }}</td>
                        <td class="py-3 px-4 text-red-500">-{{ number_format($p->deductions) }}</td>
                        <td class="py-3 px-4 font-bold text-blue-700">{{ number_format($p->net_salary) }}</td>
                        <td class="py-3 px-4">
                            <a href="{{ route('employee.payslips.pdf', $p) }}" class="text-blue-500 hover:text-blue-700">
                                <i class="fas fa-download"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-10 text-slate-400">لا توجد كشوفات بعد</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $payslips->links() }}</div>
    </div>
</div>
@endsection
