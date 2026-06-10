@extends('layouts.app')
@section('title', 'طلب سلفة')
@section('sidebar-nav')
<a href="{{ route('employee.dashboard') }}" class="sidebar-link"><i class="fas fa-home w-5"></i><span>الرئيسية</span></a>
<a href="{{ route('employee.payslips') }}" class="sidebar-link"><i class="fas fa-file-invoice-dollar w-5"></i><span>كشف الراتب</span></a>
<a href="{{ route('employee.leaves') }}" class="sidebar-link"><i class="fas fa-calendar-alt w-5"></i><span>الإجازات</span></a>
<a href="{{ route('employee.loans') }}" class="sidebar-link active"><i class="fas fa-hand-holding-usd w-5"></i><span>السلف</span></a>
@endsection
@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('employee.loans') }}" class="text-slate-400 hover:text-slate-600"><i class="fas fa-arrow-right"></i></a>
        <h1 class="text-2xl font-bold text-slate-800">تقديم طلب سلفة</h1>
    </div>

    @if($hasActive)
    <div class="bg-amber-50 border border-amber-200 text-amber-800 px-4 py-4 rounded-xl mb-6">
        <i class="fas fa-exclamation-triangle ml-2"></i>
        لديك طلب سلفة نشط أو قيد الانتظار. لا يمكن تقديم طلب جديد حتى انتهاء التسديد.
    </div>
    @else
    <div class="card">
        @if($basicSalary > 0)
        <div class="bg-blue-50 rounded-xl p-4 mb-5 text-sm text-blue-700">
            <i class="fas fa-info-circle ml-2"></i>
            راتبك الأساسي: <strong>{{ number_format($basicSalary) }} ل.س</strong>
        </div>
        @endif
        <form method="POST" action="{{ route('employee.loans.store') }}" id="loan-form">
            @csrf
            <div class="mb-5">
                <label class="block font-semibold text-slate-700 mb-2 text-sm">المبلغ المطلوب (ل.س)</label>
                <input type="number" name="amount" id="amount" value="{{ old('amount') }}" min="10000" step="5000"
                       placeholder="مثال: 300000"
                       class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>
            <div class="mb-5">
                <label class="block font-semibold text-slate-700 mb-2 text-sm">عدد أشهر التسديد</label>
                <select name="months" id="months" class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    <option value="">— اختر —</option>
                    @foreach([3,6,9,12,18,24] as $m)
                    <option value="{{ $m }}" {{ old('months') == $m ? 'selected' : '' }}>{{ $m }} شهر</option>
                    @endforeach
                </select>
            </div>
            <!-- حساب القسط التلقائي -->
            <div id="calc-result" class="hidden bg-emerald-50 border border-emerald-200 rounded-xl p-4 mb-5 text-sm text-emerald-800">
                <i class="fas fa-calculator ml-2"></i>
                القسط الشهري: <strong id="monthly-amount">—</strong> ل.س
            </div>
            <div class="mb-6">
                <label class="block font-semibold text-slate-700 mb-2 text-sm">السبب (اختياري)</label>
                <textarea name="reason" rows="3" placeholder="سبب طلب السلفة..."
                          class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none">{{ old('reason') }}</textarea>
            </div>
            <div class="flex gap-3">
                <button type="submit" class="btn-primary flex-1"><i class="fas fa-paper-plane ml-2"></i>إرسال الطلب</button>
                <a href="{{ route('employee.loans') }}" class="flex-1 text-center border border-slate-300 text-slate-600 hover:bg-slate-50 font-semibold py-2.5 rounded-xl transition">إلغاء</a>
            </div>
        </form>
    </div>
    @endif
</div>
<script>
document.getElementById('amount')?.addEventListener('input', calcMonthly);
document.getElementById('months')?.addEventListener('change', calcMonthly);
function calcMonthly() {
    const amount = parseFloat(document.getElementById('amount').value);
    const months = parseInt(document.getElementById('months').value);
    const div = document.getElementById('calc-result');
    if (amount > 0 && months > 0) {
        const monthly = Math.round(amount / months);
        document.getElementById('monthly-amount').textContent = monthly.toLocaleString('ar-SA');
        div.classList.remove('hidden');
    } else { div.classList.add('hidden'); }
}
</script>
@endsection
