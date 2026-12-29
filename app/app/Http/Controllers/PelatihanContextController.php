<?php

namespace App\Http\Controllers;

use App\Models\Pelatihan;
use App\Traits\PelatihanContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PelatihanContextController extends Controller
{
    use PelatihanContext;

    /**
     * Set pelatihan konteks ke session.
     *
     * Perubahan: tidak ada lagi pembatasan "hanya pelatihan aktif".
     * Admin bisa memilih pelatihan apa pun miliknya (aktif, pending, selesai)
     * sebagai konteks halaman. Ini memungkinkan admin mengelola
     * lebih dari 1 pelatihan aktif secara bersamaan dengan cukup
     * berganti konteks lewat selector.
     */
    public function setAktif(Request $request)
    {
        $request->validate(['pelatihan_id' => 'required|exists:pelatihan,id']);

        $user      = Auth::user();
        $pelatihan = Pelatihan::findOrFail($request->pelatihan_id);

        // Sub-role tidak bisa ganti pelatihan
        if ($user->isSubRole()) {
            return redirect()->back()->with('error', 'Tim sub-role tidak dapat mengganti pelatihan. Pelatihan sudah ditetapkan oleh admin.');
        }

        // Admin hanya bisa pilih pelatihan miliknya sendiri
        if ($user->isAdmin() && $pelatihan->admin_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses ke pelatihan ini.');
        }

        // Simpan pilihan ke session
        $this->setPelatihanKonteks($pelatihan->id);

        return redirect()->back()->with('success', "Konteks pelatihan diubah ke: <strong>{$pelatihan->nama_pelatihan}</strong>");
    }
}
