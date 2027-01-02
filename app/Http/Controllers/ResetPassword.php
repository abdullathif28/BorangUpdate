<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\Request;

/**
 * Lupa password dengan kode OTP ke email.
 *
 * Kode hanya dikirim ke email yang SUDAH terverifikasi. Akun dengan email yang
 * belum terverifikasi (misalnya email asal-asalan) direset oleh Super Admin,
 * supaya kode tidak terkirim ke alamat milik orang lain.
 */
class ResetPassword extends Controller
{
    public function show()
    {
        return view('auth.reset-password');
    }

    public function send(Request $request, OtpService $otp)
    {
        $request->validate(['email' => ['required', 'email']]);

        $user = $this->cariAkun($request->email);

        if ($user && $otp->harusMenunggu($user, OtpService::RESET_PASSWORD) === 0) {
            // Dikirim setelah halaman tampil, supaya lama prosesnya tidak
            // membocorkan apakah suatu email terdaftar.
            dispatch(function () use ($user) {
                try {
                    $otp = app(OtpService::class);
                    // Dicek lagi, untuk berjaga dari dua permintaan yang datang bersamaan
                    if ($otp->harusMenunggu($user, OtpService::RESET_PASSWORD) === 0) {
                        $otp->kirim($user, OtpService::RESET_PASSWORD, $user->email);
                    }
                } catch (\Throwable $e) {
                    report($e);
                }
            })->afterResponse();
        }

        // Pesannya sengaja sama, baik emailnya terdaftar maupun tidak.
        $request->session()->put('reset_email', $request->email);

        return redirect()->route('reset-password.otp')
            ->with('success', 'Jika email tersebut terdaftar dan sudah terverifikasi, kode OTP sudah kami kirim. Cek juga folder Spam.');
    }

    public function formOtp(Request $request)
    {
        if (!$request->session()->has('reset_email')) {
            return redirect()->route('reset-password');
        }

        return view('auth.reset-password-otp', ['email' => $request->session()->get('reset_email')]);
    }

    public function update(Request $request, OtpService $otp)
    {
        $email = $request->session()->get('reset_email');
        if (!$email) {
            return redirect()->route('reset-password');
        }

        $request->validate([
            'kode'     => ['required', 'digits:6'],
            'password' => ['required', 'string', 'min:8', 'max:72', 'confirmed'],
        ]);

        $user = $this->cariAkun($email);

        if (!$user || !$otp->periksa($user, OtpService::RESET_PASSWORD, $request->kode)) {
            return back()->withErrors(['kode' => 'Kode salah atau sudah kedaluwarsa. Periksa lagi atau minta kode baru.']);
        }

        $user->gantiPassword($request->password);
        $request->session()->forget('reset_email');

        return redirect()->route('login')->with('success', 'Password berhasil diganti. Silakan masuk dengan password baru.');
    }

    private function cariAkun(string $email): ?User
    {
        return User::where('email', $email)
            ->whereIn('role', ['admin', 'superadmin', 'bendahara'])
            ->where('status', 'approved')
            ->whereNotNull('email_verified_at')
            ->first();
    }
}
