<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Dulu Observasi Materi dan Observasi Pendalaman memakai catatan absensi yang
 * sama (kategori "materi"), sehingga isian terakhir menimpa yang sebelumnya.
 *
 * Migrasi ini hanya MENYALIN absensi lama ke kategori "pendalaman", untuk
 * peserta yang borang pendalamannya sudah pernah diisi. Data lama tidak diubah.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            INSERT INTO absensi (peserta_id, materi_id, kategori, hadir, peserta_nama, created_at, updated_at)
            SELECT a.peserta_id, a.materi_id, 'pendalaman', a.hadir, a.peserta_nama, a.created_at, a.updated_at
            FROM absensi a
            WHERE a.kategori = 'materi'
              AND EXISTS (
                  SELECT 1 FROM observasi_pendalaman p
                  WHERE p.peserta_id = a.peserta_id AND p.materi_id = a.materi_id
              )
              AND NOT EXISTS (
                  SELECT 1 FROM absensi b
                  WHERE b.peserta_id = a.peserta_id AND b.materi_id = a.materi_id AND b.kategori = 'pendalaman'
              )
        ");
    }

    public function down(): void
    {
        // Sengaja dikosongkan: menghapus kategori "pendalaman" akan membuang
        // absensi yang diisi setelah pemisahan ini.
    }
};
