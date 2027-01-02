<?php

namespace App\Models;

use App\Support\JenisPelatihan;
use Illuminate\Database\Eloquent\Model;

/** Pengaturan pembayaran: tarif tiap jenis, gambar QRIS, dan saklar pembayaran. */
class Pengaturan extends Model
{
    protected $table = 'pengaturan';
    protected $primaryKey = 'kunci';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;
    protected $fillable = ['kunci', 'nilai'];

    public static function ambil(string $kunci): ?string
    {
        return self::find($kunci)?->nilai;
    }

    public static function simpan(string $kunci, ?string $nilai): void
    {
        self::updateOrCreate(['kunci' => $kunci], ['nilai' => $nilai]);
    }

    /** Tarif per peserta dalam rupiah, atau null kalau belum diisi Bendahara. */
    public static function tarif(string $jenis): ?int
    {
        $n = self::ambil("tarif_$jenis");

        return $n === null ? null : (int) $n;
    }

    /** Pelatihan yang didaftarkan selama saklar ini menyala harus membayar. */
    public static function pembayaranAktif(): bool
    {
        return self::ambil('pembayaran_aktif') === '1';
    }

    /** Yang masih harus dilengkapi sebelum pembayaran bisa dinyalakan. */
    public static function kekurangan(): array
    {
        $kurang = [];
        foreach (array_keys(JenisPelatihan::DAFTAR) as $j) {
            if (self::tarif($j) === null) {
                $kurang[] = 'tarif ' . JenisPelatihan::singkat($j);
            }
        }
        if (!self::ambil('qris_berkas')) {
            $kurang[] = 'gambar QRIS';
        }
        if (!self::ambil('qris_nama')) {
            $kurang[] = 'nama penerima';
        }

        return $kurang;
    }
}
