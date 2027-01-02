<?php

namespace App\Http\Controllers;

use App\Models\MateriPelatihan;
use App\Models\AyatPelatihan;
use App\Models\Peserta;
use App\Models\Pelatihan;
use App\Support\KelengkapanNilai;
use App\Traits\AksesPelatihan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class SyahadahController extends Controller
{
    use AksesPelatihan;

    /**
     * Kumpulkan semua data nilai untuk satu peserta.
     * Dipakai bersama oleh export() dan preview().
     */
    private function buildData(int $pesertaId): array
    {
        $peserta = Peserta::with(array_merge(['pelatihan'], KelengkapanNilai::MUAT))->findOrFail($pesertaId);

        $this->pastikanBolehLihat($peserta->pelatihan);
        self::tolakJikaDitahan($peserta);

        return $this->dataPeserta($peserta);
    }

    private function dataPeserta(Peserta $peserta): array
    {
        $pelatihan  = $peserta->pelatihan;
        $materiList = $pelatihan
            ? MateriPelatihan::where('pelatihan_id', $pelatihan->id)->get()
            : collect();

        $nilaiHafalan    = $peserta->hafalanNilai->isEmpty() ? null : round($peserta->hafalanScore(), 1);
        $nilaiObsProses  = $peserta->observasiProsesAverage() ?? 0;
        $nilaiPendalaman = $peserta->observasiPendalamanAverage();
        $nilaiImamah     = $peserta->observasiImamahAverage();
        $nilaiGames      = $peserta->observasiGamesAverage();
        $nilaiPretest    = $peserta->pretest;
        $nilaiPosttest   = $peserta->posttest;

        $rataRata   = $peserta->averageRaportScore();
        $predikat   = $peserta->predikatRaport();
        $keterangan = $peserta->keteranganBimbingan();

        // Jumlah ayat untuk info hafalan
        $totalAyat   = $pelatihan ? AyatPelatihan::where('pelatihan_id', $pelatihan->id)->count() : 0;
        $hafalAyat   = $peserta->hafalanNilai->where('hafal', true)->count();

        return compact(
            'peserta', 'pelatihan', 'materiList',
            'nilaiHafalan', 'nilaiObsProses', 'nilaiPendalaman',
            'nilaiImamah', 'nilaiGames',
            'nilaiPretest', 'nilaiPosttest',
            'rataRata', 'predikat', 'keterangan',
            'totalAyat', 'hafalAyat'
        );
    }

    public function export($peserta_id)
    {
        $data = $this->buildData((int) $peserta_id);
        if (!$data['pelatihan']) {
            return $this->tanpaPelatihan();
        }

        return $this->buatPdf([$data])->download("syahadah_{$data['peserta']->nama}.pdf");
    }

    /** Menampilkan PDF yang sama di browser, tanpa mengunduh. */
    public function preview($peserta_id)
    {
        $data = $this->buildData((int) $peserta_id);
        if (!$data['pelatihan']) {
            return $this->tanpaPelatihan();
        }

        return $this->buatPdf([$data])->stream('syahadah.pdf');
    }

    private function buatPdf(array $daftar)
    {
        // Tempat DomPDF menyimpan huruf yang sudah diproses
        File::ensureDirectoryExists(storage_path('fonts'));

        return Pdf::loadView('syahadah.certificate', compact('daftar'))->setPaper('a4', 'landscape');
    }

    /**
     * Syahadah atau raport banyak peserta sekaligus dalam satu PDF.
     * Tanpa pilihan peserta berarti semua peserta di pelatihan itu.
     */
    public function banyak(Request $request, int $pelatihanId)
    {
        $data = $request->validate([
            'jenis' => 'required|in:syahadah,raport',
            'ids'   => 'nullable|array|max:500',
            'ids.*' => 'integer',
            'tanda' => 'nullable|alpha_num|max:40',
        ]);
        $pelatihan = Pelatihan::findOrFail($pelatihanId);
        $this->pastikanBolehLihat($pelatihan);

        $peserta = Peserta::with(KelengkapanNilai::MUAT)
            ->where('pelatihan_id', $pelatihan->id)
            ->when(!empty($data['ids']), fn ($q) => $q->whereIn('id', $data['ids']))
            ->orderBy('nama')->get();
        $tahan   = $pelatihan->pesertaTertahan($peserta);
        $peserta = $peserta->reject(fn ($p) => isset($tahan[$p->id]))->values();
        if ($peserta->isEmpty()) {
            return back()->with('error', $tahan ? 'Syahadah dan raport peserta ini belum bisa diunduh karena belum dibayar.' : 'Tidak ada peserta yang bisa diunduh.');
        }
        $peserta->each->setRelation('pelatihan', $pelatihan);

        // Puluhan halaman butuh waktu dan memori lebih dari halaman biasa
        @set_time_limit(300);
        $batas = function_exists('ini_parse_quantity') ? ini_parse_quantity((string) ini_get('memory_limit')) : 1;
        if ($batas > 0 && $batas < 512 * 1024 * 1024) {
            @ini_set('memory_limit', '512M');
        }

        $pdf = $data['jenis'] === 'raport'
            ? RekapitulasiController::pdfRaport($pelatihan, $peserta)
            : $this->buatPdf($peserta->map(fn ($p) => $this->dataPeserta($p))->all());

        $unduhan = $pdf->download("{$data['jenis']}_{$pelatihan->kodeNama()}_{$peserta->count()}-peserta.pdf");

        // Penanda untuk halaman bahwa filenya sudah siap
        return empty($data['tanda']) ? $unduhan
            : $unduhan->withCookie(cookie('unduh_' . $data['tanda'], '1', 2, '/', null, null, false));
    }

    /** Syahadah dan raport ditahan sampai pesertanya dibayar. */
    public static function tolakJikaDitahan(Peserta $peserta): void
    {
        if ($peserta->pelatihan && $peserta->pelatihan->pesertaTertahan($peserta->newCollection([$peserta]))) {
            throw new \Illuminate\Http\Exceptions\HttpResponseException(response()->view('pesan', [
                'judul' => 'Belum bisa diunduh',
                'isi'   => 'Peserta ini belum dibayar. Syahadah dan raportnya terbuka setelah Bendahara mengonfirmasi pembayarannya.',
            ], 402));
        }
    }

    private function tanpaPelatihan()
    {
        return response()->view('pesan', [
            'judul' => 'Syahadah belum bisa dibuat',
            'isi'   => 'Peserta ini belum terhubung ke pelatihan mana pun, jadi nama, tanggal, dan tempat pelatihannya belum ada.',
        ], 404);
    }
}
