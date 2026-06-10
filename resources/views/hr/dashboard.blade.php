<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة الموارد البشرية — مصفاة حمص</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { font-family: 'Tajawal', sans-serif; }
        .sidebar-link { @apply flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/10 hover:text-white transition-all; }
        .sidebar-link.active { @apply bg-white/20 text-white font-semibold; }
        .card { @apply bg-white rounded-2xl shadow-sm border border-slate-100 p-6; }
        .btn-success { @apply bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2 rounded-lg transition; }
        .btn-danger  { @apply bg-red-500 hover:bg-red-600 text-white text-sm font-semibold px-4 py-2 rounded-lg transition; }
        .badge-pending  { @apply bg-amber-100 text-amber-700 text-xs font-semibold px-2.5 py-1 rounded-full; }
        .badge-approved { @apply bg-emerald-100 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-full; }
        .badge-rejected { @apply bg-red-100 text-red-700 text-xs font-semibold px-2.5 py-1 rounded-full; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen">
<div class="flex min-h-screen">
    <!-- Sidebar HR -->
    <aside class="w-64 bg-gradient-to-b from-slate-800 to-slate-900 hidden lg:flex flex-col">
        <div class="p-6 border-b border-white/10">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-emerald-500 rounded-xl flex items-center justify-center">
                    <i class="fas fa-users-cog text-white text-lg"></i>
                </div>
                <div>
                    <div class="text-white font-bold text-sm">مصفاة حمص</div>
                    <div class="text-emerald-400 text-xs">لوحة الموارد البشرية</div>
                </div>
            </div>
        </div>
        <div class="p-4 border-b border-white/10">
            <div class="text-white text-sm font-medium">{{ auth('employee')->user()->full_name }}</div>
            <div class="text-slate-400 text-xs">{{ auth('employee')->user()->role === 'admin' ? 'مدير النظام' : 'موارد بشرية' }}</div>
        </div>
        <nav class="flex-1 p-4 space-y-1">
            <a href="{{ route('hr.dashboard') }}" class="sidebar-link active"><i class="fas fa-tachometer-alt w-5"></i><span>الرئيسية</span></a>
            <a href="{{ route('hr.employees.index') }}" class="sidebar-link"><i class="fas fa-users w-5"></i><span>الموظفون</span></a>
            <a href="{{ route('hr.payroll') }}" class="sidebar-link"><i class="fas fa-file-upload w-5"></i><span>رفع الرواتب</span></a>
            <a href="{{ route('hr.requests') }}" class="sidebar-link">
                <i class="fas fa-inbox w-5"></i><span>الطلبات</span>
                @if(($stats['pending_leaves'] + $stats['pending_loans']) > 0)
                <span class="mr-auto bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                    {{ $stats['pending_leaves'] + $stats['pending_loans'] }}
                </span>
                @endif
            </a>
            <a href="{{ route('hr.reports') }}" class="sidebar-link"><i class="fas fa-chart-bar w-5"></i><span>التقارير</span></a>
        </nav>
        <div class="p-4 border-t border-white/10">
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button type="submit" class="sidebar-link w-full"><i class="fas fa-sign-out-alt"></i><span>خروج</span></button>
            </form>
        </div>
    </aside>

    <div class="flex-1 p-6">
        <!-- Flash -->
        @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl mb-4 flex items-center gap-2">
            <i class="fas fa-check-circle text-emerald-500"></i>{{ session('success') }}
        </div>
        @endif

        <h1 class="text-2xl font-bold text-slate-800 mb-6">لوحة الموارد البشرية</h1>

        <!-- Stats -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="card text-center">
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-users text-blue-600 text-xl"></i>
                </div>
                <div class="text-3xl font-bold text-slate-800">{{ $stats['total_employees'] }}</div>
                <div class="text-slate-500 text-xs mt-1">موظف نشط</div>
            </div>
            <div class="card text-center">
                <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-calendar-times text-amber-600 text-xl"></i>
                </div>
                <div class="text-3xl font-bold text-slate-800">{{ $stats['pending_leaves'] }}</div>
                <div class="text-slate-500 text-xs mt-1">طلب إجازة معلق</div>
            </div>
            <div class="card text-center">
                <div class="w-12 h-12 bg-violet-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-hand-holding-usd text-violet-600 text-xl"></i>
                </div>
                <div class="text-3xl font-bold text-slate-800">{{ $stats['pending_loans'] }}</div>
                <div class="text-slate-500 text-xs mt-1">طلب سلفة معلق</div>
            </div>
            <div class="card text-center">
                <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-money-check-alt text-emerald-600 text-xl"></i>
                </div>
                <div class="text-2xl font-bold text-slate-800">{{ number_format($stats['this_month_payroll'] / 1000000, 1) }}M</div>
                <div class="text-slate-500 text-xs mt-1">رواتب هذا الشهر (ل.س)</div>
            </div>
        </div>

        <div class="grid lg:grid-cols-2 gap-6">
            <!-- طلبات الإجازات المعلقة -->
            <div class="card">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-bold text-slate-800">طلبات الإجازات المعلقة</h2>
                    <a href="{{ route('hr.requests') }}" class="text-blue-500 text-sm hover:underline">عرض الكل</a>
                </div>
                @forelse($recentRequests as $r)
                <div class="flex items-center justify-between py-3 border-b border-slate-100 last:border-0">
                    <div>
                        <div class="font-semibold text-slate-800 text-sm">{{ $r->employee->full_name }}</div>
                        <div class="text-slate-500 text-xs">{{ \App\Models\LeaveRequest::typeLabel($r->leave_type) }} — {{ $r->days_count }} أيام</div>
                    </div>
                    <div class="flex gap-2">
                        <form method="POST" action="{{ route('hr.requests.leave.approve', $r) }}">@csrf @method('PATCH')
                            <button class="btn-success text-xs py-1 px-3">قبول</button>
                        </form>
                    </div>
                </div>
                @empty
                <p class="text-slate-400 text-sm text-center py-6">لا توجد طلبات معلقة 🎉</p>
                @endforelse
            </div>

            <!-- طلبات السلف المعلقة -->
            <div class="card">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-bold text-slate-800">طلبات السلف المعلقة</h2>
                    <a href="{{ route('hr.requests') }}" class="text-blue-500 text-sm hover:underline">عرض الكل</a>
                </div>
                @forelse($recentLoans as $l)
                <div class="flex items-center justify-between py-3 border-b border-slate-100 last:border-0">
                    <div>
                        <div class="font-semibold text-slate-800 text-sm">{{ $l->employee->full_name }}</div>
                        <div class="text-slate-500 text-xs">{{ number_format($l->amount) }} ل.س — {{ $l->months }} شهر</div>
                    </div>
                    <div class="flex gap-2">
                        <form method="POST" action="{{ route('hr.requests.loan.approve', $l) }}">@csrf @method('PATCH')
                            <button class="btn-success text-xs py-1 px-3">قبول</button>
                        </form>
                    </div>
                </div>
                @empty
                <p class="text-slate-400 text-sm text-center py-6">لا توجد طلبات معلقة 🎉</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
</body>
</html>
