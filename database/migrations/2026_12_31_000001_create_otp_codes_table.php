<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel kode OTP. Hanya MENAMBAH tabel baru, tidak menyentuh data yang ada.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('otp_codes')) {
            return;
        }

        Schema::create('otp_codes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('tujuan', 30);      // reset_password | verifikasi_email
            $table->string('email');           // alamat tujuan pengiriman kode
            $table->string('kode_hash', 64);   // kode asli tidak pernah disimpan
            $table->unsignedTinyInteger('percobaan')->default(0);
            $table->dateTime('kedaluwarsa_at');
            $table->dateTime('dipakai_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'tujuan', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('otp_codes');
    }
};
