<?php

namespace App\Support;

/**
 * Jenis pelatihan. Kodenya disimpan di kolom pelatihan.jenis dan nanti dipakai
 * untuk menentukan tarif, jadi jangan mengganti kode yang sudah dipakai.
 */
class JenisPelatihan
{
    public const LAINNYA = 'Pelatihan Lainnya';

    /** [kode => [nama yang dicetak di syahadah, keterangan di formulir]] */
    public const DAFTAR = [
        'pkdtm1'  => ['PKDTM 1', 'PKDTM 1, Pelatihan Kader Dasar Taruna Melati 1'],
        'pkmtm2'  => ['PKMTM 2', 'PKMTM 2, Pelatihan Kader Madya Taruna Melati 2'],
        'pkptmu'  => ['PKPTMU', 'PKPTMU, Pelatihan Kader Paripurna Taruna Melati Utama'],
        'pfp1'    => ['Pelatihan Fasilitator Pendamping 1', 'PFP 1, Pelatihan Fasilitator Pendamping 1'],
        'pfp2'    => ['Pelatihan Fasilitator Pendamping 2', 'PFP 2, Pelatihan Fasilitator Pendamping 2'],
        'pfpn'    => ['Pelatihan Fasilitator Pendamping Nasional', 'PFP Nasional, Pelatihan Fasilitator Pendamping Nasional'],
        'lainnya' => [self::LAINNYA, 'Pelatihan lainnya (isi sendiri)'],
    ];

    /** [nama => keterangan] untuk pilihan di formulir */
    public static function pilihan(): array
    {
        return array_column(self::DAFTAR, 1, 0);
    }

    public static function singkat(?string $kode): string
    {
        return $kode === 'lainnya' || !isset(self::DAFTAR[$kode]) ? 'Lainnya' : strtok(self::DAFTAR[$kode][1], ',');
    }

    public static function kode(string $nama): string
    {
        return array_search($nama, array_column(array_map(fn ($k, $v) => [$k, $v[0]], array_keys(self::DAFTAR), self::DAFTAR), 1, 0), true) ?: 'lainnya';
    }

    /** Mengenali jenis dari nama yang diketik, untuk pelatihan lama. */
    public static function tebak(?string $nama): string
    {
        $n = ' ' . trim(preg_replace('/[^a-z0-9]+/', ' ', strtolower((string) $nama))) . ' ';
        $ada = fn (string $pola) => (bool) preg_match("/ (?:$pola) /", $n);

        if ($ada('.*fasilitator pendamping.*') || $ada('pfp ?(?:1|2|i|ii|nasional)') ) {
            return $ada('.*nasional') ? 'pfpn' : ($ada('(?:.* )?(?:pfp ?)?(?:2|ii)(?: .*)?') ? 'pfp2' : ($ada('(?:.* )?(?:pfp ?)?(?:1|i)(?: .*)?') ? 'pfp1' : 'lainnya'));
        }
        if ($ada('(?:.* )?(?:pkptmu|taruna melati utama)(?: .*)?')) {
            return 'pkptmu';
        }
        if ($ada('(?:.* )?(?:pkdtm ?(?:1|i)?|taruna melati (?:1|i))(?: .*)?')) {
            return 'pkdtm1';
        }
        if ($ada('(?:.* )?(?:pkmtm ?(?:2|ii)|taruna melati (?:2|ii))(?: .*)?')) {
            return 'pkmtm2';
        }

        return 'lainnya';
    }
}
