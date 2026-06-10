<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('loan_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->onDelete('cascade');
            $table->decimal('amount', 12, 2)->comment('المبلغ المطلوب');
            $table->integer('months')->comment('عدد أشهر التسديد');
            $table->decimal('monthly_deduction', 12, 2)->comment('القسط الشهري');
            $table->text('reason')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('rejection_reason')->nullable();
            $table->integer('paid_months')->default(0)->comment('الأشهر المسددة');
            $table->foreignId('reviewed_by')->nullable()->constrained('employees');
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('loan_requests');
    }
};
