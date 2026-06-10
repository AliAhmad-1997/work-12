<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payslip extends Model
{
    protected $fillable = [
        'employee_id', 'month', 'basic_salary', 'allowances',
        'overtime', 'deductions', 'loan_deduction', 'net_salary',
        'notes', 'uploaded_by',
    ];

    protected $casts = ['month' => 'date'];

    public function employee() {
        return $this->belongsTo(Employee::class);
    }

    public function getMonthLabelAttribute(): string {
        return $this->month->translatedFormat('F Y');
    }
}
