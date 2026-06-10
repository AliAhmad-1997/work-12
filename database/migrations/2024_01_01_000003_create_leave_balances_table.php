<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('leave_balances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->onDelete('cascade');
            $table->year('year');
            $table->integer('annual_total')->default(21)->comment('الرصيد السنوي الكلي');
            $table->integer('annual_used')->default(0);
            $table->integer('sick_total')->default(30)->comment('الإجازة الصحية');
            $table->integer('sick_used')->default(0);
            $table->integer('emergency_total')->default(6)->comment('الطارئة');
            $table->integer('emergency_used')->default(0);
            $table->timestamps();
            $table->unique(['employee_id', 'year']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('leave_balances');
    }
};
