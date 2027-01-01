<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Menyimpan indikator MANA yang terpenuhi, bukan hanya jumlahnya.
 * Hanya menambah satu kolom kosong di tiap tabel. Nilai lama tidak diubah.
 */
return new class extends Migration
{
    private array $tabel = ['observasi_proses', 'observasi_pendalaman', 'observasi_imamah_kajian', 'observasi_games'];

    public function up(): void
    {
        foreach ($this->tabel as $t) {
            if (!Schema::hasColumn($t, 'indikator')) {
                Schema::table($t, fn(Blueprint $table) => $table->string('indikator', 10)->nullable());
            }
        }
    }

    public function down(): void
    {
        foreach ($this->tabel as $t) {
            if (Schema::hasColumn($t, 'indikator')) {
                Schema::table($t, fn(Blueprint $table) => $table->dropColumn('indikator'));
            }
        }
    }
};
