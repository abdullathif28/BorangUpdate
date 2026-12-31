<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

/*
 * Ganti password Super Admin lewat Terminal (password tidak tampil di layar):
 *   php artisan akun:password-superadmin
 */
Artisan::command('akun:password-superadmin', function () {
    $daftar = \App\Models\User::where('role', 'superadmin')->orderBy('id')->get();

    if ($daftar->isEmpty()) {
        $this->error('Tidak ada akun dengan role superadmin.');
        return 1;
    }

    $user = $daftar->first();
    if ($daftar->count() > 1) {
        $email = $this->choice('Ada lebih dari satu Super Admin. Pilih akunnya', $daftar->pluck('email')->all());
        $user  = $daftar->firstWhere('email', $email);
    }

    $this->info('Akun: ' . $user->email);
    $baru = (string) $this->secret('Password baru (minimal 12 karakter, tidak tampil saat diketik)');

    if (strlen($baru) < 12 || strlen($baru) > 72) {
        $this->error('Gagal: password harus 12 sampai 72 karakter.');
        return 1;
    }
    if ($baru !== (string) $this->secret('Ketik sekali lagi')) {
        $this->error('Gagal: kedua password tidak sama.');
        return 1;
    }

    $user->gantiPassword($baru);
    $this->info('Berhasil. Silakan login dengan password baru.');
    return 0;
})->purpose('Ganti password Super Admin');

/*
 * Tes pengiriman email:
 *   php artisan akun:tes-email alamat@gmail.com
 */
Artisan::command('akun:tes-email {alamat}', function (string $alamat) {
    try {
        \Illuminate\Support\Facades\Mail::raw(
            'Tes email Borang Digital berhasil.',
            fn ($m) => $m->to($alamat)->subject('Tes email Borang Digital')
        );
    } catch (\Throwable $e) {
        $this->error('Gagal mengirim: ' . $e->getMessage());
        return 1;
    }

    if (in_array(config('mail.default'), ['log', 'array'], true)) {
        $this->warn('Email TIDAK dikirim: MAIL_MAILER di .env masih "' . config('mail.default') . '".');
        return 1;
    }

    $this->info('Terkirim dari ' . config('mail.from.address') . '. Cek Inbox dan Spam.');
    return 0;
})->purpose('Tes pengiriman email');
