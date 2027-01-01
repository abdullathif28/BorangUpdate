<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\Pelatihan;
use App\Models\Peserta;
use App\Models\User;
use Illuminate\Http\Request;

class SuperadminController extends Controller
{
    // ===== HELPER: Kategorisasi Jenis Pelatihan =====
    /**
     * Mengembalikan jenis pelatihan berdasarkan nama.
     * Dipakai bersama di dashboard admin dan superadmin.
     */
    public static function getJenisPelatihan(string $nama): string
    {
        $nama = strtolower($nama);
        if (str_contains($nama, 'pkdtm') || str_contains($nama, 'taruna melati 1') || str_contains($nama, 'kader dasar')) {
            return 'pkdtm1';
        }
        if (str_contains($nama, 'pkmtm 2') || str_contains($nama, 'taruna melati 2') || str_contains($nama, 'kader muda')) {
            return 'pkmtm2';
        }
        if (str_contains($nama, 'pkmtm 3') || str_contains($nama, 'taruna melati 3') || str_contains($nama, 'kader madya')) {
            return 'pkmtm3';
        }
        if (str_contains($nama, 'pkptmu') || str_contains($nama, 'taruna melati utama') || str_contains($nama, 'kader paripurna')) {
            return 'pkptmu';
        }
        return 'lainnya';
    }

    /**
     * Hitung breakdown jumlah pelatihan per jenis dari koleksi.
     */
    public static function hitungBreakdown($koleksiPelatihan): array
    {
        $breakdown = [
            'pkdtm1' => 0,
            'pkmtm2' => 0,
            'pkmtm3' => 0,
            'pkptmu' => 0,
            'lainnya' => 0,
        ];
        foreach ($koleksiPelatihan as $p) {
            $jenis = self::getJenisPelatihan($p->nama_pelatihan);
            $breakdown[$jenis]++;
        }
        return $breakdown;
    }

    // ===== DASHBOARD =====
    public function dashboard()
    {
        $totalAdmin       = User::where('role', 'admin')->where('status', 'approved')->count();
        $pendingAdmin     = User::where('role', 'admin')->where('status', 'pending')->count();
        $totalPelatihan   = Pelatihan::count();
        $pendingPelatihan = Pelatihan::where('status', 'pending')->count();
        $aktifPelatihan   = Pelatihan::where('status', 'aktif')->count();
        $totalPeserta     = Peserta::count();

        $recentPelatihan = Pelatihan::with('admin')->latest()->take(5)->get();
        $recentAdmins    = User::where('role', 'admin')->where('status', 'pending')->latest()->take(5)->get();

        // Poin 2: Breakdown jenis pelatihan (semua pelatihan, semua status)
        $semuaPelatihan  = Pelatihan::all();
        $breakdown       = self::hitungBreakdown($semuaPelatihan);

        $menunggu = Pelatihan::with('admin')->where('status', 'pending')->latest()->get();

        return view('superadmin.dashboard', compact(
            'menunggu',
            'totalAdmin', 'pendingAdmin', 'totalPelatihan',
            'pendingPelatihan', 'aktifPelatihan', 'totalPeserta',
            'recentPelatihan', 'recentAdmins',
            'breakdown'
        ));
    }

    // ===== KELOLA ADMIN =====
    public function adminIndex()
    {
        $admins = User::where('role', 'admin')->with('pelatihan')->latest()->paginate(15);
        return view('superadmin.admin.index', compact('admins'));
    }

    public function adminEdit($id)
    {
        $admin = User::where('role', 'admin')->findOrFail($id);
        return view('superadmin.admin.edit', compact('admin'));
    }

    public function adminUpdate(Request $request, $id)
    {
        $admin = User::where('role', 'admin')->findOrFail($id);
        $request->validate([
            'nama_pimpinan'    => 'required|string|max:255',
            'tingkat_pimpinan' => 'nullable|string|max:100',
            'nama_ketum'       => 'nullable|string|max:255',
            'nomor_hp'         => 'nullable|string|max:20',
            'jumlah_cabang'    => 'nullable|integer',
            'email'            => 'required|email|unique:users,email,' . $id,
        ]);

        $admin->update($request->only([
            'nama_pimpinan', 'tingkat_pimpinan', 'nama_ketum',
            'nomor_hp', 'jumlah_cabang', 'email',
        ]));

        return redirect()->route('superadmin.admin.index')->with('success', 'Data admin berhasil diperbarui.');
    }

    public function adminApprove($id)
    {
        $admin = User::findOrFail($id);
        $admin->update(['status' => 'approved']);
        return redirect()->back()->with('success', "Admin {$admin->nama_pimpinan} berhasil disetujui.");
    }

    public function adminReject(Request $request, $id)
    {
        $request->validate(['catatan' => 'nullable|string']);
        $admin = User::findOrFail($id);
        $admin->update(['status' => 'rejected', 'catatan_penolakan' => $request->catatan]);
        return redirect()->back()->with('success', "Pendaftaran admin {$admin->nama_pimpinan} ditolak.");
    }


    public function adminResetPassword(Request $request, $id)
    {
        $admin = User::where('role', 'admin')->findOrFail($id);

        // Generate password baru yang mudah dibaca: 3 kata + 4 angka
        $words    = ['Kader', 'IPM', 'Borang', 'Login', 'Akses', 'Admin', 'Taruna', 'Melati'];
        $word     = $words[array_rand($words)];
        $numbers  = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);
        $newPassword = $word . $numbers;

        $admin->update(['password' => $newPassword]);

        return redirect()->back()->with('reset_info', [
            'nama'     => $admin->nama_pimpinan,
            'email'    => $admin->email,
            'password' => $newPassword,
        ]);
    }

    public function adminDestroy($id)
    {
        User::findOrFail($id)->delete();
        return redirect()->route('superadmin.admin.index')->with('success', 'Admin berhasil dihapus.');
    }

    // ===== KELOLA PELATIHAN =====
    public function pelatihanIndex()
    {
        $pelatihan = Pelatihan::with('admin')->latest()->paginate(15);
        return view('superadmin.pelatihan.index', compact('pelatihan'));
    }

    public function pelatihanShow($id)
    {
        $pelatihan = Pelatihan::with(['admin', 'materi', 'pesertas', 'ayatPelatihan', 'imamahKajian', 'games'])->findOrFail($id);
        return view('superadmin.pelatihan.show', compact('pelatihan'));
    }

    public function pelatihanEdit($id)
    {
        $pelatihan = Pelatihan::findOrFail($id);
        return view('superadmin.pelatihan.edit', compact('pelatihan'));
    }

    public function pelatihanUpdate(Request $request, $id)
    {
        $pelatihan = Pelatihan::findOrFail($id);
        $request->validate([
            'nama_pelatihan'  => 'required|string|max:255',
            'penyelenggara'   => 'required|string|max:255',
            'nama_mot'        => 'nullable|string|max:255',
            // Poin 3: tanggal_pelatihan diganti tanggal_mulai + tanggal_selesai
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'tempat_pelatihan'=> 'required|string|max:255',
            'nama_ketum'      => 'nullable|string|max:255',
        ]);

        $pelatihan->update($request->only([
            'nama_pelatihan', 'penyelenggara', 'nama_mot', 'nba_mot',
            'nama_asisten_mot', 'hp_asisten_mot',
            'tanggal_mulai', 'tanggal_selesai',
            'tempat_pelatihan', 'nama_ketum', 'nba_ketum',
            'nama_lfp', 'email_lfp',
        ]));

        return redirect()->route('superadmin.pelatihan.show', $id)->with('success', 'Data pelatihan berhasil diperbarui.');
    }

    public function pelatihanApprove($id)
    {
        $pelatihan = Pelatihan::findOrFail($id);
        $pelatihan->update(['status' => 'aktif', 'catatan_superadmin' => null]);
        return redirect()->back()->with('success', "Pelatihan '{$pelatihan->nama_pelatihan}' berhasil diaktifkan.");
    }

    public function pelatihanReject(Request $request, $id)
    {
        $request->validate(['catatan' => 'nullable|string']);
        $pelatihan = Pelatihan::findOrFail($id);
        $pelatihan->update(['status' => 'ditolak', 'catatan_superadmin' => $request->catatan]);
        return redirect()->back()->with('success', "Pelatihan '{$pelatihan->nama_pelatihan}' ditolak.");
    }

    public function pelatihanTutup($id)
    {
        Pelatihan::findOrFail($id)->update(['status' => 'selesai']);
        return redirect()->back()->with('success', 'Pelatihan ditutup.');
    }

    public function pelatihanBuka($id)
    {
        Pelatihan::findOrFail($id)->update(['status' => 'aktif']);
        return redirect()->back()->with('success', 'Pelatihan dibuka kembali.');
    }

    public function pelatihanDestroy($id)
    {
        Pelatihan::findOrFail($id)->delete();
        return redirect()->route('superadmin.pelatihan.index')->with('success', 'Pelatihan berhasil dihapus.');
    }

    // ===== KELOLA USER MANAGEMENT =====
    public function userIndex()
    {
        $users = User::whereNotIn('role', ['superadmin'])->with('admin')->latest()->paginate(20);
        return view('superadmin.user.index', compact('users'));
    }

    public function userCreate()
    {
        return view('superadmin.user.create');
    }

    /**
     * Membuat akun Admin yang langsung aktif. Akun IOT/MOG/Observer dibuat lewat
     * menu Tim Penilai, karena butuh pelatihan dan token login.
     */
    public function userStore(Request $request)
    {
        $request->validate([
            'nama_pimpinan'    => 'required|string|max:255',
            'tingkat_pimpinan' => 'required|in:Wilayah,Daerah',
            'nama_ketum'       => 'nullable|string|max:255',
            'nomor_hp'         => 'nullable|string|max:20',
            'email'            => 'required|email|max:255|unique:users',
            'password'         => 'required|string|min:8|max:72|confirmed',
        ]);

        User::create([
            'name'             => $request->nama_pimpinan,
            'username'         => User::usernameUnik($request->nama_pimpinan),
            'email'            => $request->email,
            'password'         => $request->password,
            'role'             => 'admin',
            'status'           => 'approved',
            'nama_pimpinan'    => $request->nama_pimpinan,
            'tingkat_pimpinan' => $request->tingkat_pimpinan,
            'nama_ketum'       => $request->nama_ketum,
            'nomor_hp'         => $request->nomor_hp,
        ]);

        return redirect()->route('superadmin.user.index')->with('success', 'Akun admin berhasil dibuat dan langsung aktif.');
    }

    public function userDestroy($id)
    {
        // Akun Super Admin tidak bisa dihapus dari sini
        User::where('role', '!=', 'superadmin')->findOrFail($id)->delete();
        return redirect()->route('superadmin.user.index')->with('success', 'User berhasil dihapus.');
    }
}
