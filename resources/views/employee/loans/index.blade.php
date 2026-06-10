@extends('layouts.app')
@section('title', 'السلف والقروض')
@section('sidebar-nav')
<a href="{{ route('employee.dashboard') }}" class="sidebar-link"><i class="fas fa-home w-5"></i><span>الرئيسية</span></a>
<a href="{{ route('employee.payslips') }}" class="sidebar-link"><i class="fas fa-file-invoice-dollar w-5"></i><span>كشف الراتب</span></a>
<a href="{{ route('employee.leaves') }}" class="sidebar-link"><i class="fas fa-calendar-alt w-5"></i><span>الإجازات</span></a>
<a href="{{ route('employee.loans') }}" class="sidebar-link active"><i class="fas fa-hand-holding-usd w-5"></i><span>السلف</span></a>
@endsection
@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-slate-800">السلف والقروض</h1>
        <a href="{{ route('employee.loans.create') }}" class="btn-primary">+ طلب سلفة</a>
    </div>
    <div class="card">
        @forelse($loans as $loan)
        <div class="border border-slate-200 rounded-xl p-5 mb-4 hover:border-blue-200 transition">
            <div class="flex items-start justify-between">
                <div>
                    <div class="font-bold text-slate-800 text-lg">{{ number_format($loan->amount) }} ل.س</div>
                    <div class="text-slate-500 text-sm mt-1">{{ $loan->months }} شهر — قسط {{ number_format($loan->monthly_deduction) }} ل.س/شهر</div>
                    @if($loan->reason)<div class="text-slate-400 text-xs mt-1">{{ $loan->reason }}</div>@endif
                </div>
                <span class="badge-{{ $loan->status }}">{{ $loan->statusLabel() }}</span>
            </div>
            @if($loan->status === 'approved')
            <div class="mt-4">
                <div class="flex justify-between text-xs text-slate-500 mb-1">
                    <span>المسدد: {{ $loan->paid_months }} شهر</span>
                    <span>المتبقي: {{ number_format($loan->remainingAmount()) }} ل.س</span>
                </div>
                <div class="h-2 bg-slate-100 rounded-full">
                    <div class="h-full bg-blue-500 rounded-full" style="width: {{ ($loan->paid_months / $loan->months) * 100 }}%"></div>
                </div>
            </div>
            @endif
        </div>
        @empty
        <p class="text-center py-10 text-slate-400">لا توجد طلبات سلف</p>
        @endforelse
        <div class="mt-4">{{ $loans->links() }}</div>
    </div>
</div>
@endsection
