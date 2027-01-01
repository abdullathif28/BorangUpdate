<?php

namespace App\Http\Controllers;

use App\Models\AyatPelatihan;
use App\Models\FgdPelatihan;
use App\Models\games;
use App\Models\Imamah_kajian;
use App\Models\Pelatihan;
use App\Models\MateriPelatihan;
use App\Support\JenisPelatihan;
use App\Traits\PelatihanContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PelatihanController extends Controller
{
    use PelatihanContext;

    public function index()
    {
        $user = Auth::user();
        if ($user->isSuperadmin()) {
            $pelatihan = Pelatihan::with('admin')->latest()->get();
        } else {
            $pelatihan = Pelatihan::where('admin_id', $user->id)->latest()->get();
        }
        $pelatihanAktifId = $this->getActivePelatihanId();
        return view('pelatihan.index', compact('pelatihan', 'pelatihanAktifId'));
    }

    public function create()
    {
        $jenisPelatihan = JenisPelatihan::pilihan();
        return view('pelatihan.create', compact('jenisPelatihan'));
    }

    public function destroy($id)
    {
        $user      = Auth::user();
        $pelatihan = Pelatihan::findOrFail($id);

        if ($user->isAdmin() && $pelatihan->admin_id !== $user->id) {
            abort(403);
        }
        $pelatihan->tolakJikaTerkunci();

        if (session('pelatihan_konteks_id') == $id) {
            session()->forget('pelatihan_konteks_id');
        }

        $pelatihan->delete();
        return redirect()->route('pelatihan.index')->with('success', 'Pelatihan berhasil dihapus.');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_lfp'              => 'required|string|max:255',
            'email_lfp'             => 'required|email|max:255',
            'nama_mot'              => 'required|string|max:255',
            'nba_mot'               => 'required|string|max:255',
            'nama_asisten_mot'      => 'required|string|max:255',
            'hp_asisten_mot'        => 'required|string|max:15',
            // Poin 3: nama_pelatihan_pilihan dari dropdown
            'nama_pelatihan_pilihan'=> ['required', 'string', \Illuminate\Validation\Rule::in(array_keys(JenisPelatihan::pilihan()))],
            // Jika pilih "Pelatihan Lainnya", wajib isi nama_pelatihan_custom
            'nama_pelatihan_custom' => ['required_if:nama_pelatihan_pilihan,' . JenisPelatihan::LAINNYA, 'nullable', 'string', 'max:255', function ($kolom, $nilai, $gagal) use ($request) {
                // Jenis yang sudah ada di daftar tidak boleh didaftarkan sebagai "Lainnya"
                $jenis = JenisPelatihan::tebak($nilai);
                if ($request->nama_pelatihan_pilihan === JenisPelatihan::LAINNYA && $jenis !== 'lainnya') {
                    $gagal('Pilih "' . JenisPelatihan::singkat($jenis) . '" dari daftar jenis pelatihan, jangan diketik sendiri.');
                }
            }],
            'penyelenggara'         => 'required|string|max:255',
            'nama_ketum'            => 'required|string|max:255',
            'nba_ketum'             => 'required|string|max:255',
            // Poin 3: tanggal_mulai + tanggal_selesai (menggantikan tanggal_pelatihan)
            'tanggal_mulai'         => 'required|date',
            'tanggal_selesai'       => 'required|date|after_or_equal:tanggal_mulai',
            'tempat_pelatihan'      => 'required|string|max:255',
            'jumlah_materi'         => 'required|integer|min:1',
            'jumlah_fgd'            => 'required|integer|min:1',
            'jumlah_hafalan'        => 'required|integer|min:1',
            'jumlah_kajian'         => 'required|integer|min:1',
            'jumlah_games'          => 'required|integer|min:1',
            'nama_materi'           => 'required|array|min:1',
            'nama_materi.*'         => 'required|string',
            'nama_kajian'           => 'required|array|min:1',
            'nama_kajian.*'         => 'required|string',
            'nama_games'            => 'required|array|min:1',
            'nama_games.*'          => 'required|string',
            'nama_ayat'             => 'required|array|min:1',
            'nama_ayat.*'           => 'required|string',
        ]);

        // Tentukan nama pelatihan final
        if ($request->nama_pelatihan_pilihan === 'Pelatihan Lainnya') {
            $namaPelatihan = trim($request->nama_pelatihan_custom);
        } else {
            $namaPelatihan = $request->nama_pelatihan_pilihan;
        }

        $pelatihan = Pelatihan::create([
            'admin_id'           => Auth::id(),
            'status'             => 'pending',
            'token_pendaftaran'  => Pelatihan::generateToken(),
            'nama_lfp'           => $validatedData['nama_lfp'],
            'email_lfp'          => $validatedData['email_lfp'],
            'nama_mot'           => $validatedData['nama_mot'],
            'nba_mot'            => $validatedData['nba_mot'],
            'nama_asisten_mot'   => $validatedData['nama_asisten_mot'],
            'hp_asisten_mot'     => $validatedData['hp_asisten_mot'],
            'nama_pelatihan'     => $namaPelatihan,
            'jenis'              => JenisPelatihan::kode($request->nama_pelatihan_pilihan),
            'penyelenggara'      => $validatedData['penyelenggara'],
            'nama_ketum'         => $validatedData['nama_ketum'],
            'nba_ketum'          => $validatedData['nba_ketum'],
            'tanggal_mulai'      => $validatedData['tanggal_mulai'],
            'tanggal_selesai'    => $validatedData['tanggal_selesai'],
            'tempat_pelatihan'   => $validatedData['tempat_pelatihan'],
            'jumlah_materi'      => $validatedData['jumlah_materi'],
            'jumlah_fgd'         => $validatedData['jumlah_fgd'],
            'jumlah_hafalan'     => $validatedData['jumlah_hafalan'],
            'jumlah_kajian'      => $validatedData['jumlah_kajian'],
            'jumlah_games'       => $validatedData['jumlah_games'],
        ]);

        // FGD
        for ($i = 1; $i <= $request->jumlah_fgd; $i++) {
            FgdPelatihan::create(['pelatihan_id' => $pelatihan->id, 'nama_fgd' => "FGD $i"]);
        }

        // Materi
        foreach ($validatedData['nama_materi'] as $urutan => $materi) {
            MateriPelatihan::create([
                'nama_materi'  => $materi,
                'pelatihan_id' => $pelatihan->id,
                'urutan'       => $urutan + 1,
            ]);
        }

        // Kajian/Imamah
        foreach ($validatedData['nama_kajian'] as $urutan => $kajian) {
            Imamah_kajian::create([
                'nama_kajian'  => $kajian,
                'pelatihan_id' => $pelatihan->id,
                'urutan'       => $urutan + 1,
            ]);
        }

        // Games
        foreach ($validatedData['nama_games'] as $urutan => $g) {
            games::create([
                'nama_games'   => $g,
                'pelatihan_id' => $pelatihan->id,
                'urutan'       => $urutan + 1,
            ]);
        }

        // Ayat Hafalan
        foreach ($validatedData['nama_ayat'] as $urutan => $ayat) {
            AyatPelatihan::create([
                'pelatihan_id' => $pelatihan->id,
                'nama_ayat'    => $ayat,
                'urutan'       => $urutan + 1,
            ]);
        }

        return redirect()->route('pelatihan.index')
            ->with('success', 'Pelatihan berhasil didaftarkan! Menunggu konfirmasi Super Admin. Token pendaftaran peserta: <strong>' . $pelatihan->token_pendaftaran . '</strong>');
    }

    public function show($id)
    {
        $user      = Auth::user();
        $pelatihan = Pelatihan::with(['fgd', 'materi', 'pesertas', 'ayatPelatihan', 'imamahKajian', 'games'])->findOrFail($id);

        if ($user->isAdmin() && $pelatihan->admin_id !== $user->id) {
            abort(403);
        }

        return view('pelatihan.show', compact('pelatihan'));
    }
}
