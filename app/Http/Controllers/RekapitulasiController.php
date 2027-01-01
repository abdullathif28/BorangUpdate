<?php

namespace App\Http\Controllers;

use App\Models\games;
use App\Models\Imamah_kajian;
use App\Models\MateriPelatihan;
use App\Models\Pelatihan;
use App\Models\Peserta;
use App\Models\AyatPelatihan;
use App\Models\ObservasiPendalaman;
use App\Traits\AksesPelatihan;
use App\Traits\PelatihanContext;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class RekapitulasiController extends Controller
{
    use PelatihanContext, AksesPelatihan;

    public function index()
    {
        $pelatihan    = $this->getActivePelatihan();
        $allPelatihan = $this->getAccessiblePelatihan();

        if (!$pelatihan) {
            return view('rekapitulasi.rekapitulasi', [
                'peserta'        => collect(),
                'materiList'     => collect(),
                'pendalamanList' => collect(),
                'imamahList'     => collect(),
                'gamesList'      => collect(),
                'pelatihan'      => null,
                'allPelatihan'   => $allPelatihan,
            ]);
        }

        $peserta = Peserta::with([
            'observasiProses',
            'observasiPendalaman',
            'observasiImamah',
            'observasiGames',
            'hafalanNilai',
        ])->where('pelatihan_id', $pelatihan->id)->get();

        $materiList     = MateriPelatihan::where('pelatihan_id', $pelatihan->id)->get()->keyBy('id');
        $imamahList     = Imamah_kajian::where('pelatihan_id', $pelatihan->id)->get();
        $gamesList      = games::where('pelatihan_id', $pelatihan->id)->get();
        $pendalamanList = ObservasiPendalaman::whereIn('peserta_id', $peserta->pluck('id'))->get()
            ->keyBy(fn($item) => $item->materi_id . '_' . $item->peserta_id);

        $peserta->each(fn($p) => $this->isiNilaiAkhir($p));

        $peserta = $peserta->sortByDesc(fn($p) => $p->rata_akhir)->values();

        return view('rekapitulasi.rekapitulasi', compact(
            'peserta', 'materiList', 'pendalamanList', 'imamahList', 'gamesList', 'pelatihan', 'allPelatihan'
        ));
    }

    /**
     * Nilai akhir di rekapitulasi dan peringkat memakai hitungan yang sama
     * dengan raport dan syahadah, jadi angkanya selalu cocok.
     */
    private function isiNilaiAkhir(Peserta $p): void
    {
        $p->hafalan_score  = $p->hafalanScore();
        $p->nilai_akhir    = $p->totalRaportScore();
        $p->rata_akhir     = $p->averageRaportScore();
        $p->predikat_akhir = $p->predikatRaport();
    }

    public function store(Request $request)
    {
        if (!$request->has('pretest') || !is_array($request->pretest)) {
            return redirect()->back()->with('error', 'Tidak ada data yang disimpan.');
        }

        $salah = [];
        foreach ($request->pretest as $id => $nilaiPre) {
            $peserta = Peserta::with('pelatihan')->find($id);
            // Hanya peserta dari pelatihan milik sendiri yang boleh diubah
            if (!$peserta || !$this->bolehAksesPelatihan($peserta->pelatihan)) {
                continue;
            }
            $peserta->pelatihan?->tolakJikaTerkunci();

            $baru = [
                'pretest'  => is_numeric($nilaiPre) ? (float) $nilaiPre : 0,
                'posttest' => is_numeric($request->posttest[$id] ?? null) ? (float) $request->posttest[$id] : 0,
            ];
            // Nilai di luar 0-100 hampir pasti salah ketik, dan akan merusak rata-rata raport
            if (min($baru) < 0 || max($baru) > 100) {
                $salah[] = $peserta->nama;
                continue;
            }
            $peserta->forceFill($baru)->save();
        }

        if ($salah) {
            return redirect()->back()->with('error', 'Nilai harus antara 0 dan 100. Belum tersimpan untuk: ' . implode(', ', $salah) . '.');
        }

        return redirect()->back()->with('success', 'Nilai pretest dan posttest tersimpan.');
    }

    public function exportRanking()
    {
        $pelatihan = $this->getActivePelatihan();

        if (!$pelatihan) {
            return redirect()->back()->with('error', 'Tidak ada pelatihan aktif.');
        }

        $peserta = Peserta::with([
            'observasiProses',
            'observasiPendalaman',
            'observasiImamah',
            'observasiGames',
            'hafalanNilai',
        ])->where('pelatihan_id', $pelatihan->id)->get();

        $peserta->each(fn($p) => $this->isiNilaiAkhir($p));

        $peserta = $peserta->sortByDesc(fn($p) => $p->rata_akhir)->values();

        $pdf = Pdf::loadView('rekapitulasi.rangking_pdf', compact('peserta', 'pelatihan'));
        return $pdf->download('ranking_peserta_' . time() . '.pdf');
    }

    public function exportRaport($id)
    {
        $peserta   = Peserta::with([
            'pelatihan',
            'observasiProses',
            'observasiPendalaman',
            'observasiImamah',
            'observasiGames',
            'hafalanNilai.ayatPelatihan',
        ])->findOrFail($id);

        $this->pastikanAksesPeserta($peserta);

        // Selalu pakai pelatihan milik peserta itu sendiri, bukan pelatihan yang sedang dipilih
        $pelatihan = $peserta->pelatihan;
        if (!$pelatihan) {
            return response()->view('pesan', [
                'judul' => 'Raport belum bisa dibuat',
                'isi'   => 'Peserta ini belum terhubung ke pelatihan mana pun, jadi nama, tanggal, dan tempat pelatihannya belum ada.',
            ], 404);
        }

        $materiList   = $pelatihan ? MateriPelatihan::where('pelatihan_id', $pelatihan->id)->get() : collect();
        // Poin 5: nilaiHafalan diteruskan ke view raport
        $nilaiHafalan = $peserta->hafalanScore();

        // Tempat DomPDF menyimpan huruf yang sudah diproses
        \Illuminate\Support\Facades\File::ensureDirectoryExists(storage_path('fonts'));

        $pdf = Pdf::loadView('rekapitulasi.raport', compact(
            'peserta', 'materiList', 'pelatihan', 'nilaiHafalan'
        ));
        return $pdf->download("raport_{$peserta->nama}.pdf");
    }
}
