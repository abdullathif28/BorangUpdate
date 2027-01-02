<?php

namespace App\Http\Controllers;

use App\Models\Pelatihan;
use App\Models\Peserta;
use App\Models\User;
use App\Support\KelengkapanNilai;
use App\Support\Wilayah;
use App\Traits\AksesPelatihan;
use Illuminate\Support\Facades\Auth;

/**
 * Pantauan Admin Wilayah atas daerah di provinsinya. Hanya melihat dan mengunduh:
 * tidak ada satu pun fungsi di sini yang mengubah data.
 */
class PantauController extends Controller
{
    use AksesPelatihan;

    public function index()
    {
        $wilayah = $this->wilayah();
        $daerah  = $wilayah->daerahBinaan()
            ->with(['pelatihan' => fn ($q) => $q->withCount('pesertas')->latest('tanggal_mulai')])
            ->orderBy('nama_pimpinan')->get();

        $semuaDaerah = Wilayah::semua()[$wilayah->kode_provinsi]['daerah'];
        $belumPunya  = array_diff_key($semuaDaerah, array_flip($daerah->pluck('kode_daerah')->filter()->all()));
        $pelatihan   = $daerah->pluck('pelatihan')->flatten();

        return view('pantau.index', compact('wilayah', 'daerah', 'semuaDaerah', 'belumPunya', 'pelatihan'));
    }

    public function daerah(int $id)
    {
        $daerah    = $this->wilayah()->daerahBinaan()->findOrFail($id);
        $pelatihan = $daerah->pelatihan()->withCount('pesertas')->latest('tanggal_mulai')->get();

        return view('pantau.daerah', compact('daerah', 'pelatihan'));
    }

    public function pelatihan(int $id)
    {
        $pelatihan = $this->pelatihanBinaan($id);
        $peserta   = Peserta::with(KelengkapanNilai::MUAT)->where('pelatihan_id', $pelatihan->id)->orderBy('nama')->get();
        $kurang    = KelengkapanNilai::periksa($pelatihan, $peserta);

        return view('pantau.pelatihan', compact('pelatihan', 'peserta', 'kurang') + ['tahan' => $pelatihan->pesertaTertahan($peserta)]);
    }

    public function peringkat(int $id)
    {
        return RekapitulasiController::pdfPeringkat($this->pelatihanBinaan($id))->download('peringkat_' . $id . '.pdf');
    }

    private function wilayah(): User
    {
        abort_unless(Auth::user()->isWilayah(), 403, 'Halaman ini khusus Admin Wilayah.');

        return Auth::user();
    }

    private function pelatihanBinaan(int $id): Pelatihan
    {
        $this->wilayah();
        $pelatihan = Pelatihan::with('admin')->findOrFail($id);
        abort_unless($this->wilayahMembina($pelatihan), 404);

        return $pelatihan;
    }
}
