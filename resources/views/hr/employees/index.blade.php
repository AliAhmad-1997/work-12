@extends('hr.layouts.hr')
@section('title', 'إدارة الموظفين')
@section('page-title', 'إدارة الموظفين')
@section('content')
<div class="flex items-center justify-between mb-6">
    <div></div>
    <a href="{{ route('hr.employees.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-xl text-sm transition">
        <i class="fas fa-plus ml-2"></i>إضافة موظف
    </a>
</div>

<!-- فلتر البحث -->
<div class="card mb-6">
    <form method="GET" class="flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="بحث بالاسم أو الرقم..."
               class="flex-1 min-w-48 border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
        <select name="department" class="border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">كل الأقسام</option>
            @foreach($departments as $d)
            <option value="{{ $d }}" {{ request('department') == $d ? 'selected' : '' }}>{{ $d }}</option>
            @endforeach
        </select>
        <select name="status" class="border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">كل الحالات</option>
            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>نشط</option>
            <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>موقوف</option>
            <option value="resigned" {{ request('status') == 'resigned' ? 'selected' : '' }}>مستقيل</option>
        </select>
        <button type="submit" class="bg-slate-700 text-white px-5 py-2.5 rounded-xl text-sm hover:bg-slate-800 transition">بحث</button>
        <a href="{{ route('hr.employees.index') }}" class="border border-slate-300 text-slate-600 px-4 py-2.5 rounded-xl text-sm hover:bg-slate-50 transition">مسح</a>
    </form>
</div>

<div class="card">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-slate-200">
                    <th class="text-right py-3 px-4 text-slate-500 font-semibold">الرقم</th>
                    <th class="text-right py-3 px-4 text-slate-500 font-semibold">الاسم</th>
                    <th class="text-right py-3 px-4 text-slate-500 font-semibold">القسم</th>
                    <th class="text-right py-3 px-4 text-slate-500 font-semibold">المسمى</th>
                    <th class="text-right py-3 px-4 text-slate-500 font-semibold">الحالة</th>
                    <th class="py-3 px-4 text-slate-500 font-semibold">إجراءات</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($employees as $emp)
                <tr class="hover:bg-slate-50">
                    <td class="py-3 px-4 font-mono text-slate-600 text-xs">{{ $emp->employee_number }}</td>
                    <td class="py-3 px-4 font-semibold text-slate-800">{{ $emp->full_name }}</td>
                    <td class="py-3 px-4 text-slate-600">{{ $emp->department }}</td>
                    <td class="py-3 px-4 text-slate-600 text-xs">{{ $emp->job_title }}</td>
                    <td class="py-3 px-4">
                        @if($emp->status === 'active')
                            <span class="bg-emerald-100 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-full">نشط</span>
                        @elseif($emp->status === 'suspended')
                            <span class="bg-amber-100 text-amber-700 text-xs font-semibold px-2.5 py-1 rounded-full">موقوف</span>
                        @else
                            <span class="bg-slate-100 text-slate-600 text-xs font-semibold px-2.5 py-1 rounded-full">مستقيل</span>
                        @endif
                    </td>
                    <td class="py-3 px-4">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('hr.employees.edit', $emp) }}" class="text-blue-500 hover:text-blue-700 text-xs font-semibold">تعديل</a>
                            <form method="POST" action="{{ route('hr.employees.toggle-status', $emp) }}">@csrf @method('PATCH')
                                <button class="text-xs font-semibold {{ $emp->status === 'active' ? 'text-amber-500 hover:text-amber-700' : 'text-emerald-500 hover:text-emerald-700' }}">
                                    {{ $emp->status === 'active' ? 'تعطيل' : 'تفعيل' }}
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-10 text-slate-400">لا توجد نتائج</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $employees->withQueryString()->links() }}</div>
</div>
@endsection
