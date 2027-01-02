<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\MateriPelatihan;
use App\Models\ObservasiPendalaman;
use App\Models\Peserta;
use App\Traits\AksesPelatihan;
use App\Traits\PelatihanContext;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ObservasiPendalamanController extends Controller
{
    use PelatihanContext, AksesPelatihan;

    public function index()
    {
        $pelatihan    = $this->getActivePelatihan();
        $allPelatihan = $this->getAccessiblePelatihan();

        if (!$pelatihan) {
            return view('observasi-Pendalaman', [
                'materi'       => collect(),
                'peserta'      => collect(),
                'observasi'    => [],
                'absensi'      => [],
                'pelatihan'    => null,
                'allPelatihan' => $allPelatihan,
            ]);
        }

        $materi  = MateriPelatihan::where('pelatihan_id', $pelatihan->id)->get();
        $peserta = Peserta::where('pelatihan_id', $pelatihan->id)->orderBy('nama')->get();

        $pesertaIds = $peserta->pluck('id');
        $materiIds  = $materi->pluck('id');

        $observasi = ObservasiPendalaman::whereIn('peserta_id', $pesertaIds)
            ->whereIn('materi_id', $materiIds)
            ->get()
            ->keyBy(fn($item) => $item->materi_id . '_' . $item->peserta_id);

        $absensiRaw = Absensi::whereIn('peserta_id', $pesertaIds)
            ->whereIn('materi_id', $materiIds)
            ->where('kategori', 'pendalaman') // terpisah dari Observasi Materi
            ->get();
        $absensi = [];
        foreach ($absensiRaw as $a) {
            $absensi[$a->materi_id . '_' . $a->peserta_id] = $a;
        }

        return view('observasi-Pendalaman', compact('materi', 'peserta', 'observasi', 'absensi', 'pelatihan', 'allPelatihan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'materi_id' => 'required|exists:materi_pelatihan,id',
            'nilai'     => 'nullable|array',
        ]);

        // Keamanan: yang dinilai harus dari pelatihan milik pengguna ini
        $item = \App\Models\MateriPelatihan::findOrFail($request->materi_id);
        if (!$this->bolehAksesPelatihan(\App\Models\Pelatihan::find($item->pelatihan_id))) {
            return back()->with('error', 'Data tidak valid untuk pelatihan ini.');
        }

        \App\Models\Pelatihan::find($item->pelatihan_id)?->tolakJikaNilaiTerkunci();

        if ($request->has('absensi')) {
            // Peserta atau item di luar pelatihan ini diabaikan
            foreach ($this->isianBorangSah(\App\Models\MateriPelatihan::class, (int) $item->pelatihan_id, $request->input('absensi')) as [$materiId, $pesertaId, $namaPeserta, $isHadir]) {
                Absensi::updateOrCreate(
                    ['materi_id' => $materiId, 'peserta_id' => $pesertaId, 'kategori' => 'pendalaman'],
                    ['hadir' => $isHadir, 'peserta_nama' => $namaPeserta]
                );

                $aspek_nilai = $request->input("nilai.{$materiId}.{$pesertaId}", []);
                
                $afektif      = isset($aspek_nilai['afektif']) ? count($aspek_nilai['afektif']) * 10 : 0;
                $kognitif     = isset($aspek_nilai['kognitif']) ? count($aspek_nilai['kognitif']) * 10 : 0;
                $psikomotorik = isset($aspek_nilai['psikomotorik']) ? count($aspek_nilai['psikomotorik']) * 10 : 0;

                ObservasiPendalaman::updateOrCreate(
                    ['materi_id' => $materiId, 'peserta_id' => $pesertaId],
                    ['afektif' => $afektif, 'kognitif' => $kognitif, 'psikomotorik' => $psikomotorik, 'jumlah' => $afektif + $kognitif + $psikomotorik]
                );
            }
        }

        return redirect()->back()->with('success', 'Observasi berhasil disimpan.');
    }
}
