<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Pelatihan;
use App\Support\IndikatorPenilaian;
use App\Traits\AksesPelatihan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Menyimpan nilai dari halaman penilaian, langsung setiap kali dicentang.
 * Hanya peserta yang dikirim yang berubah, jadi dua penilai yang bekerja
 * bersamaan tidak saling menimpa selama pesertanya berbeda.
 */
class PenilaianController extends Controller
{
    use AksesPelatihan;

    public function simpan(Request $request, string $jenis)
    {
        $j    = IndikatorPenilaian::jenis($jenis);
        $data = $request->validate([
            'item_id'      => 'required|integer',
            'isi'          => 'required|array|min:1|max:1000',
            'isi.*.p'      => 'required|integer|distinct',
            'isi.*.status' => 'required|in:hadir,tidak,belum',
            'isi.*.c'      => ['required', 'string', 'regex:/^[01]{10}$/'],
        ]);

        $item = $j['item']::findOrFail($data['item_id']);
        $pelatihan = Pelatihan::find($item->pelatihan_id);
        $this->pastikanAksesPelatihan($pelatihan);
        $pelatihan?->tolakJikaNilaiTerkunci();
        $peserta = $this->pesertaSah((int) $item->pelatihan_id);

        DB::transaction(function () use ($data, $j, $jenis, $item, $peserta) {
            foreach ($data['isi'] as $x) {
                if (!array_key_exists($x['p'], $peserta)) {
                    continue; // bukan peserta pelatihan ini, atau sudah dihapus
                }

                $nilai   = [$j['kunci'] => $item->id, 'peserta_id' => $x['p']];
                $absensi = ['materi_id' => $item->id, 'peserta_id' => $x['p'], 'kategori' => $j['absensi']];

                if ($x['status'] === 'belum') {
                    $j['nilai']::where($nilai)->delete();
                    Absensi::where($absensi)->delete();
                    continue;
                }

                // Tidak hadir dihitung 0
                $centang = $x['status'] === 'tidak' ? str_repeat('0', 10) : $x['c'];
                $aspek   = IndikatorPenilaian::hitung($jenis, $centang);

                $j['nilai']::firstOrNew($nilai)
                    ->forceFill($aspek + [$j['total'] => array_sum($aspek), 'indikator' => $centang])
                    ->save();
                Absensi::updateOrCreate($absensi, ['hadir' => $x['status'] === 'hadir', 'peserta_nama' => $peserta[$x['p']]]);
            }
        });

        return response()->json(['ok' => true]);
    }
}
