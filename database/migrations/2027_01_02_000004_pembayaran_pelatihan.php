<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tagihan pelatihan. Semua pelatihan yang sudah ada otomatis bebas biaya
 * (bebas_biaya bawaannya true), jadi tidak ada yang mendadak terkunci.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('tagihan')) {
            Schema::create('tagihan', function (Blueprint $t) {
                $t->id();
                $t->foreignId('pelatihan_id')->nullable()->constrained('pelatihan')->nullOnDelete();
                $t->foreignId('admin_id')->nullable()->constrained('users')->nullOnDelete();
                // Salinan nama, supaya catatan keuangan tetap terbaca walaupun pelatihannya dihapus
                $t->string('nama_pelatihan');
                $t->string('penyelenggara')->nullable();
                $t->string('nama_admin')->nullable();
                $t->string('jenis', 20);
                $t->unsignedInteger('jumlah');
                $t->unsignedInteger('hangus')->default(0);
                $t->unsignedInteger('tarif');
                $t->unsignedBigInteger('total');
                $t->enum('status', ['menunggu', 'diperiksa', 'lunas', 'batal'])->default('menunggu')->index();
                $t->string('bukti')->nullable();
                $t->string('bukti_hash', 64)->nullable()->index();
                $t->timestamp('bukti_at')->nullable();
                $t->string('catatan', 500)->nullable();
                $t->timestamp('lunas_at')->nullable();
                $t->string('dikonfirmasi_oleh')->nullable();
                $t->timestamps();
            });
        }
        if (!Schema::hasTable('catatan_keuangan')) {
            Schema::create('catatan_keuangan', function (Blueprint $t) {
                $t->id();
                $t->unsignedBigInteger('user_id')->nullable();
                $t->string('nama_user');
                $t->string('aksi', 120);
                $t->string('tentang')->nullable();
                $t->string('keterangan', 500)->nullable();
                $t->timestamp('created_at')->nullable()->index();
            });
        }
        if (!Schema::hasTable('pengaturan')) {
            Schema::create('pengaturan', function (Blueprint $t) {
                $t->string('kunci', 60)->primary();
                $t->text('nilai')->nullable();
            });
        }
        if (!Schema::hasColumn('peserta', 'tagihan_id')) {
            Schema::table('peserta', fn (Blueprint $t) => $t->foreignId('tagihan_id')->nullable()->constrained('tagihan')->nullOnDelete());
        }
        if (!Schema::hasColumn('pelatihan', 'bebas_biaya')) {
            Schema::table('pelatihan', function (Blueprint $t) {
                $t->boolean('bebas_biaya')->default(true);
                $t->string('bebas_alasan', 500)->nullable();
                $t->timestamp('akses_sampai')->nullable();
                $t->boolean('akses_cetak')->default(false);
                $t->string('akses_alasan', 500)->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::table('peserta', fn (Blueprint $t) => $t->dropConstrainedForeignId('tagihan_id'));
        Schema::table('pelatihan', fn (Blueprint $t) => $t->dropColumn(['bebas_biaya', 'bebas_alasan', 'akses_sampai', 'akses_cetak', 'akses_alasan']));
        Schema::dropIfExists('tagihan');
        Schema::dropIfExists('catatan_keuangan');
        Schema::dropIfExists('pengaturan');
    }
};
