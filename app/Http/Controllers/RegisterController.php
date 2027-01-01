<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Support\Wilayah;

class RegisterController extends Controller
{
    // Form pendaftaran admin
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $request->validate(Wilayah::aturan($request) + [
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
        ], Wilayah::PESAN);

        // Namanya dibuat dari pilihan, jadi penulisannya selalu sama
        $daerah = $request->tingkat_pimpinan === 'Daerah' ? $request->kode_daerah : null;
        $nama   = Wilayah::namaPimpinan($request->tingkat_pimpinan, $request->kode_provinsi, $daerah);

        User::create([
            'name'             => $nama,
            'username'         => User::usernameUnik($nama),
            'email'            => $request->email,
            'password'         => $request->password,
            'role'             => 'admin',
            'status'           => 'pending',
            'nama_pimpinan'    => $nama,
            'tingkat_pimpinan' => $request->tingkat_pimpinan,
            'kode_provinsi'    => $request->kode_provinsi,
            'kode_daerah'      => $daerah,
            'nama_ketum'       => $request->nama_ketum,
            'nomor_hp'         => $request->nomor_hp,
            'jumlah_cabang'    => $request->jumlah_cabang,
        ]);

        return redirect('/login')->with('success', 'Pendaftaran berhasil! Akun Anda sedang menunggu persetujuan Super Admin.');
    }
}
