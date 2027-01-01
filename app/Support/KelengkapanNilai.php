<?php

namespace App\Support;

use App\Models\Pelatihan;

/**
 * Mencari nilai yang belum diisi sebelum syahadah dicetak atau pelatihan ditutup.
 * Hanya untuk memberi peringatan, tidak pernah mengubah nilai.
 */
class KelengkapanNilai
{
    private const RELASI = [
        'materi'     => 'observasiProses',
        'pendalaman' => 'observasiPendalaman',
        'imamah'     => 'observasiImamah',
        'games'      => 'observasiGames',
    ];

    public const MUAT = ['hafalanNilai', 'observasiProses', 'observasiPendalaman', 'observasiImamah', 'observasiGames'];

    /**
     * @return array{semua: string[], peserta: array<int, string[]>}
     *   semua   : komponen yang belum diisi untuk siapa pun (mungkin memang tidak dipakai)
     *   peserta : [id peserta => komponen yang masih kurang], hanya yang kurang
     */
    public static function periksa(Pelatihan $pelatihan, $peserta): array
    {
        if ($peserta->isEmpty()) {
            return ['semua' => [], 'peserta' => []];
        }
        $peserta->loadMissing(self::MUAT);

        // [nama komponen => [id peserta => [sudah, seharusnya]]]
        $isi = [];
        foreach (['pretest' => 'Pretest', 'posttest' => 'Posttest'] as $kolom => $nama) {
            foreach ($peserta as $p) {
                $isi[$nama][$p->id] = [is_null($p->$kolom) ? 0 : 1, 1];
            }
        }
        foreach (IndikatorPenilaian::daftar() as $jenis => $j) {
            $sesi = $j['item']::where('pelatihan_id', $pelatihan->id)->pluck('id')->all();
            foreach ($sesi ? $peserta : [] as $p) {
                $sudah = $p->{self::RELASI[$jenis]}->pluck($j['kunci'])->intersect($sesi)->unique()->count();
                $isi[$j['judul']][$p->id] = [$sudah, count($sesi)];
            }
        }
        if ($pelatihan->ayatPelatihan()->exists()) {
            foreach ($peserta as $p) {
                $isi['Hafalan'][$p->id] = [$p->hafalanNilai->isEmpty() ? 0 : 1, 1];
            }
        }

        $hasil = ['semua' => [], 'peserta' => []];
        foreach ($isi as $nama => $tiap) {
            if (!array_filter(array_column($tiap, 0))) {
                $hasil['semua'][] = $nama;
                continue;
            }
            foreach ($tiap as $id => [$sudah, $harus]) {
                if ($sudah < $harus) {
                    $hasil['peserta'][$id][] = $harus > 1 ? "$nama ($sudah dari $harus)" : $nama;
                }
            }
        }

        return $hasil;
    }

    /** Kalimat peringatan untuk kotak konfirmasi, kosong kalau semuanya lengkap. */
    public static function kalimat(Pelatihan $pelatihan): string
    {
        $semua = $pelatihan->pesertas;
        $cek   = self::periksa($pelatihan, $semua);
        $teks  = '';
        if ($cek['peserta']) {
            $teks .= 'Perhatian: nilai ' . count($cek['peserta']) . ' dari ' . $semua->count() . ' peserta belum lengkap. ';
        }
        if ($cek['semua']) {
            $teks .= 'Belum diisi untuk siapa pun: ' . implode(', ', $cek['semua']) . '. ';
        }

        return $teks;
    }
}
