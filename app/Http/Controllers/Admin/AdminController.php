<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Superadmin\SuperadminController;
use App\Models\Pelatihan;
use App\Models\Peserta;
use App\Models\User;
use App\Traits\PelatihanContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    use PelatihanContext;

    protected function adminId()
    {
        return Auth::id();
    }

    // ===== DASHBOARD ADMIN =====
    public function dashboard()
    {
        $admin = Auth::user();

        if ($admin->isSuperadmin()) {
            return redirect()->route('superadmin.dashboard');
        }

        $totalPelatihan   = Pelatihan::where('admin_id', $this->adminId())->count();

        // Semua pelatihan berstatus 'aktif' milik admin ini (bisa lebih dari 1)
        $aktifPelatihan   = Pelatihan::where('admin_id', $this->adminId())
                                ->where('status', 'aktif')
                                ->count();
        $pendingPelatihan = Pelatihan::where('admin_id', $this->adminId())
                                ->where('status', 'pending')
                                ->count();
        $totalPeserta     = Peserta::whereHas('pelatihan', fn($q) => $q->where('admin_id', $this->adminId()))->count();
        $totalSubRole     = User::where('admin_id', $this->adminId())->count();

        // Pelatihan terbaru (5) untuk tabel ringkasan
        $recentPelatihan  = Pelatihan::where('admin_id', $this->adminId())->latest()->take(5)->get();

        // Semua pelatihan aktif — ditampilkan sebagai "sedang berjalan"
        $pelatihansAktif  = Pelatihan::where('admin_id', $this->adminId())
                                ->where('status', 'aktif')
                                ->with('pesertas')
                                ->latest()
                                ->get();

        // Poin 2: Breakdown jenis pelatihan milik admin ini (semua status)
        $semuaPelatihanAdmin = Pelatihan::where('admin_id', $this->adminId())->get();
        $breakdown           = \App\Http\Controllers\Superadmin\SuperadminController::hitungBreakdown($semuaPelatihanAdmin);

        // Kemajuan penilaian tiap pelatihan aktif: berapa yang sudah dinilai dari seharusnya
        $kemajuan = [];
        foreach ($pelatihansAktif as $pa) {
            $ids    = $pa->pesertas->pluck('id');
            $jumlah = $ids->count();
            foreach (\App\Support\IndikatorPenilaian::daftar() as $jenis => $j) {
                $item = $j['item']::where('pelatihan_id', $pa->id)->pluck('id');
                $kemajuan[$pa->id][] = [
                    'nama'  => $j['judul'],
                    'url'   => ['materi' => 'keaktifan.index', 'pendalaman' => 'observasiPendalaman.index', 'imamah' => 'observasiImamahKajian.index', 'games' => 'observasigames.index'][$jenis],
                    'sudah' => $j['nilai']::whereIn('peserta_id', $ids)->whereIn($j['kunci'], $item)->count(),
                    'semua' => $item->count() * $jumlah,
                ];
            }
            $kemajuan[$pa->id][] = [
                'nama'  => 'Hafalan',
                'url'   => 'hafalan.index',
                'sudah' => \App\Models\HafalanNilai::whereIn('peserta_id', $ids)->distinct()->count('peserta_id'),
                'semua' => $pa->ayatPelatihan()->exists() ? $jumlah : 0,
            ];
        }

        return view('admin.dashboard', compact(
            'kemajuan',
            'admin',
            'totalPelatihan',
            'aktifPelatihan',
            'pendingPelatihan',
            'totalPeserta',
            'totalSubRole',
            'recentPelatihan',
            'pelatihansAktif',
            'breakdown'
        ));
    }

    // ===== KELOLA SUB-ROLE =====
    public function subRoleIndex()
    {
        $user = Auth::user();
        if ($user->isSuperadmin()) {
            $subRoles = User::whereIn('role', ['iot', 'mog', 'observer'])->with('pelatihanTugas', 'admin')->get();
        } else {
            $subRoles = User::where('admin_id', $this->adminId())->with('pelatihanTugas')->get();
        }
        return view('admin.subrole.index', compact('subRoles'));
    }

    public function subRoleCreate()
    {
        $user = Auth::user();
        if ($user->isSuperadmin()) {
            // Superadmin bisa assign ke semua pelatihan aktif
            $pelatihan = Pelatihan::where('status', 'aktif')->with('admin')->latest()->get();
        } else {
            // Admin bisa assign ke SEMUA pelatihan aktif miliknya (bukan hanya satu)
            $pelatihan = Pelatihan::where('admin_id', $this->adminId())
                ->where('status', 'aktif')
                ->latest()
                ->get();
        }
        return view('admin.subrole.create', compact('pelatihan'));
    }

    public function subRoleStore(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'role'         => 'required|in:iot,mog,observer',
            'email'        => 'required|email|unique:users',
            'pelatihan_id' => 'required|exists:pelatihan,id',
        ]);

        $user = Auth::user();
        if ($user->isSuperadmin()) {
            $pelatihan = Pelatihan::findOrFail($request->pelatihan_id);
        } else {
            // Admin hanya bisa assign ke pelatihan miliknya
            $pelatihan = Pelatihan::where('id', $request->pelatihan_id)
                ->where('admin_id', $this->adminId())
                ->firstOrFail();
        }

        do {
            $token = strtoupper(Str::random(8));
        } while (User::where('token_login', $token)->exists());

        $assignedAdminId = $user->isSuperadmin() ? $pelatihan->admin_id : $this->adminId();

        User::create([
            'name'         => $request->name,
            'username'     => User::usernameUnik($request->name),
            'email'        => $request->email,
            'password'     => Str::random(16),
            'role'         => $request->role,
            'admin_id'     => $assignedAdminId,
            'pelatihan_id' => $pelatihan->id,
            'token_login'  => $token,
            'status'       => 'approved',
        ]);

        return redirect()->route('admin.subrole.index')
            ->with('success', "Akun berhasil dibuat untuk pelatihan <strong>" . e($pelatihan->nama_pelatihan) . "</strong>. Token login: <strong>{$token}</strong>");
    }

    /**
     * Anggota tim yang boleh dikelola: Super Admin semua tim, admin hanya timnya sendiri.
     */
    private function timYangDikelola()
    {
        return User::whereIn('role', ['iot', 'mog', 'observer'])
            ->when(!Auth::user()->isSuperadmin(), fn ($q) => $q->where('admin_id', $this->adminId()));
    }

    public function subRoleResetToken($id)
    {
        $subRole = $this->timYangDikelola()->findOrFail($id);

        do {
            $token = strtoupper(Str::random(8));
        } while (User::where('token_login', $token)->exists());

        $subRole->update(['token_login' => $token]);

        return redirect()->route('admin.subrole.index')
            ->with('success', "Token berhasil direset menjadi: <strong>{$token}</strong>");
    }

    public function subRoleDestroy($id)
    {
        $this->timYangDikelola()->findOrFail($id)->delete();
        return redirect()->route('admin.subrole.index')->with('success', 'Akun sub-role berhasil dihapus.');
    }
}
