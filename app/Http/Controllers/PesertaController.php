<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peserta;
use App\Models\Pelatihan;
use App\Support\KelengkapanNilai;
use App\Traits\PelatihanContext;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PesertaController extends Controller
{
    use PelatihanContext;

    /**
     * Menampilkan peserta berdasarkan pelatihan aktif admin
     */
    public function index()
    {
        $user        = Auth::user();
        $pelatihan   = $this->getActivePelatihan();
        $allPelatihan = $this->getAccessiblePelatihan();

        if (!$pelatihan) {
            return view('peserta.index', [
                'peserta'      => collect(),
                'pelatihan'    => null,
                'allPelatihan' => $allPelatihan,
            ]);
        }

        $peserta = Peserta::with(KelengkapanNilai::MUAT)->where('pelatihan_id', $pelatihan->id)->orderBy('nama')->get();
        $kurang  = KelengkapanNilai::periksa($pelatihan, $peserta);
        $sampah  = Peserta::onlyTrashed()->where('pelatihan_id', $pelatihan->id)->count();
        $tahan   = $pelatihan->pesertaTertahan($peserta);
        // Nama yang muncul lebih dari sekali, mungkin orang yang sama mendaftar dua kali
        $ganda   = $peserta->groupBy(fn ($p) => Peserta::namaBaku($p->nama))->filter(fn ($g) => $g->count() > 1)->flatten()->pluck('id')->flip();

        return view('peserta.index', compact('peserta', 'pelatihan', 'allPelatihan', 'kurang', 'sampah', 'ganda', 'tahan'));
    }

    /**
     * Form tambah peserta (admin input manual)
     */
    public function create()
    {
        $allPelatihan = $this->getAccessiblePelatihan();
        $pelatihanAktif = $this->getActivePelatihan();
        return view('peserta.create', compact('allPelatihan', 'pelatihanAktif'));
    }

    /**
     * Simpan peserta baru (admin manual)
     */
    public function store(Request $request)
    {
        $request->validate([
            'pelatihan_id'  => 'required|exists:pelatihan,id',
            'nama'          => 'required|string|max:255',
            'asal_pimpinan' => 'required|string|max:255',
            'alamat'        => 'required|string|max:255',
            'ttl'           => 'required|string|max:255',
            'jenis_kelamin' => 'required|string|max:20',
            'nomor_hp'      => 'required|string|max:15',
            'moto_hidup'    => 'nullable|string|max:255',
        ]);

        $user      = Auth::user();
        $pelatihan = Pelatihan::findOrFail($request->pelatihan_id);

        // Admin hanya bisa tambah ke pelatihan miliknya
        if ($user->isAdmin() && $pelatihan->admin_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses ke pelatihan ini.');
        }
        $pelatihan->tolakJikaTerkunci();

        if (!$this->daftarkan($pelatihan, $request)) {
            return back()->withInput()->withErrors(['nama' => "{$request->nama} dengan nomor HP itu sudah terdaftar di pelatihan ini."]);
        }

        // Set pelatihan aktif ke yang baru ditambahkan
        $this->setPelatihanKonteks($pelatihan->id);

        return redirect()->route('peserta.index')->with('success', 'Peserta berhasil ditambahkan.');
    }

    /**
     * Form edit peserta
     */
    public function edit($id)
    {
        $peserta      = Peserta::findOrFail($id);
        $allPelatihan = $this->getAccessiblePelatihan();
        $this->authorizeAccess($peserta);
        return view('peserta.edit', compact('peserta', 'allPelatihan'));
    }

    /**
     * Update peserta
     */
    public function update(Request $request, $id)
    {
        $peserta = Peserta::findOrFail($id);
        $this->authorizeAccess($peserta);
        $peserta->pelatihan?->tolakJikaTerkunci();

        $request->validate([
            'nama'          => 'required|string|max:255',
            'asal_pimpinan' => 'required|string|max:255',
            'alamat'        => 'required|string|max:255',
            'ttl'           => 'required|string|max:255',
            'jenis_kelamin' => 'required|string|max:20',
            'nomor_hp'      => 'nullable|string|max:15',
            'moto_hidup'    => 'nullable|string|max:255',
        ]);

        $data = $request->only([
            'nama', 'asal_pimpinan', 'alamat', 'ttl',
            'jenis_kelamin', 'nomor_hp', 'moto_hidup',
        ]);
        // Isian yang dikosongkan dikirim sebagai null, padahal kolomnya tidak boleh NULL
        $peserta->update(array_map(fn ($v) => $v ?? '', $data));

        return redirect()->route('peserta.index')->with('success', 'Peserta berhasil diperbarui.');
    }

    /**
     * Hapus peserta
     */
    public function destroy($id)
    {
        $peserta = Peserta::findOrFail($id);
        $this->authorizeAccess($peserta);
        $peserta->pelatihan?->tolakJikaTerkunci();
        $peserta->delete();
        return redirect()->route('peserta.index')->with('success', "{$peserta->nama} dipindahkan ke Sampah.");
    }

    /** Peserta yang sudah dihapus dari pelatihan yang sedang dipilih. */
    public function sampah()
    {
        $pelatihan    = $this->getActivePelatihan();
        $allPelatihan = $this->getAccessiblePelatihan();
        $peserta      = $pelatihan
            ? Peserta::onlyTrashed()->with(KelengkapanNilai::MUAT)->where('pelatihan_id', $pelatihan->id)->latest('deleted_at')->get()
            : collect();

        return view('peserta.sampah', compact('peserta', 'pelatihan', 'allPelatihan'));
    }

    public function pulihkan($id)
    {
        $peserta = $this->dariSampah($id);
        $peserta->restore();
        return redirect()->route('peserta.sampah')->with('success', "{$peserta->nama} dipulihkan bersama nilainya.");
    }

    public function hapusSelamanya($id)
    {
        $peserta = $this->dariSampah($id);
        $peserta->forceDelete();
        return redirect()->route('peserta.sampah')->with('success', "{$peserta->nama} dihapus selamanya.");
    }

    private function dariSampah($id): Peserta
    {
        $peserta = Peserta::onlyTrashed()->findOrFail($id);
        $this->authorizeAccess($peserta);
        $peserta->pelatihan?->tolakJikaTerkunci();
        return $peserta;
    }

    /**
     * Mendaftarkan peserta, kecuali orang yang sama sudah ada di pelatihan ini.
     * Pelatihannya ditahan sebentar supaya tombol yang ditekan dua kali tidak
     * menghasilkan dua peserta.
     */
    private function daftarkan(Pelatihan $pelatihan, Request $request): ?Peserta
    {
        return DB::transaction(function () use ($pelatihan, $request) {
            Pelatihan::whereKey($pelatihan->id)->lockForUpdate()->first();
            if (Peserta::kembaran($pelatihan->id, $request->nama, $request->nomor_hp)) {
                return null;
            }

            return Peserta::create([
                'pelatihan_id'  => $pelatihan->id,
                'nama'          => $request->nama,
                'asal_pimpinan' => $request->asal_pimpinan,
                'alamat'        => $request->alamat,
                'ttl'           => $request->ttl,
                'jenis_kelamin' => $request->jenis_kelamin,
                'nomor_hp'      => $request->nomor_hp,
                'moto_hidup'    => $request->moto_hidup ?? '', // kolomnya tidak boleh NULL
            ]);
        });
    }

    /**
     * Form publik — peserta daftar mandiri dengan token pelatihan
     */
    public function formPublik(Request $request)
    {
        $token     = $request->query('token');
        $pelatihan = null;
        $error     = null;

        if ($token) {
            $pelatihan = Pelatihan::where('token_pendaftaran', strtoupper($token))
                ->where('status', 'aktif')
                ->first();
            if (!$pelatihan) {
                $error = 'Token tidak valid atau pelatihan tidak aktif.';
            }
        }

        return view('peserta.createguest', compact('token', 'pelatihan', 'error'));
    }

    /**
     * Simpan pendaftaran publik peserta berdasarkan token
     */
    public function storePublik(Request $request)
    {
        $request->validate([
            'token_pendaftaran' => 'required|string',
            'nama'              => 'required|string|max:255',
            'asal_pimpinan'     => 'required|string|max:255',
            'alamat'            => 'required|string|max:255',
            'ttl'               => 'required|string|max:255',
            'jenis_kelamin'     => 'required|string|max:20',
            'nomor_hp'          => 'required|string|max:15',
            'moto_hidup'        => 'nullable|string|max:255',
        ]);

        $pelatihan = Pelatihan::where('token_pendaftaran', strtoupper($request->token_pendaftaran))
            ->where('status', 'aktif')
            ->first();

        if (!$pelatihan) {
            return back()->withErrors(['token_pendaftaran' => 'Token tidak valid atau pelatihan tidak aktif.'])->withInput();
        }

        if (!$this->daftarkan($pelatihan, $request)) {
            return back()->withInput()->withErrors(['nama' => 'Anda sudah terdaftar di pelatihan ini, jadi tidak perlu mengisi formulir lagi.']);
        }

        return redirect()->route('login')
            ->with('success', "Pendaftaran berhasil! Anda terdaftar di pelatihan: {$pelatihan->nama_pelatihan}");
    }

    /**
     * Pastikan user hanya bisa akses peserta dari pelatihannya
     */
    private function authorizeAccess(Peserta $peserta): void
    {
        $user = Auth::user();
        if ($user->isSuperadmin()) return;

        // Load pelatihan if not already loaded
        $pelatihan = $peserta->pelatihan ?? $peserta->load('pelatihan')->pelatihan;

        // If peserta has no pelatihan, deny access (data integrity issue)
        if (!$pelatihan) {
            abort(403, 'Peserta ini tidak terikat ke pelatihan manapun.');
        }

        if ($pelatihan->admin_id !== $user->getEffectiveAdminId()) {
            abort(403, 'Anda tidak memiliki akses ke data peserta ini.');
        }
    }
}
