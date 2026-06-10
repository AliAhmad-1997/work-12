<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') — HR مصفاة حمص</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { font-family: 'Tajawal', sans-serif; }
        .sidebar-link { display:flex; align-items:center; gap:12px; padding:12px 16px; border-radius:12px; color:#cbd5e1; transition:all .2s; }
        .sidebar-link:hover { background:rgba(255,255,255,.1); color:#fff; }
        .sidebar-link.active { background:rgba(255,255,255,.2); color:#fff; font-weight:600; }
        .card { background:#fff; border-radius:16px; box-shadow:0 1px 3px rgba(0,0,0,.06); border:1px solid #f1f5f9; padding:24px; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen">
<div class="flex min-h-screen">
    <aside class="w-64 bg-gradient-to-b from-slate-800 to-slate-900 hidden lg:flex flex-col">
        <div class="p-6 border-b border-white/10">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-emerald-500 rounded-xl flex items-center justify-center">
                    <i class="fas fa-users-cog text-white text-lg"></i>
                </div>
                <div>
                    <div class="text-white font-bold text-sm">مصفاة حمص</div>
                    <div class="text-emerald-400 text-xs">الموارد البشرية</div>
                </div>
            </div>
        </div>
        <div class="p-4 border-b border-white/10">
            <div class="text-white text-sm font-medium">{{ auth('employee')->user()->full_name }}</div>
            <div class="text-slate-400 text-xs">{{ auth('employee')->user()->role === 'admin' ? 'مدير النظام' : 'موارد بشرية' }}</div>
        </div>
        <nav class="flex-1 p-4 space-y-1">
            <a href="{{ route('hr.dashboard') }}" class="sidebar-link {{ request()->routeIs('hr.dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt w-5"></i><span>الرئيسية</span>
            </a>
            <a href="{{ route('hr.employees.index') }}" class="sidebar-link {{ request()->routeIs('hr.employees*') ? 'active' : '' }}">
                <i class="fas fa-users w-5"></i><span>الموظفون</span>
            </a>
            <a href="{{ route('hr.payroll') }}" class="sidebar-link {{ request()->routeIs('hr.payroll*') ? 'active' : '' }}">
                <i class="fas fa-file-upload w-5"></i><span>رفع الرواتب</span>
            </a>
            <a href="{{ route('hr.requests') }}" class="sidebar-link {{ request()->routeIs('hr.requests*') ? 'active' : '' }}">
                <i class="fas fa-inbox w-5"></i><span>الطلبات</span>
            </a>
            <a href="{{ route('hr.reports') }}" class="sidebar-link {{ request()->routeIs('hr.reports*') ? 'active' : '' }}">
                <i class="fas fa-chart-bar w-5"></i><span>التقارير</span>
            </a>
        </nav>
        <div class="p-4 border-t border-white/10">
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button type="submit" class="sidebar-link w-full"><i class="fas fa-sign-out-alt"></i><span>خروج</span></button>
            </form>
        </div>
    </aside>
    <div class="flex-1 p-6">
        @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl mb-4 flex items-center gap-2">
            <i class="fas fa-check-circle text-emerald-500"></i>{{ session('success') }}
        </div>
        @endif
        @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl mb-4">
            @foreach($errors->all() as $e)<div class="text-sm">• {{ $e }}</div>@endforeach
        </div>
        @endif
        <h1 class="text-2xl font-bold text-slate-800 mb-6">@yield('page-title')</h1>
        @yield('content')
    </div>
</div>
</body>
</html>
