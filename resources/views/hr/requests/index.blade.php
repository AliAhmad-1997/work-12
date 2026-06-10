@extends('hr.layouts.hr')
@section('title', 'إدارة الطلبات')
@section('page-title', 'الطلبات الواردة')
@section('content')
<!-- Tabs -->
<div class="flex gap-2 mb-6">
    <a href="{{ route('hr.requests', ['status' => 'pending']) }}" class="px-5 py-2.5 rounded-xl text-sm font-semibold {{ !request('status') || request('status') == 'pending' ? 'bg-blue-600 text-white' : 'bg-white text-slate-600 border border-slate-200' }}">
        معلقة
    </a>
    <a href="{{ route('hr.requests', ['status' => 'approved']) }}" class="px-5 py-2.5 rounded-xl text-sm font-semibold {{ request('status') == 'approved' ? 'bg-emerald-600 text-white' : 'bg-white text-slate-600 border border-slate-200' }}">
        مقبولة
    </a>
    <a href="{{ route('hr.requests', ['status' => 'rejected']) }}" class="px-5 py-2.5 rounded-xl text-sm font-semibold {{ request('status') == 'rejected' ? 'bg-red-600 text-white' : 'bg-white text-slate-600 border border-slate-200' }}">
        مرفوضة
    </a>
</div>

<div class="grid lg:grid-cols-2 gap-6">
    <!-- طلبات الإجازات -->
    <div>
        <h2 class="font-bold text-slate-800 mb-3 flex items-center gap-2">
            <i class="fas fa-calendar-alt text-blue-500"></i> طلبات الإجازات
        </h2>
        @forelse($leaves as $leave)
        <div class="card mb-3">
            <div class="flex items-start justify-between mb-3">
                <div>
                    <div class="font-bold text-slate-800">{{ $leave->employee->full_name }}</div>
                    <div class="text-slate-500 text-xs">{{ $leave->employee->department }} — {{ $leave->employee->employee_number }}</div>
                </div>
                <span class="badge-{{ $leave->status }}">{{ $leave->statusLabel() }}</span>
            </div>
            <div class="grid grid-cols-3 gap-2 text-xs text-slate-600 mb-3">
                <div><span class="text-slate-400">النوع:</span> {{ \App\Models\LeaveRequest::typeLabel($leave->leave_type) }}</div>
                <div><span class="text-slate-400">من:</span> {{ $leave->start_date->format('d/m/Y') }}</div>
                <div><span class="text-slate-400">الأيام:</span> {{ $leave->days_count }}</div>
            </div>
            @if($leave->status === 'pending')
            <div class="flex gap-2">
                <form method="POST" action="{{ route('hr.requests.leave.approve', $leave) }}" class="flex-1">@csrf @method('PATCH')
                    <button class="w-full bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold py-2 rounded-lg transition">
                        <i class="fas fa-check ml-1"></i>قبول
                    </button>
                </form>
                <button onclick="showRejectModal('leave', {{ $leave->id }})" class="flex-1 bg-red-500 hover:bg-red-600 text-white text-sm font-semibold py-2 rounded-lg transition">
                    <i class="fas fa-times ml-1"></i>رفض
                </button>
            </div>
            @elseif($leave->rejection_reason)
            <div class="text-xs text-red-600 bg-red-50 rounded-lg px-3 py-2">
                <i class="fas fa-info-circle ml-1"></i>{{ $leave->rejection_reason }}
            </div>
            @endif
        </div>
        @empty
        <div class="card text-center py-10 text-slate-400">لا توجد طلبات إجازات</div>
        @endforelse
        <div class="mt-2">{{ $leaves->links() }}</div>
    </div>

    <!-- طلبات السلف -->
    <div>
        <h2 class="font-bold text-slate-800 mb-3 flex items-center gap-2">
            <i class="fas fa-hand-holding-usd text-violet-500"></i> طلبات السلف
        </h2>
        @forelse($loans as $loan)
        <div class="card mb-3">
            <div class="flex items-start justify-between mb-3">
                <div>
                    <div class="font-bold text-slate-800">{{ $loan->employee->full_name }}</div>
                    <div class="text-slate-500 text-xs">{{ $loan->employee->department }}</div>
                </div>
                <span class="badge-{{ $loan->status }}">{{ $loan->statusLabel() }}</span>
            </div>
            <div class="grid grid-cols-3 gap-2 text-xs text-slate-600 mb-3">
                <div><span class="text-slate-400">المبلغ:</span> {{ number_format($loan->amount) }}</div>
                <div><span class="text-slate-400">الأشهر:</span> {{ $loan->months }}</div>
                <div><span class="text-slate-400">القسط:</span> {{ number_format($loan->monthly_deduction) }}</div>
            </div>
            @if($loan->status === 'pending')
            <div class="flex gap-2">
                <form method="POST" action="{{ route('hr.requests.loan.approve', $loan) }}" class="flex-1">@csrf @method('PATCH')
                    <button class="w-full bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold py-2 rounded-lg transition">
                        <i class="fas fa-check ml-1"></i>قبول
                    </button>
                </form>
                <button onclick="showRejectModal('loan', {{ $loan->id }})" class="flex-1 bg-red-500 hover:bg-red-600 text-white text-sm font-semibold py-2 rounded-lg transition">
                    <i class="fas fa-times ml-1"></i>رفض
                </button>
            </div>
            @endif
        </div>
        @empty
        <div class="card text-center py-10 text-slate-400">لا توجد طلبات سلف</div>
        @endforelse
        <div class="mt-2">{{ $loans->links() }}</div>
    </div>
</div>

<!-- Reject Modal -->
<div id="reject-modal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl p-6 w-full max-w-md">
        <h3 class="font-bold text-slate-800 mb-4">سبب الرفض</h3>
        <form id="reject-form" method="POST">@csrf @method('PATCH')
            <textarea name="rejection_reason" rows="3" placeholder="اكتب سبب الرفض هنا..."
                      class="w-full border border-slate-300 rounded-xl px-4 py-3 mb-4 focus:outline-none focus:ring-2 focus:ring-red-500 resize-none" required></textarea>
            <div class="flex gap-3">
                <button type="submit" class="flex-1 bg-red-500 hover:bg-red-600 text-white font-semibold py-2.5 rounded-xl">تأكيد الرفض</button>
                <button type="button" onclick="document.getElementById('reject-modal').classList.add('hidden')" class="flex-1 border border-slate-300 text-slate-600 font-semibold py-2.5 rounded-xl">إلغاء</button>
            </div>
        </form>
    </div>
</div>
<script>
function showRejectModal(type, id) {
    const routes = {
        leave: '/hr/requests/leave/' + id + '/reject',
        loan:  '/hr/requests/loan/'  + id + '/reject',
    };
    document.getElementById('reject-form').action = routes[type];
    document.getElementById('reject-modal').classList.remove('hidden');
}
</script>
@endsection
