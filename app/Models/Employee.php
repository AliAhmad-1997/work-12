<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Employee extends Authenticatable
{
    use Notifiable;

    protected $guard = 'employee';

    protected $fillable = [
        'employee_number', 'full_name', 'department', 'job_title',
        'email', 'phone', 'hire_date', 'status', 'password', 'role',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'hire_date' => 'date',
        'locked_until' => 'datetime',
        'last_login_at' => 'datetime',
    ];

    // ---- Relationships ----
    public function payslips() {
        return $this->hasMany(Payslip::class);
    }

    public function leaveRequests() {
        return $this->hasMany(LeaveRequest::class);
    }

    public function loanRequests() {
        return $this->hasMany(LoanRequest::class);
    }

    public function leaveBalance() {
        return $this->hasOne(LeaveBalance::class)->where('year', now()->year);
    }

    // ---- Helpers ----
    public function isHR(): bool {
        return in_array($this->role, ['hr', 'admin']);
    }

    public function isAdmin(): bool {
        return $this->role === 'admin';
    }

    public function isLocked(): bool {
        return $this->locked_until && $this->locked_until->isFuture();
    }

    public function latestPayslip() {
        return $this->payslips()->latest('month')->first();
    }
}
