<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Support\BatasLogin;

class LoginController extends Controller
{
    public function show()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Terlalu sering salah: tunggu sebentar
        $batas = new BatasLogin($request);
        if ($detik = $batas->tunggu()) {
            $kolom = $request->filled('email') ? 'email' : 'token_login';
            return back()->withErrors([$kolom => "Terlalu banyak percobaan. Coba lagi dalam {$detik} detik."])->withInput($request->only('email'));
        }

        // Cek apakah input adalah token (sub-role login)
        if ($request->filled('token_login') && !$request->filled('email')) {
            return $this->loginWithToken($request, $batas);
        }

        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $batas->berhasil();
            $user = Auth::user();

            // Cek status admin
            if ($user->role === 'admin' && $user->status !== 'approved') {
                Auth::logout();
                $msg = $user->status === 'pending'
                    ? 'Akun Anda masih menunggu persetujuan Super Admin.'
                    : 'Pendaftaran Anda ditolak. Silakan hubungi Super Admin.';
                return back()->with('error', $msg);
            }

            $request->session()->regenerate();
            return $this->redirectByRole($user);
        }

        $batas->salah();
        return back()->withErrors(['email' => 'Email atau password tidak sesuai.'])->withInput($request->only('email'));
    }

    protected function loginWithToken(Request $request, BatasLogin $batas)
    {
        $request->validate(['token_login' => 'required|string']);

        $user = User::where('token_login', strtoupper($request->token_login))->first();

        if (!$user) {
            $batas->salah();
            return back()->withErrors(['token_login' => 'Token tidak valid.']);
        }

        $batas->berhasil();
        Auth::login($user);
        $request->session()->regenerate();
        return $this->redirectByRole($user);
    }

    protected function redirectByRole(User $user): \Illuminate\Http\RedirectResponse
    {
        return match($user->role) {
            'superadmin' => redirect()->route('superadmin.dashboard'),
            'admin'      => redirect()->route('admin.dashboard'),
            'bendahara'  => redirect()->route('bendahara.beranda'),
            'iot'        => redirect()->route('keaktifan.imamah.index'),
            'mog'        => redirect()->route('keaktifan.games.index'),
            'observer'   => redirect()->route('keaktifan.index'),
            default      => redirect('/dashboard'),
        };
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
