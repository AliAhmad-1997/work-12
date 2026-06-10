@extends('layouts.app')
@section('title', 'طلب إجازة')
@section('sidebar-nav')
<a href="{{ route('employee.dashboard') }}" class="sidebar-link"><i class="fas fa-home w-5"></i><span>الرئيسية</span></a>
<a href="{{ route('employee.payslips') }}" class="sidebar-link"><i class="fas fa-file-invoice-dollar w-5"></i><span>كشف الراتب</span></a>
<a href="{{ route('employee.leaves') }}" class="sidebar-link active"><i class="fas fa-calendar-alt w-5"></i><span>الإجازات</span></a>
<a href="{{ route('employee.loans') }}" class="sidebar-link"><i class="fas fa-hand-holding-usd w-5"></i><span>السلف</span></a>
@endsection
@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('employee.leaves') }}" class="text-slate-400 hover:text-slate-600"><i class="fas fa-arrow-right"></i></a>
        <h1 class="text-2xl font-bold text-slate-800">تقديم طلب إجازة</h1>
    </div>

    @if($balance)
    <div class="grid grid-cols-3 gap-3 mb-6">
        <div class="bg-blue-50 rounded-xl p-3 text-center">
            <div class="text-xl font-bold text-blue-700">{{ $balance->annualRemaining() }}</div>
            <div class="text-xs text-blue-500">سنوية متبقية</div>
        </div>
        <div class="bg-emerald-50 rounded-xl p-3 text-center">
            <div class="text-xl font-bold text-emerald-700">{{ $balance->sickRemaining() }}</div>
            <div class="text-xs text-emerald-500">صحية متبقية</div>
        </div>
        <div class="bg-amber-50 rounded-xl p-3 text-center">
            <div class="text-xl font-bold text-amber-700">{{ $balance->emergencyRemaining() }}</div>
            <div class="text-xs text-amber-500">طارئة متبقية</div>
        </div>
    </div>
    @endif

    <div class="card">
        <form method="POST" action="{{ route('employee.leaves.store') }}">
            @csrf
            <div class="mb-5">
                <label class="block font-semibold text-slate-700 mb-2 text-sm">نوع الإجازة</label>
                <select name="leave_type" class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    <option value="">— اختر النوع —</option>
                    <option value="annual" {{ old('leave_type') == 'annual' ? 'selected' : '' }}>سنوية</option>
                    <option value="sick" {{ old('leave_type') == 'sick' ? 'selected' : '' }}>صحية</option>
                    <option value="emergency" {{ old('leave_type') == 'emergency' ? 'selected' : '' }}>طارئة</option>
                    <option value="maternity" {{ old('leave_type') == 'maternity' ? 'selected' : '' }}>أمومة / أبوة</option>
                    <option value="unpaid" {{ old('leave_type') == 'unpaid' ? 'selected' : '' }}>بدون راتب</option>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4 mb-5">
                <div>
                    <label class="block font-semibold text-slate-700 mb-2 text-sm">من تاريخ</label>
                    <input type="date" name="start_date" value="{{ old('start_date') }}" min="{{ now()->format('Y-m-d') }}"
                           class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-2 text-sm">إلى تاريخ</label>
                    <input type="date" name="end_date" value="{{ old('end_date') }}" min="{{ now()->format('Y-m-d') }}"
                           class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
            </div>
            <div class="mb-6">
                <label class="block font-semibold text-slate-700 mb-2 text-sm">ملاحظات (اختياري)</label>
                <textarea name="notes" rows="3" placeholder="سبب الإجازة أو أي تفاصيل إضافية..."
                          class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none">{{ old('notes') }}</textarea>
            </div>
            <div class="flex gap-3">
                <button type="submit" class="btn-primary flex-1">
                    <i class="fas fa-paper-plane ml-2"></i>إرسال الطلب
                </button>
                <a href="{{ route('employee.leaves') }}" class="flex-1 text-center border border-slate-300 text-slate-600 hover:bg-slate-50 font-semibold py-2.5 rounded-xl transition">
                    إلغاء
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
