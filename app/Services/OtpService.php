<?php

namespace App\Services;

use App\Models\OtpCode;
use App\Models\User;
use App\Notifications\KodeOtp;
use Illuminate\Support\Facades\Notification;

class OtpService
{
    public const RESET_PASSWORD   = 'reset_password';
    public const VERIFIKASI_EMAIL = 'verifikasi_email';

    public const BERLAKU_MENIT = 10;
    public const MAKS_PERCOBAAN = 5;   // salah tebak per kode
    public const JEDA_DETIK = 60;      // jarak minimal antar pengiriman
    public const MAKS_PER_JAM = 5;     // jumlah kode per akun per jam

    /**
     * Detik yang harus ditunggu sebelum boleh meminta kode lagi (0 = boleh).
     */
    public function harusMenunggu(User $user, string $tujuan): int
    {
        $sejamTerakhir = OtpCode::where('user_id', $user->id)
            ->where('tujuan', $tujuan)
            ->where('created_at', '>', now()->subHour())
            ->orderBy('created_at')
            ->get(['created_at']);

        if ($sejamTerakhir->isEmpty()) {
            return 0;
        }

        $tunggu = $sejamTerakhir->last()->created_at->timestamp + self::JEDA_DETIK - now()->timestamp;

        if ($sejamTerakhir->count() >= self::MAKS_PER_JAM) {
            $tunggu = max($tunggu, $sejamTerakhir->first()->created_at->timestamp + 3600 - now()->timestamp);
        }

        return max(0, (int) $tunggu);
    }

    /**
     * Buat kode baru (kode lama otomatis hangus) lalu kirim ke $email.
     */
    public function kirim(User $user, string $tujuan, string $email): void
    {
        // Bersihkan kode lama supaya tabel tidak menumpuk
        OtpCode::where('created_at', '<', now()->subDay())->delete();

        OtpCode::where('user_id', $user->id)
            ->where('tujuan', $tujuan)
            ->whereNull('dipakai_at')
            ->update(['kedaluwarsa_at' => now()->subSecond()]);

        $kode = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        OtpCode::create([
            'user_id'        => $user->id,
            'tujuan'         => $tujuan,
            'email'          => $email,
            'kode_hash'      => $this->hash($kode),
            'kedaluwarsa_at' => now()->addMinutes(self::BERLAKU_MENIT),
        ]);

        Notification::route('mail', $email)->notifyNow(new KodeOtp($kode, $tujuan));
    }

    /**
     * Periksa kode. Mengembalikan datanya jika benar (dan langsung hangus), null jika salah.
     */
    public function periksa(User $user, string $tujuan, string $kode): ?OtpCode
    {
        $otp = OtpCode::where('user_id', $user->id)
            ->where('tujuan', $tujuan)
            ->whereNull('dipakai_at')
            ->where('kedaluwarsa_at', '>', now())
            ->latest('id')
            ->first();

        if (!$otp) {
            return null;
        }

        // Dihitung dulu sebelum dibandingkan, supaya batasnya tidak bisa dilewati
        // dengan mengirim banyak tebakan bersamaan.
        $masihBoleh = OtpCode::whereKey($otp->id)
            ->where('percobaan', '<', self::MAKS_PERCOBAAN)
            ->increment('percobaan');

        if (!$masihBoleh || !hash_equals($otp->kode_hash, $this->hash($kode))) {
            return null;
        }

        // Satu kode hanya bisa dipakai satu kali
        $dipakai = OtpCode::whereKey($otp->id)->whereNull('dipakai_at')->update(['dipakai_at' => now()]);

        return $dipakai ? $otp : null;
    }

    private function hash(string $kode): string
    {
        return hash_hmac('sha256', $kode, (string) config('app.key'));
    }
}
