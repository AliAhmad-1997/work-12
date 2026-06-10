<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'بوابة موظفي مصفاة حمص')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { font-family: 'Tajawal', sans-serif; }
        .sidebar-link { @apply flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-white/10 hover:text-white transition-all duration-200; }
        .sidebar-link.active { @apply bg-white/20 text-white font-semibold; }
        .card { @apply bg-white rounded-2xl shadow-sm border border-slate-100 p-6; }
        .btn-primary { @apply bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-xl transition-colors; }
        .btn-success { @apply bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2 rounded-lg transition-colors; }
        .btn-danger  { @apply bg-red-500 hover:bg-red-600 text-white font-semibold px-4 py-2 rounded-lg transition-colors; }
        .badge-pending  { @apply bg-amber-100 text-amber-700 text-xs font-semibold px-2.5 py-1 rounded-full; }
        .badge-approved { @apply bg-emerald-100 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-full; }
        .badge-rejected { @apply bg-red-100 text-red-700 text-xs font-semibold px-2.5 py-1 rounded-full; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen">

<div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside class="w-64 bg-gradient-to-b from-slate-800 to-slate-900 flex-shrink-0 hidden lg:flex flex-col">
        <!-- Logo -->
        <div class="p-6 border-b border-white/10">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-500 rounded-xl flex items-center justify-center">
                    <i class="fas fa-industry text-white text-lg"></i>
                </div>
                <div>
                    <div class="text-white font-bold text-sm">مصفاة حمص</div>
                    <div class="text-slate-400 text-xs">بوابة الموظفين</div>
                </div>
            </div>
        </div>

        <!-- User Info -->
        <div class="p-4 border-b border-white/10">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-blue-500/30 rounded-full flex items-center justify-center">
                    <i class="fas fa-user text-blue-300 text-sm"></i>
                </div>
                <div>
                    <div class="text-white text-sm font-medium">{{ auth('employee')->user()->full_name }}</div>
                    <div class="text-slate-400 text-xs">{{ auth('employee')->user()->employee_number }}</div>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 p-4 space-y-1">
            @yield('sidebar-nav')
        </nav>

        <!-- Logout -->
        <div class="p-4 border-t border-white/10">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="sidebar-link w-full">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>تسجيل الخروج</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col">
        <!-- Top Bar (Mobile) -->
        <header class="bg-white border-b border-slate-200 px-4 py-3 flex items-center justify-between lg:hidden">
            <button onclick="document.getElementById('mobile-menu').classList.toggle('hidden')" class="text-slate-600">
                <i class="fas fa-bars text-xl"></i>
            </button>
            <span class="font-bold text-slate-800">مصفاة حمص</span>
            <div class="w-8"></div>
        </header>

        <!-- Flash Messages -->
        <div class="px-6 pt-4">
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl mb-4 flex items-center gap-2">
                    <i class="fas fa-check-circle text-emerald-500"></i>
                    {{ session('success') }}
                </div>
            @endif
            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl mb-4">
                    <div class="flex items-center gap-2 mb-1"><i class="fas fa-exclamation-circle text-red-500"></i> <strong>خطأ:</strong></div>
                    @foreach($errors->all() as $error)
                        <div class="text-sm">• {{ $error }}</div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Page Content -->
        <main class="flex-1 p-6">
            @yield('content')
        </main>
    </div>
</div>

</body>
</html>
