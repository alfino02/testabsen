<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('qr_codes', function (Blueprint $table) {
            $table->id();
            $table->string('token', 64)->unique()->comment('Token unik QR Code');
            $table->enum('type', ['check_in', 'check_out'])->comment('Tipe absen: masuk atau pulang');
            $table->date('valid_date')->comment('Tanggal berlaku QR Code');
            $table->datetime('expires_at')->comment('Waktu kadaluarsa QR Code');
            $table->boolean('is_active')->default(true);
            $table->text('qr_image_base64')->nullable()->comment('QR Code dalam format base64');
            $table->timestamps();

            $table->index(['token', 'is_active']);
            $table->index('valid_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('qr_codes');
    }
};
