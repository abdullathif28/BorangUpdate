<?php

namespace App\Services;

/**
 * Gambar, huruf, dan logo untuk syahadah dan raport. Semuanya ada di
 * resources/syahadah.
 *
 * Logo: unggah ke resources/syahadah/logo-ipm.png (boleh .jpg). Kalau filenya
 * belum ada, dokumen tetap rapi tanpa logo.
 */
class DesainDokumen
{
    public function file(string $nama): string
    {
        return resource_path('syahadah/' . $nama);
    }

    /**
     * @return array{file:string,lebar:float,tinggi:float}|null Ukuran dalam mm
     */
    public function logo(float $tinggi, float $maksLebar): ?array
    {
        foreach (['png', 'jpg', 'jpeg'] as $jenis) {
            $file   = $this->file("logo-ipm.$jenis");
            $ukuran = is_file($file) ? @getimagesize($file) : false;
            if (!$ukuran || $ukuran[1] < 1) {
                continue;
            }

            $lebar = $tinggi * $ukuran[0] / $ukuran[1];
            if ($lebar > $maksLebar) {
                $tinggi *= $maksLebar / $lebar;
                $lebar   = $maksLebar;
            }

            return ['file' => $this->kecilkan($file, $ukuran), 'lebar' => round($lebar, 2), 'tinggi' => round($tinggi, 2)];
        }

        return null;
    }

    /**
     * Logo beresolusi besar membuat PDF lambat, jadi dipakai salinan kecilnya.
     * Salinan dibuat ulang sendiri kalau file logo diganti.
     */
    private function kecilkan(string $file, array $ukuran): string
    {
        $maks = 900;
        if (max($ukuran[0], $ukuran[1]) <= $maks || !function_exists('imagecreatetruecolor')) {
            return $file;
        }

        $salinan = storage_path('fonts/logo-' . md5($file . filemtime($file) . filesize($file)) . '.png');
        if (is_file($salinan)) {
            return $salinan;
        }

        $asal = @imagecreatefromstring((string) file_get_contents($file));
        if (!$asal) {
            return $file;
        }

        $skala = $maks / max($ukuran[0], $ukuran[1]);
        $lebar = max(1, (int) round($ukuran[0] * $skala));
        $tinggi = max(1, (int) round($ukuran[1] * $skala));
        $baru  = imagecreatetruecolor($lebar, $tinggi);
        imagealphablending($baru, false);
        imagesavealpha($baru, true);
        imagecopyresampled($baru, $asal, 0, 0, 0, 0, $lebar, $tinggi, $ukuran[0], $ukuran[1]);

        return @imagepng($baru, $salinan) ? $salinan : $file;
    }

    /** Ukuran huruf mengecil sedikit demi sedikit kalau teksnya panjang. */
    public static function ukuran(?string $teks, float $maks, int $muat, float $min): float
    {
        $panjang = mb_strlen((string) $teks);

        return $panjang <= $muat ? $maks : max($min, round($maks * $muat / $panjang, 1));
    }
}
