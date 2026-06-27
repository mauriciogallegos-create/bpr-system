<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trainings', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->unique();
            $table->string('name', 200);
            $table->text('description')->nullable();
            $table->text('objectives')->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('duration_hours')->default(0);
            $table->enum('type', ['internal', 'external', 'online', 'workshop', 'seminar'])->default('internal');
            $table->string('provider', 100)->nullable();
            $table->string('location', 255)->nullable();
            $table->decimal('cost', 10, 2)->default(0);
            $table->enum('status', ['planned', 'in_progress', 'completed', 'cancelled'])->default('planned');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index('status');
            $table->index(['start_date', 'end_date']);
        });

        Schema::create('training_employee', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_id')->constrained('trainings')->cascadeOnDelete();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->enum('status', ['enrolled', 'in_progress', 'completed', 'failed', 'dropped'])->default('enrolled');
            $table->decimal('score', 5, 2)->nullable();
            $table->text('feedback')->nullable();
            $table->date('completed_at')->nullable();
            $table->timestamps();
            $table->unique(['training_id', 'employee_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_employee');
        Schema::dropIfExists('trainings');
    }
};
