<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Poin 3: Ganti kolom tanggal_pelatihan (single date) menjadi
 * tanggal_mulai + tanggal_selesai.
 *
 * Data lama di tanggal_pelatihan dicopy ke tanggal_mulai agar tidak hilang.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pelatihan', function (Blueprint $table) {
            // Tambah kolom baru, nullable dulu agar data lama tidak error
            $table->date('tanggal_mulai')->nullable()->after('nba_ketum');
            $table->date('tanggal_selesai')->nullable()->after('tanggal_mulai');
        });

        // Migrasi data lama: copy tanggal_pelatihan ke tanggal_mulai
        \DB::table('pelatihan')->whereNotNull('tanggal_pelatihan')->get()->each(function ($row) {
            \DB::table('pelatihan')->where('id', $row->id)->update([
                'tanggal_mulai'   => $row->tanggal_pelatihan,
                'tanggal_selesai' => $row->tanggal_pelatihan, // default sama, bisa diedit manual
            ]);
        });

        // Setelah data dipindah, hapus kolom lama
        Schema::table('pelatihan', function (Blueprint $table) {
            $table->dropColumn('tanggal_pelatihan');
        });

        // Set NOT NULL setelah data terisi
        Schema::table('pelatihan', function (Blueprint $table) {
            $table->date('tanggal_mulai')->nullable(false)->change();
            $table->date('tanggal_selesai')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('pelatihan', function (Blueprint $table) {
            $table->date('tanggal_pelatihan')->nullable()->after('nba_ketum');
        });

        // Kembalikan data dari tanggal_mulai
        \DB::table('pelatihan')->whereNotNull('tanggal_mulai')->get()->each(function ($row) {
            \DB::table('pelatihan')->where('id', $row->id)->update([
                'tanggal_pelatihan' => $row->tanggal_mulai,
            ]);
        });

        Schema::table('pelatihan', function (Blueprint $table) {
            $table->dropColumn(['tanggal_mulai', 'tanggal_selesai']);
        });
    }
};
