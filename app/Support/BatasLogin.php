<?php

namespace App\Support;

use Illuminate\Cache\RateLimiter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * Menahan login 1 menit setelah 5 kali salah.
 *
 * Panitia di satu lokasi biasanya memakai wifi yang sama, jadi alamat internetnya
 * juga sama. Karena itu batas 5 kali dihitung per akun (login email) atau per
 * perangkat (login token). Satu alamat internet baru ditahan setelah 40 kali salah.
 */
class BatasLogin
{
    private const DETIK = 60;

    private RateLimiter $hitung;
    private array $batas;

    public function __construct(Request $request)
    {
        $this->hitung = new RateLimiter(Cache::store('file'));
        $pelaku = $request->filled('email')
            ? 'akun:' . mb_strtolower(trim((string) $request->input('email'))) . '|' . $request->ip()
            : 'perangkat:' . $request->session()->getId();
        $this->batas = [
            'login:' . sha1($pelaku)                    => 5,
            'login:' . sha1('alamat:' . $request->ip()) => 40,
        ];
    }

    /** Sisa waktu tunggu dalam detik, 0 kalau boleh mencoba. */
    public function tunggu(): int
    {
        $sisa = 0;
        foreach ($this->batas as $kunci => $maks) {
            if ($this->hitung->tooManyAttempts($kunci, $maks)) {
                $sisa = max($sisa, $this->hitung->availableIn($kunci), 1);
            }
        }

        return $sisa;
    }

    public function salah(): void
    {
        foreach ($this->batas as $kunci => $maks) {
            $this->hitung->hit($kunci, self::DETIK);
        }
    }

    public function berhasil(): void
    {
        $this->hitung->clear(array_key_first($this->batas));
    }
}
