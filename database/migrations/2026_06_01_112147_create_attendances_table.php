<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->onDelete('cascade');
            $table->foreignId('qr_code_id')->constrained('qr_codes')->onDelete('cascade');
            $table->date('attendance_date');
            $table->enum('type', ['check_in', 'check_out']);
            $table->time('time_recorded');
            $table->enum('status', ['on_time', 'late', 'early_leave'])->default('on_time');
            $table->integer('late_minutes')->default(0)->comment('Menit keterlambatan');
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->integer('distance_from_office')->nullable()->comment('Jarak dari kantor dalam meter');
            $table->boolean('is_within_radius')->default(true);
            $table->string('device_info')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['employee_id', 'attendance_date', 'type'], 'unique_attendance');
            $table->index('attendance_date');
            $table->index(['employee_id', 'attendance_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
