<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoanRequest extends Model
{
    protected $fillable = [
        'employee_id', 'amount', 'months', 'monthly_deduction',
        'reason', 'status', 'rejection_reason', 'paid_months',
        'reviewed_by', 'reviewed_at',
    ];

    protected $casts = ['reviewed_at' => 'datetime'];

    public function employee() {
        return $this->belongsTo(Employee::class);
    }

    public function remainingAmount(): float {
        return $this->amount - ($this->paid_months * $this->monthly_deduction);
    }

    public function statusLabel(): string {
        return match($this->status) {
            'pending'  => 'قيد الانتظار',
            'approved' => 'مقبول',
            'rejected' => 'مرفوض',
            default    => $this->status,
        };
    }
}
