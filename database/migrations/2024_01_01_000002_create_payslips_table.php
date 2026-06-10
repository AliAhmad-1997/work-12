<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('payslips', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->onDelete('cascade');
            $table->date('month')->comment('الشهر - أول يوم من الشهر');
            $table->decimal('basic_salary', 12, 2)->comment('الراتب الأساسي');
            $table->decimal('allowances', 12, 2)->default(0)->comment('التعويضات');
            $table->decimal('overtime', 12, 2)->default(0)->comment('الإضافي');
            $table->decimal('deductions', 12, 2)->default(0)->comment('الاستقطاعات');
            $table->decimal('loan_deduction', 12, 2)->default(0)->comment('استقطاع السلفة');
            $table->decimal('net_salary', 12, 2)->comment('الراتب الصافي');
            $table->text('notes')->nullable();
            $table->foreignId('uploaded_by')->nullable()->constrained('employees');
            $table->timestamps();
            $table->unique(['employee_id', 'month']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('payslips');
    }
};
