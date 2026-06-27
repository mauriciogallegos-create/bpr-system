<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employment_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->foreignId('position_id')->nullable()->constrained('positions')->nullOnDelete();
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->enum('action_type', [
                'hire', 'promotion', 'transfer', 'demotion', 'salary_change',
                'termination', 'resignation', 'retirement', 'suspension', 'rehire', 'other'
            ]);
            $table->date('effective_date');
            $table->json('previous_data')->nullable();
            $table->json('new_data')->nullable();
            $table->text('reason')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index('employee_id');
            $table->index('action_type');
            $table->index('effective_date');
        });

        Schema::create('salary_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->decimal('previous_salary', 10, 2)->default(0);
            $table->decimal('new_salary', 10, 2)->default(0);
            $table->decimal('percentage_change', 5, 2)->default(0);
            $table->enum('change_type', ['increase', 'decrease', 'adjustment', 'promotion', 'demotion'])->default('adjustment');
            $table->text('reason')->nullable();
            $table->date('effective_date');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index('employee_id');
            $table->index('effective_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salary_history');
        Schema::dropIfExists('employment_history');
    }
};
