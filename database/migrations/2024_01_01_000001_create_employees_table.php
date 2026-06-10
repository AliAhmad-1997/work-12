<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('employee_number', 20)->unique()->comment('الرقم الوظيفي');
            $table->string('full_name')->comment('الاسم الكامل');
            $table->string('department')->comment('القسم');
            $table->string('job_title')->comment('المسمى الوظيفي');
            $table->string('email')->unique()->nullable();
            $table->string('phone', 20)->nullable();
            $table->date('hire_date')->comment('تاريخ التعيين');
            $table->enum('status', ['active', 'suspended', 'resigned'])->default('active');
            $table->string('password');
            $table->enum('role', ['employee', 'hr', 'admin'])->default('employee');
            $table->integer('failed_login_attempts')->default(0);
            $table->timestamp('locked_until')->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('employees');
    }
};
