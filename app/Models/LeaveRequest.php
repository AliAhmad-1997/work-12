<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeaveRequest extends Model
{
    protected $fillable = [
        'employee_id', 'leave_type', 'start_date', 'end_date',
        'days_count', 'notes', 'status', 'rejection_reason',
        'reviewed_by', 'reviewed_at',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'reviewed_at' => 'datetime',
    ];

    public function employee() {
        return $this->belongsTo(Employee::class);
    }

    public function reviewer() {
        return $this->belongsTo(Employee::class, 'reviewed_by');
    }

    public static function typeLabel(string $type): string {
        return match($type) {
            'annual'    => 'سنوية',
            'sick'      => 'صحية',
            'emergency' => 'طارئة',
            'maternity' => 'أمومة/أبوة',
            'unpaid'    => 'بدون راتب',
            default     => $type,
        };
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
