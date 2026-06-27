<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->text('personal_email')->nullable()->change();
            $table->text('phone')->nullable()->change();
            $table->text('mobile')->nullable()->change();
            $table->text('address')->nullable()->change();
            $table->text('emergency_contact_name')->nullable()->change();
            $table->text('emergency_contact_phone')->nullable()->change();
            $table->text('blood_type')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->string('personal_email', 180)->nullable()->change();
            $table->string('phone', 20)->nullable()->change();
            $table->string('mobile', 20)->nullable()->change();
            $table->string('address', 255)->nullable()->change();
            $table->string('emergency_contact_name', 100)->nullable()->change();
            $table->string('emergency_contact_phone', 20)->nullable()->change();
            $table->string('blood_type', 5)->nullable()->change();
        });
    }
};
