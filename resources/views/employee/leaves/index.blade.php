@extends('layouts.app')
@section('title', 'إجازاتي')
@section('sidebar-nav')
<a href="{{ route('employee.dashboard') }}" class="sidebar-link"><i class="fas fa-home w-5"></i><span>الرئيسية</span></a>
<a href="{{ route('employee.payslips') }}" class="sidebar-link"><i class="fas fa-file-invoice-dollar w-5"></i><span>كشف الراتب</span></a>
<a href="{{ route('employee.leaves') }}" class="sidebar-link active"><i class="fas fa-calendar-alt w-5"></i><span>الإجازات</span></a>
<a href="{{ route('employee.loans') }}" class="sidebar-link"><i class="fas fa-hand-holding-usd w-5"></i><span>السلف</span></a>
@endsection
@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-slate-800">إجازاتي</h1>
        <a href="{{ route('employee.leaves.create') }}" class="btn-primary">+ طلب جديد</a>
    </div>
    <div class="card">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200">
                        <th class="text-right py-3 px-4 text-slate-500 font-semibold">النوع</th>
                        <th class="text-right py-3 px-4 text-slate-500 font-semibold">من</th>
                        <th class="text-right py-3 px-4 text-slate-500 font-semibold">إلى</th>
                        <th class="text-right py-3 px-4 text-slate-500 font-semibold">الأيام</th>
                        <th class="text-right py-3 px-4 text-slate-500 font-semibold">الحالة</th>
                        <th class="text-right py-3 px-4 text-slate-500 font-semibold">ملاحظة</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($leaves as $l)
                    <tr class="hover:bg-slate-50">
                        <td class="py-3 px-4 font-semibold">{{ \App\Models\LeaveRequest::typeLabel($l->leave_type) }}</td>
                        <td class="py-3 px-4 text-slate-600">{{ $l->start_date->format('d/m/Y') }}</td>
                        <td class="py-3 px-4 text-slate-600">{{ $l->end_date->format('d/m/Y') }}</td>
                        <td class="py-3 px-4 font-semibold">{{ $l->days_count }}</td>
                        <td class="py-3 px-4">
                            <span class="badge-{{ $l->status }}">{{ $l->statusLabel() }}</span>
                        </td>
                        <td class="py-3 px-4 text-slate-500 text-xs">{{ $l->rejection_reason ?? '—' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-10 text-slate-400">لا توجد طلبات إجازة</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $leaves->links() }}</div>
    </div>
</div>
@endsection
