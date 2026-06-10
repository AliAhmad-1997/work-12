@extends('layouts.app')

@section('sidebar-nav')
<a href="{{ route('employee.dashboard') }}" class="sidebar-link {{ request()->routeIs('employee.dashboard') ? 'active' : '' }}">
    <i class="fas fa-home w-5"></i><span>الرئيسية</span>
</a>
<a href="{{ route('employee.payslips') }}" class="sidebar-link {{ request()->routeIs('employee.payslips*') ? 'active' : '' }}">
    <i class="fas fa-file-invoice-dollar w-5"></i><span>كشف الراتب</span>
</a>
<a href="{{ route('employee.leaves') }}" class="sidebar-link {{ request()->routeIs('employee.leaves*') ? 'active' : '' }}">
    <i class="fas fa-calendar-alt w-5"></i><span>الإجازات</span>
</a>
<a href="{{ route('employee.loans') }}" class="sidebar-link {{ request()->routeIs('employee.loans*') ? 'active' : '' }}">
    <i class="fas fa-hand-holding-usd w-5"></i><span>السلف والقروض</span>
</a>
@endsection

@yield('employee-content')
