<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('attendance_settings', function (Blueprint $table) {
        $table->id();
        
        // Pastikan kolom-kolom ini ada di sini:
        $table->time('check_in_start');
        $table->time('check_in_end');
        $table->time('check_out_start');
        $table->time('check_out_end');
        $table->integer('late_tolerance_minutes')->default(0);
        $table->decimal('location_lat', 10, 8); // Untuk koordinat -7.2...
        $table->decimal('location_lng', 11, 8); // Untuk koordinat 112.7...
        $table->integer('location_radius_meters')->default(100);
        $table->string('location_name');
        $table->boolean('is_active')->default(true);
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_settings');
    }
};
