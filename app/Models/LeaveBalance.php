<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeaveBalance extends Model
{
    protected $fillable = [
        'employee_id', 'year',
        'annual_total', 'annual_used',
        'sick_total', 'sick_used',
        'emergency_total', 'emergency_used',
    ];

    public function employee() {
        return $this->belongsTo(Employee::class);
    }

    public function annualRemaining(): int {
        return $this->annual_total - $this->annual_used;
    }

    public function sickRemaining(): int {
        return $this->sick_total - $this->sick_used;
    }

    public function emergencyRemaining(): int {
        return $this->emergency_total - $this->emergency_used;
    }
}
