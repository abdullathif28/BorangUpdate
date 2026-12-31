<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * Halaman "Akun Saya" untuk Admin dan Super Admin.
 */
class UserProfileController extends Controller
{
    public function show(Request $request)
    {
        return view('akun.index', [
            'user'         => $request->user(),
            'emailPending' => $request->session()->get('email_pending'),
        ]);
    }

    public function updatePassword(Request $request)
    {
        $request->validateWithBag('gantiPassword', [
            'password_lama' => ['required', 'current_password'],
            'password'      => ['required', 'string', 'min:8', 'max:72', 'confirmed', 'different:password_lama'],
        ]);

        $request->user()->gantiPassword($request->password, $request->session()->getId());

        return redirect()->route('profile')->with('success', 'Password berhasil diganti.');
    }

    /** Langkah 1: kirim kode ke email yang ingin dipakai. */
    public function kirimKodeEmail(Request $request, OtpService $otp)
    {
        $user = $request->user();

        $request->validateWithBag('gantiEmail', [
            'email'         => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password_lama' => ['required', 'current_password'],
        ]);

        if ($request->email === $user->email && $user->email_verified_at) {
            return back()->withErrors(['email' => 'Email ini sudah terverifikasi.'], 'gantiEmail');
        }

        if ($detik = $otp->harusMenunggu($user, OtpService::VERIFIKASI_EMAIL)) {
            return back()->withInput()->withErrors(
                ['email' => 'Tunggu ' . ($detik > 60 ? ceil($detik / 60) . ' menit' : $detik . ' detik') . ' sebelum meminta kode lagi.'],
                'gantiEmail'
            );
        }

        try {
            $otp->kirim($user, OtpService::VERIFIKASI_EMAIL, $request->email);
        } catch (\Throwable $e) {
            report($e);
            return back()->withInput()->withErrors(
                ['email' => 'Kode gagal dikirim. Periksa alamatnya, atau hubungi pengelola jika terus gagal.'],
                'gantiEmail'
            );
        }

        $request->session()->put('email_pending', $request->email);

        return redirect()->route('profile')->with('success', 'Kode OTP sudah dikirim. Cek juga folder Spam.');
    }

    /** Langkah 2: kode benar, baru email akun diganti dan ditandai terverifikasi. */
    public function verifikasiEmail(Request $request, OtpService $otp)
    {
        $request->validateWithBag('verifikasiEmail', ['kode' => ['required', 'digits:6']]);

        $user = $request->user();
        $data = $otp->periksa($user, OtpService::VERIFIKASI_EMAIL, $request->kode);

        if (!$data) {
            return back()->withErrors(['kode' => 'Kode salah atau sudah kedaluwarsa.'], 'verifikasiEmail');
        }

        if (User::where('email', $data->email)->where('id', '!=', $user->id)->exists()) {
            return back()->withErrors(['kode' => 'Email itu sudah dipakai akun lain.'], 'verifikasiEmail');
        }

        DB::transaction(function () use ($user, $data) {
            $user->forceFill(['email' => $data->email])->save();
            $user->forceFill(['email_verified_at' => now()])->save();
        });

        $request->session()->forget('email_pending');

        return redirect()->route('profile')->with('success', 'Email berhasil diverifikasi.');
    }

    public function batalEmail(Request $request)
    {
        $request->session()->forget('email_pending');

        return redirect()->route('profile');
    }
}
