@extends('hr.layouts.hr')
@section('title', 'إضافة موظف')
@section('page-title', 'إضافة موظف جديد')
@section('content')
<div class="max-w-2xl">
<div class="card">
<form method="POST" action="{{ route('hr.employees.store') }}">
@csrf
<div class="grid grid-cols-2 gap-4 mb-4">
    <div>
        <label class="block font-semibold text-slate-700 mb-2 text-sm">الرقم الوظيفي *</label>
        <input type="text" name="employee_number" value="{{ old('employee_number') }}" required
               class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
    </div>
    <div>
        <label class="block font-semibold text-slate-700 mb-2 text-sm">الاسم الكامل *</label>
        <input type="text" name="full_name" value="{{ old('full_name') }}" required
               class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
    </div>
    <div>
        <label class="block font-semibold text-slate-700 mb-2 text-sm">القسم *</label>
        <input type="text" name="department" value="{{ old('department') }}" list="depts" required
               class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
        <datalist id="depts">@foreach($departments as $d)<option value="{{ $d }}">@endforeach</datalist>
    </div>
    <div>
        <label class="block font-semibold text-slate-700 mb-2 text-sm">المسمى الوظيفي *</label>
        <input type="text" name="job_title" value="{{ old('job_title') }}" required
               class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
    </div>
    <div>
        <label class="block font-semibold text-slate-700 mb-2 text-sm">البريد الإلكتروني</label>
        <input type="email" name="email" value="{{ old('email') }}"
               class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
    </div>
    <div>
        <label class="block font-semibold text-slate-700 mb-2 text-sm">رقم الهاتف</label>
        <input type="text" name="phone" value="{{ old('phone') }}"
               class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
    </div>
    <div>
        <label class="block font-semibold text-slate-700 mb-2 text-sm">تاريخ التعيين *</label>
        <input type="date" name="hire_date" value="{{ old('hire_date') }}" required
               class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
    </div>
    <div>
        <label class="block font-semibold text-slate-700 mb-2 text-sm">الصلاحية</label>
        <select name="role" class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="employee">موظف</option>
            <option value="hr">موارد بشرية</option>
            <option value="admin">مدير نظام</option>
        </select>
    </div>
</div>
<div class="bg-amber-50 border border-amber-200 rounded-xl p-3 mb-5 text-xs text-amber-700">
    <i class="fas fa-info-circle ml-1"></i>
    كلمة المرور الافتراضية: <strong>Pass@2024</strong> — يجب تغييرها عند أول دخول
</div>
<div class="flex gap-3">
    <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl transition">
        <i class="fas fa-plus ml-2"></i>إضافة الموظف
    </button>
    <a href="{{ route('hr.employees.index') }}" class="flex-1 text-center border border-slate-300 text-slate-600 hover:bg-slate-50 font-semibold py-3 rounded-xl transition">إلغاء</a>
</div>
</form>
</div>
</div>
@endsection
