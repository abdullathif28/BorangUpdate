<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class RegisterController extends Controller
{
    // Form pendaftaran admin
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pimpinan'    => 'required|string|max:255',
            'tingkat_pimpinan' => 'required|in:Wilayah,Daerah',
            'nama_ketum'       => 'required|string|max:255',
            'email'            => ['required', 'email', 'max:255', 'unique:users', function ($attribute, $value, $fail) {
                // Tolak domain email yang tidak ada, misalnya admin@asalasalan.xyz
                $domain = substr(strrchr($value, '@') ?: '', 1);
                if ($domain !== '' && function_exists('checkdnsrr')
                    && !checkdnsrr($domain . '.', 'MX') && !checkdnsrr($domain . '.', 'A')) {
                    $fail('Domain email tidak ditemukan. Gunakan email aktif, karena dipakai untuk lupa password.');
                }
            }],
            'nomor_hp'         => 'required|string|max:20',
            'jumlah_cabang'    => 'required|integer|min:1',
            'password'         => 'required|min:8|confirmed',
        ]);

        User::create([
            'name'             => $request->nama_pimpinan,
            'username'         => User::usernameUnik($request->nama_pimpinan),
            'email'            => $request->email,
            'password'         => $request->password,
            'role'             => 'admin',
            'status'           => 'pending',
            'nama_pimpinan'    => $request->nama_pimpinan,
            'tingkat_pimpinan' => $request->tingkat_pimpinan,
            'nama_ketum'       => $request->nama_ketum,
            'nomor_hp'         => $request->nomor_hp,
            'jumlah_cabang'    => $request->jumlah_cabang,
        ]);

        return redirect('/login')->with('success', 'Pendaftaran berhasil! Akun Anda sedang menunggu persetujuan Super Admin.');
    }
}
