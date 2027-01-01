<?php

namespace App\Http\Controllers;

use App\Models\MateriPelatihan;
use App\Models\AyatPelatihan;
use App\Models\Peserta;
use App\Traits\AksesPelatihan;
use Barryvdh\DomPDF\Facade\Pdf;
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
        $peserta = Peserta::with([
            'pelatihan',
            'hafalanNilai',
            'kultum',
            'observasiProses',
            'observasiPendalaman',
            'observasiImamah',
            'observasiGames',
        ])->findOrFail($pesertaId);

        $this->pastikanAksesPeserta($peserta);

        $pelatihan  = $peserta->pelatihan;
        $materiList = $pelatihan
            ? MateriPelatihan::where('pelatihan_id', $pelatihan->id)->get()
            : collect();

        $nilaiHafalan    = $peserta->hafalanScore();
        $nilaiObsProses  = $peserta->observasiProsesAverage() ?? 0;
        $nilaiPendalaman = $peserta->observasiPendalamanAverage() ?? 0;
        $nilaiImamah     = $peserta->observasiImamahAverage() ?? 0;
        $nilaiGames      = $peserta->observasiGamesAverage() ?? 0;
        $nilaiPretest    = $peserta->pretest ?? 0;
        $nilaiPosttest   = $peserta->posttest ?? 0;

        $nilaiKultum = 0;
        if ($peserta->kultum->isNotEmpty()) {
            $k = $peserta->kultum->first();
            $nilaiKultum = round(($k->penguasaan_materi + $k->kesesuaian_tema + $k->kefasihan + $k->adab_sikap + $k->daya_tarik) / 5, 1);
        }

        $rataRata   = $peserta->averageRaportScore();
        $predikat   = $peserta->predikatRaport();
        $keterangan = $peserta->keteranganBimbingan();

        // Jumlah ayat untuk info hafalan
        $totalAyat   = $pelatihan ? AyatPelatihan::where('pelatihan_id', $pelatihan->id)->count() : 0;
        $hafalAyat   = $peserta->hafalanNilai->where('hafal', true)->count();

        return compact(
            'peserta', 'pelatihan', 'materiList',
            'nilaiHafalan', 'nilaiObsProses', 'nilaiPendalaman',
            'nilaiImamah', 'nilaiGames', 'nilaiKultum',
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

        return $this->buatPdf($data)->download("syahadah_{$data['peserta']->nama}.pdf");
    }

    /** Menampilkan PDF yang sama di browser, tanpa mengunduh. */
    public function preview($peserta_id)
    {
        $data = $this->buildData((int) $peserta_id);
        if (!$data['pelatihan']) {
            return $this->tanpaPelatihan();
        }

        return $this->buatPdf($data)->stream('syahadah.pdf');
    }

    private function buatPdf(array $data)
    {
        // Tempat DomPDF menyimpan huruf yang sudah diproses
        File::ensureDirectoryExists(storage_path('fonts'));

        return Pdf::loadView('syahadah.certificate', $data)->setPaper('a4', 'landscape');
    }

    private function tanpaPelatihan()
    {
        return response()->view('pesan', [
            'judul' => 'Syahadah belum bisa dibuat',
            'isi'   => 'Peserta ini belum terhubung ke pelatihan mana pun, jadi nama, tanggal, dan tempat pelatihannya belum ada.',
        ], 404);
    }
}
