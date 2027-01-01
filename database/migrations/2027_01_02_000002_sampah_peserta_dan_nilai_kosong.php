<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * 1. deleted_at : peserta yang dihapus masuk Sampah dan masih bisa dipulihkan.
 * 2. pretest/posttest boleh kosong (NULL = belum diisi, 0 = memang mendapat 0).
 *    Angka 0 lama dianggap belum diisi, kecuali di pelatihan yang sudah selesai,
 *    supaya raport dan syahadah yang sudah dibagikan tidak berubah.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('peserta', 'deleted_at')) {
            Schema::table('peserta', fn (Blueprint $t) => $t->softDeletes());
        }

        Schema::table('peserta', function (Blueprint $t) {
            $t->integer('pretest')->nullable()->default(null)->change();
            $t->integer('posttest')->nullable()->default(null)->change();
        });

        $berjalan = DB::table('pelatihan')->where('status', '<>', 'selesai')->pluck('id');
        foreach (['pretest', 'posttest'] as $kolom) {
            DB::table('peserta')->whereIn('pelatihan_id', $berjalan)->where($kolom, 0)->update([$kolom => null]);
        }
    }

    public function down(): void
    {
        foreach (['pretest', 'posttest'] as $kolom) {
            DB::table('peserta')->whereNull($kolom)->update([$kolom => 0]);
        }
        Schema::table('peserta', function (Blueprint $t) {
            $t->integer('pretest')->default(0)->nullable(false)->change();
            $t->integer('posttest')->default(0)->nullable(false)->change();
        });
        // Peserta di Sampah ikut muncul lagi, jadi tidak ada yang hilang
        Schema::table('peserta', fn (Blueprint $t) => $t->dropSoftDeletes());
    }
};
