<?php

use App\Support\JenisPelatihan;
use App\Support\Wilayah;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * 1. users.kode_provinsi dan kode_daerah : menghubungkan akun Daerah ke Wilayahnya.
 *    Akun lama diisi dari namanya. Yang tidak dikenali dibiarkan kosong.
 * 2. pelatihan.jenis : diisi dari nama pelatihan. Nama pelatihannya sendiri tidak diubah.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'kode_provinsi')) {
            Schema::table('users', function (Blueprint $t) {
                $t->string('kode_provinsi', 2)->nullable()->index();
                $t->string('kode_daerah', 5)->nullable()->index();
            });
        }
        if (!Schema::hasColumn('pelatihan', 'jenis')) {
            Schema::table('pelatihan', fn (Blueprint $t) => $t->string('jenis', 20)->nullable()->index());
        }

        $terpakai = [];
        foreach (DB::table('users')->where('role', 'admin')->whereNull('kode_provinsi')->orderByRaw("status = 'approved' desc")->orderBy('id')->get() as $u) {
            [$provinsi, $daerah] = Wilayah::tebak($u->nama_pimpinan, $u->tingkat_pimpinan);
            $kunci = $daerah ?? $provinsi;
            if (!$provinsi || isset($terpakai[$kunci])) {
                continue;
            }
            $terpakai[$kunci] = true;
            DB::table('users')->where('id', $u->id)->update(['kode_provinsi' => $provinsi, 'kode_daerah' => $daerah]);
        }

        foreach (DB::table('pelatihan')->whereNull('jenis')->get(['id', 'nama_pelatihan']) as $p) {
            DB::table('pelatihan')->where('id', $p->id)->update(['jenis' => JenisPelatihan::tebak($p->nama_pelatihan)]);
        }
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['kode_provinsi', 'kode_daerah']));
        Schema::table('pelatihan', fn (Blueprint $t) => $t->dropColumn('jenis'));
    }
};
