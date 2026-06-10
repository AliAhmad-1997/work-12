<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول — مصفاة حمص</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>* { font-family: 'Tajawal', sans-serif; }</style>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-800 via-slate-900 to-blue-950 flex items-center justify-center p-4">

<div class="w-full max-w-md">
    <!-- Logo -->
    <div class="text-center mb-8">
        <div class="w-20 h-20 bg-blue-500 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-xl">
            <i class="fas fa-industry text-white text-3xl"></i>
        </div>
        <h1 class="text-white text-2xl font-bold">مصفاة حمص</h1>
        <p class="text-slate-400 text-sm mt-1">بوابة الخدمة الذاتية للموظفين</p>
    </div>

    <!-- Login Card -->
    <div class="bg-white rounded-2xl shadow-2xl p-8">
        <h2 class="text-slate-800 text-xl font-bold mb-6 text-center">تسجيل الدخول</h2>

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-5 text-sm">
                <i class="fas fa-exclamation-circle ml-2"></i>
                {{ $errors->first() }}
            </div>
        @endif

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl mb-5 text-sm">
                <i class="fas fa-check-circle ml-2"></i>
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <div class="mb-5">
                <label class="block text-slate-700 font-semibold mb-2 text-sm">
                    <i class="fas fa-id-badge ml-2 text-blue-500"></i>الرقم الوظيفي
                </label>
                <input
                    type="text"
                    name="employee_number"
                    value="{{ old('employee_number') }}"
                    placeholder="مثال: EMP001"
                    class="w-full border border-slate-300 rounded-xl px-4 py-3 text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                    required autofocus
                >
            </div>

            <div class="mb-6">
                <label class="block text-slate-700 font-semibold mb-2 text-sm">
                    <i class="fas fa-lock ml-2 text-blue-500"></i>كلمة المرور
                </label>
                <div class="relative">
                    <input
                        type="password"
                        name="password"
                        id="password"
                        placeholder="••••••••"
                        class="w-full border border-slate-300 rounded-xl px-4 py-3 text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        required
                    >
                    <button type="button" onclick="togglePassword()" class="absolute left-3 top-3.5 text-slate-400 hover:text-slate-600">
                        <i class="fas fa-eye" id="eye-icon"></i>
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between mb-6">
                <label class="flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded">
                    تذكرني
                </label>
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl transition-colors text-base">
                <i class="fas fa-sign-in-alt ml-2"></i>دخول
            </button>
        </form>
    </div>

    <p class="text-center text-slate-500 text-xs mt-6">
        في حال نسيت كلمة المرور، تواصل مع قسم تقنية المعلومات
    </p>
</div>

<script>
function togglePassword() {
    const input = document.getElementById('password');
    const icon  = document.getElementById('eye-icon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
</script>
</body>
</html>
