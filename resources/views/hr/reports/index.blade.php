@extends('hr.layouts.hr')
@section('title', 'التقارير')
@section('page-title', 'التقارير والإحصائيات')
@section('content')
<div class="grid lg:grid-cols-3 gap-4 mb-6">
    <div class="card text-center">
        <i class="fas fa-umbrella-beach text-blue-500 text-2xl mb-2"></i>
        <div class="text-2xl font-bold text-slate-800">{{ $leaveStats?->annual ?? 0 }}</div>
        <div class="text-slate-500 text-xs mt-1">أيام إجازة سنوية مستخدمة</div>
    </div>
    <div class="card text-center">
        <i class="fas fa-hospital text-emerald-500 text-2xl mb-2"></i>
        <div class="text-2xl font-bold text-slate-800">{{ $leaveStats?->sick ?? 0 }}</div>
        <div class="text-slate-500 text-xs mt-1">أيام إجازة صحية</div>
    </div>
    <div class="card text-center">
        <i class="fas fa-exclamation-circle text-amber-500 text-2xl mb-2"></i>
        <div class="text-2xl font-bold text-slate-800">{{ $leaveStats?->emergency ?? 0 }}</div>
        <div class="text-slate-500 text-xs mt-1">أيام إجازة طارئة</div>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-6">
    <div class="card">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-slate-800">تصدير الرواتب</h2>
        </div>
        <form method="GET" action="{{ route('hr.reports.payroll.export') }}" class="flex gap-3">
            <input type="month" name="month" value="{{ now()->format('Y-m') }}"
                   class="flex-1 border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition">
                <i class="fas fa-download ml-1"></i>تصدير CSV
            </button>
        </form>
        <div class="mt-5 space-y-2">
            @foreach($payrollSummary as $p)
            <div class="flex justify-between items-center py-2 border-b border-slate-100 text-sm">
                <span class="text-slate-700 font-semibold">{{ \Carbon\Carbon::parse($p->m . '-01')->format('F Y') }}</span>
                <span class="text-slate-500">{{ $p->count }} موظف — {{ number_format($p->total) }} ل.س</span>
            </div>
            @endforeach
        </div>
    </div>

    <div class="card">
        <h2 class="font-bold text-slate-800 mb-4">تصدير الإجازات</h2>
        <a href="{{ route('hr.reports.leaves.export') }}" class="flex items-center justify-center gap-2 w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-3 rounded-xl transition">
            <i class="fas fa-download"></i>تصدير رصيد إجازات {{ now()->year }}
        </a>
    </div>
</div>
@endsection
