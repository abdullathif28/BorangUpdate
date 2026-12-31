<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\User;

class ResetPasswordAdminController extends Controller
{
    public function __invoke($id)
    {
        $admin = User::where('role', 'admin')->findOrFail($id);

        // 12 karakter acak, tanpa huruf/angka yang mirip (0/O, 1/l/I)
        $huruf = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789';
        $acak  = '';
        for ($i = 0; $i < 12; $i++) {
            $acak .= $huruf[random_int(0, strlen($huruf) - 1)];
        }
        $passwordBaru = implode('-', str_split($acak, 4));

        $admin->gantiPassword($passwordBaru);

        return redirect()->back()->with('reset_info', [
            'nama'     => $admin->nama_pimpinan ?? $admin->name,
            'email'    => $admin->email,
            'password' => $passwordBaru,
        ]);
    }
}
