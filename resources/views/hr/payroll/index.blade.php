@extends('hr.layouts.hr')
@section('title', 'رفع الرواتب')
@section('page-title', 'رفع الرواتب الشهرية')
@section('content')
<div class="grid lg:grid-cols-2 gap-6">
    <!-- رفع ملف الرواتب -->
    <div class="card">
        <h2 class="font-bold text-slate-800 mb-2">رفع ملف الرواتب</h2>
        <p class="text-slate-500 text-sm mb-5">حمّل ملف CSV أو Excel بتنسيق الـ Template المعياري</p>

        <a href="{{ route('hr.payroll.template') }}" class="flex items-center gap-2 text-blue-600 hover:text-blue-800 text-sm font-semibold mb-5 border border-blue-200 rounded-xl px-4 py-2.5 hover:bg-blue-50 transition w-fit">
            <i class="fas fa-download"></i> تحميل Template الرواتب
        </a>

        <form method="POST" action="{{ route('hr.payroll.upload') }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label class="block font-semibold text-slate-700 mb-2 text-sm">الشهر</label>
                <input type="month" name="month" value="{{ now()->format('Y-m') }}"
                       class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>
            <div class="mb-5">
                <label class="block font-semibold text-slate-700 mb-2 text-sm">ملف الرواتب (CSV أو Excel)</label>
                <div class="border-2 border-dashed border-slate-300 rounded-xl p-6 text-center hover:border-blue-400 transition cursor-pointer" onclick="document.getElementById('payroll_file').click()">
                    <i class="fas fa-file-excel text-emerald-500 text-3xl mb-2"></i>
                    <div class="text-slate-600 text-sm font-semibold">اضغط لاختيار الملف</div>
                    <div class="text-slate-400 text-xs mt-1">CSV أو XLS أو XLSX — حتى 10MB</div>
                    <div id="file-name" class="text-blue-600 text-xs mt-2 font-semibold hidden"></div>
                </div>
                <input type="file" id="payroll_file" name="payroll_file" accept=".csv,.xlsx,.xls" class="hidden"
                       onchange="document.getElementById('file-name').textContent = this.files[0].name; document.getElementById('file-name').classList.remove('hidden')">
            </div>
            <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 rounded-xl transition">
                <i class="fas fa-upload ml-2"></i>رفع ومعالجة الرواتب
            </button>
        </form>
    </div>

    <!-- سجل الرفع -->
    <div class="card">
        <h2 class="font-bold text-slate-800 mb-4">سجل الرواتب المرفوعة</h2>
        <div class="space-y-3">
            @forelse($months as $m)
            <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl">
                <div>
                    <div class="font-semibold text-slate-800 text-sm">{{ \Carbon\Carbon::parse($m->month)->format('F Y') }}</div>
                    <div class="text-slate-500 text-xs">{{ $m->count }} موظف — {{ number_format($m->total) }} ل.س</div>
                </div>
                <a href="{{ route('hr.reports.payroll.export', ['month' => \Carbon\Carbon::parse($m->month)->format('Y-m')]) }}"
                   class="text-blue-500 hover:text-blue-700 text-xs font-semibold">
                    <i class="fas fa-download"></i> تصدير
                </a>
            </div>
            @empty
            <p class="text-slate-400 text-sm text-center py-6">لا توجد رواتب مرفوعة بعد</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
