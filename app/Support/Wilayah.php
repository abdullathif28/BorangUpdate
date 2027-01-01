<?php

namespace App\Support;

use App\Models\User;

/**
 * Daftar provinsi dan kabupaten/kota, untuk menghubungkan akun Daerah ke Wilayahnya.
 * Datanya di resources/data/wilayah.json. Kode mengikuti kode resmi pemerintah,
 * misalnya 33 untuk Jawa Tengah dan 33.24 untuk Kabupaten Kendal.
 */
class Wilayah
{
    private static ?array $isi = null;

    /** @return array<string, array{nama: string, daerah: array<string, string>}> */
    public static function semua(): array
    {
        return self::$isi ??= json_decode(file_get_contents(resource_path('data/wilayah.json')), true)['provinsi'];
    }

    public static function namaProvinsi(?string $kode): ?string
    {
        return self::semua()[$kode]['nama'] ?? null;
    }

    public static function namaDaerah(?string $kode): ?string
    {
        return self::semua()[substr((string) $kode, 0, 2)]['daerah'][$kode] ?? null;
    }

    /**
     * Nama pimpinan resmi. Kata "Kabupaten" hanya dipakai kalau ada kota yang
     * namanya sama, misalnya Kabupaten Magelang dan Kota Magelang.
     */
    public static function namaPimpinan(string $tingkat, string $provinsi, ?string $daerah): string
    {
        if ($tingkat === 'Wilayah') {
            return 'PW IPM ' . self::namaProvinsi($provinsi);
        }
        $nama = self::namaDaerah($daerah);
        $inti = preg_replace('/^Kabupaten /', '', $nama);

        return 'PD IPM ' . (in_array("Kota $inti", self::semua()[$provinsi]['daerah'], true) ? $nama : $inti);
    }

    /**
     * Menebak provinsi dan daerah dari nama akun lama, misalnya "PD IPM Batang".
     * Kalau tidak yakin hasilnya kosong, supaya Super Admin yang memilih.
     *
     * @return array{0: ?string, 1: ?string} [kode provinsi, kode daerah]
     */
    public static function tebak(?string $nama, ?string $tingkat): array
    {
        $baku = fn ($s) => trim(preg_replace('/[^a-z0-9]+/', ' ', strtolower((string) $s)));
        if (!preg_match('/^(pw|pd|pimpinan wilayah|pimpinan daerah)\s+(?:ipm|ikatan pelajar muhammadiyah)\s+(.+)$/', $baku($nama), $c)) {
            return [null, null];
        }
        $wilayah = in_array($c[1], ['pw', 'pimpinan wilayah'], true);
        if ($wilayah !== ($tingkat === 'Wilayah')) {
            return [null, null];
        }

        $cari  = preg_replace('/^kab /', 'kabupaten ', $c[2]);
        $cocok = [];
        foreach (self::semua() as $kode => $p) {
            if ($wilayah) {
                if ($baku($p['nama']) === $cari) {
                    $cocok[] = [(string) $kode, null];
                }
                continue;
            }
            foreach ($p['daerah'] as $kd => $n) {
                if (in_array($cari, [$baku($n), preg_replace('/^(kabupaten|kota) /', '', $baku($n))], true)) {
                    $cocok[] = [(string) $kode, (string) $kd];
                }
            }
        }

        return count($cocok) === 1 ? $cocok[0] : [null, null];
    }

    /** Akun lain yang sudah memakai wilayah atau daerah ini. Akun yang ditolak tidak dihitung. */
    public static function pemilik(string $tingkat, ?string $provinsi, ?string $daerah, ?int $kecuali = null): ?User
    {
        $kode = $tingkat === 'Wilayah' ? $provinsi : $daerah;
        if (!$kode) {
            return null;
        }

        return User::where('role', 'admin')->where('tingkat_pimpinan', $tingkat)->where('status', '<>', 'rejected')
            ->where($tingkat === 'Wilayah' ? 'kode_provinsi' : 'kode_daerah', $kode)
            ->when($kecuali, fn ($q) => $q->where('id', '<>', $kecuali))
            ->first();
    }

    /** Kode yang sudah punya akun, untuk menandai pilihan di formulir. */
    public static function terpakai(?int $kecuali = null): array
    {
        return User::where('role', 'admin')->where('status', '<>', 'rejected')->whereNotNull('kode_provinsi')
            ->when($kecuali, fn ($q) => $q->where('id', '<>', $kecuali))
            ->get(['tingkat_pimpinan', 'kode_provinsi', 'kode_daerah'])
            ->map(fn ($u) => $u->tingkat_pimpinan === 'Wilayah' ? $u->kode_provinsi : $u->kode_daerah)
            ->filter()->unique()->values()->all();
    }

    /** Aturan isian provinsi dan daerah. Dipakai di pendaftaran, tambah admin, dan ubah admin. */
    public static function aturan($request, bool $wajib = true, ?int $kecuali = null): array
    {
        $tingkat  = $request->input('tingkat_pimpinan');
        $provinsi = is_string($request->input('kode_provinsi')) ? $request->input('kode_provinsi') : '';
        $isi      = $wajib ? 'required' : 'nullable';
        $ganda    = function ($kolom, $nilai, $gagal) use ($tingkat, $provinsi, $kecuali) {
            $milik = self::pemilik($tingkat, $provinsi, $tingkat === 'Daerah' ? $nilai : null, $kecuali);
            if ($milik) {
                $gagal("{$milik->nama_pimpinan} sudah punya akun. Satu " . strtolower($tingkat) . ' hanya bisa punya satu akun.');
            }
        };

        return [
            'tingkat_pimpinan' => 'required|in:Wilayah,Daerah',
            'kode_provinsi'    => array_merge([$isi, 'string', \Illuminate\Validation\Rule::in(array_map('strval', array_keys(self::semua())))], $tingkat === 'Wilayah' ? [$ganda] : []),
            'kode_daerah'      => $tingkat === 'Daerah'
                ? [$wajib || $provinsi !== '' ? 'required' : 'nullable', 'string', \Illuminate\Validation\Rule::in(array_map('strval', array_keys(self::semua()[$provinsi]['daerah'] ?? []))), $ganda]
                : 'nullable',
        ];
    }

    public const PESAN = [
        'tingkat_pimpinan.required' => 'Pilih tingkat pimpinan.',
        'kode_provinsi.required'    => 'Pilih provinsi.',
        'kode_provinsi.in'          => 'Provinsi tidak dikenal.',
        'kode_daerah.required'      => 'Pilih kabupaten atau kota.',
        'kode_daerah.in'            => 'Kabupaten atau kota tidak sesuai dengan provinsinya.',
    ];
}
