<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluation_criteria', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->unique();
            $table->string('name', 100);
            $table->text('description')->nullable();
            $table->decimal('max_score', 5, 2)->default(100);
            $table->decimal('weight', 5, 2)->default(1.00);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();
            $table->string('code', 15)->unique();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->foreignId('evaluator_id')->constrained('users')->cascadeOnDelete();
            $table->date('evaluation_date');
            $table->enum('period', ['monthly', 'quarterly', 'semiannual', 'annual'])->default('quarterly');
            $table->decimal('overall_score', 5, 2)->nullable();
            $table->enum('rating', ['excellent', 'good', 'average', 'below_average', 'poor'])->nullable();
            $table->text('strengths')->nullable();
            $table->text('areas_for_improvement')->nullable();
            $table->text('goals')->nullable();
            $table->text('notes')->nullable();
            $table->enum('status', ['draft', 'submitted', 'acknowledged', 'completed'])->default('draft');
            $table->timestamps();
            $table->softDeletes();
            $table->index('employee_id');
            $table->index('evaluator_id');
            $table->index('status');
            $table->index('evaluation_date');
        });

        Schema::create('evaluation_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evaluation_id')->constrained('evaluations')->cascadeOnDelete();
            $table->foreignId('criteria_id')->constrained('evaluation_criteria')->restrictOnDelete();
            $table->decimal('score', 5, 2);
            $table->text('comments')->nullable();
            $table->timestamps();
            $table->unique(['evaluation_id', 'criteria_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluation_details');
        Schema::dropIfExists('evaluations');
        Schema::dropIfExists('evaluation_criteria');
    }
};
