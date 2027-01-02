<?php

namespace App\Http\Controllers;

use App\Models\CatatanKeuangan;
use App\Models\Pelatihan;
use App\Models\Pengaturan;
use App\Models\Tagihan;
use App\Support\JenisPelatihan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Menu Bendahara. Super Admin bisa melihat semuanya, tetapi hanya Bendahara
 * yang bisa bertindak (dijaga di routes/web.php). Nilai peserta tidak pernah
 * ditampilkan di sini.
 */
class BendaharaController extends Controller
{
    public function beranda()
    {
        $periksa = Tagihan::where('status', 'diperiksa')->orderBy('bukti_at')->get();
        $kembar  = Tagihan::whereNotNull('bukti_hash')->where('status', '<>', 'batal')->get(['id', 'bukti_hash'])->groupBy('bukti_hash')->filter(fn ($g) => $g->count() > 1)->flatten()->pluck('id')->flip();
        $belum   = Tagihan::where('status', 'menunggu')->oldest()->get();
        $darurat = Pelatihan::with('admin')->where('bebas_biaya', false)->where('akses_sampai', '>', now())->orderBy('akses_sampai')->get();
        $lunas   = ['bulan' => Tagihan::where('status', 'lunas')->where('lunas_at', '>=', now('Asia/Jakarta')->startOfMonth()->utc())->sum('total'), 'semua' => Tagihan::where('status', 'lunas')->sum('total')];

        return view('bendahara.beranda', compact('periksa', 'kembar', 'belum', 'darurat', 'lunas') + ['aktif' => Pengaturan::pembayaranAktif(), 'kekurangan' => Pengaturan::kekurangan()]);
    }

    public function tagihan(Request $request)
    {
        $status  = in_array($request->query('status'), ['menunggu', 'diperiksa', 'lunas', 'batal'], true) ? $request->query('status') : null;
        $tagihan = Tagihan::when($status, fn ($q) => $q->where('status', $status))->latest('id')->paginate(20)->withQueryString();

        return view('bendahara.tagihan', compact('tagihan', 'status'));
    }

    public function unduh()
    {
        CatatanKeuangan::tulis('Laporan diunduh');

        return response()->streamDownload(function () {
            $f = fopen('php://output', 'w');
            fwrite($f, "\xEF\xBB\xBF");
            $aman = fn ($v) => is_string($v) && preg_match('/^[=+\-@\t\r]/', $v) ? "'$v" : $v;
            $wib  = fn ($w) => $w?->timezone('Asia/Jakarta')->format('Y-m-d H:i');
            fputcsv($f, ['Nomor', 'Dibuat', 'Admin', 'Pelatihan', 'Penyelenggara', 'Jenis', 'Peserta', 'Tarif', 'Total', 'Status', 'Lunas', 'Dikonfirmasi oleh', 'Catatan'], ';', '"', '');
            foreach (Tagihan::orderBy('id')->lazy() as $t) {
                fputcsv($f, array_map($aman, [$t->nomor(), $wib($t->created_at), $t->nama_admin, $t->nama_pelatihan, $t->penyelenggara, JenisPelatihan::singkat($t->jenis), $t->jumlah, $t->tarif, $t->total, $t->statusTeks(), $wib($t->lunas_at), $t->dikonfirmasi_oleh, $t->catatan]), ';', '"', '');
            }
            fclose($f);
        }, 'laporan-pembayaran-' . now('Asia/Jakarta')->format('Y-m-d') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function konfirmasi(Request $request, int $id)
    {
        $request->validate(['catatan' => 'nullable|string|max:500']);

        return $this->ubah($id, function (Tagihan $t) use ($request) {
            // Tanpa bukti di web (misalnya dibayar tunai) wajib ada keterangan
            if (!in_array($t->status, ['menunggu', 'diperiksa'], true)) {
                return 'Tagihan ini sudah selesai.';
            }
            if ($t->status === 'menunggu' && !trim((string) $request->catatan)) {
                return 'Tagihan ini belum ada buktinya. Isi keterangan, misalnya "dibayar tunai".';
            }
            $t->update(['status' => 'lunas', 'lunas_at' => now(), 'catatan' => $request->catatan, 'dikonfirmasi_oleh' => Auth::user()->name]);
            $t->isiTempat();
            CatatanKeuangan::tulis('Dikonfirmasi lunas', $t->tentang(), trim(Tagihan::rupiah($t->total) . '. ' . $request->catatan));

            return true;
        }, 'Pembayaran dikonfirmasi. Penilaian pelatihan ini sudah terbuka.');
    }

    public function tolak(Request $request, int $id)
    {
        $request->validate(['catatan' => 'required|string|max:500'], ['catatan.required' => 'Isi alasannya, supaya admin tahu apa yang harus diperbaiki.']);

        return $this->ubah($id, function (Tagihan $t) use ($request) {
            if (!in_array($t->status, ['diperiksa', 'lunas'], true)) {
                return 'Tagihan ini tidak bisa dikembalikan.';
            }
            $aksi = $t->status === 'lunas' ? 'Pelunasan dibatalkan' : 'Bukti ditolak';
            $t->update(['status' => 'menunggu', 'catatan' => $request->catatan, 'lunas_at' => null, 'dikonfirmasi_oleh' => null]);
            CatatanKeuangan::tulis($aksi, $t->tentang(), $request->catatan);

            return true;
        }, 'Tagihan dikembalikan ke admin dengan alasan Anda.');
    }

    public function pelatihan()
    {
        $pelatihan = Pelatihan::with('admin')->withCount(['pesertas', 'pesertas as belum_ditagih' => fn ($q) => $q->whereNull('tagihan_id')])
            ->where(fn ($q) => $q->where('bebas_biaya', false)->orWhereNotNull('bebas_alasan'))->where('status', '<>', 'ditolak')->latest('id')->paginate(20);
        $tagihan = Tagihan::whereIn('pelatihan_id', $pelatihan->pluck('id'))->where('status', '<>', 'batal')->get()->groupBy('pelatihan_id');

        return view('bendahara.pelatihan', compact('pelatihan', 'tagihan'));
    }

    public function akses(Request $request, int $id)
    {
        $data = $request->validate([
            'hari'   => 'required|integer|min:1|max:30',
            'alasan' => 'required|string|max:500',
            'cetak'  => 'nullable|boolean',
        ], ['alasan.required' => 'Isi alasan membuka akses sementara.']);
        $pl = Pelatihan::where('bebas_biaya', false)->findOrFail($id);
        $sampai = now('Asia/Jakarta')->addDays((int) $data['hari'])->endOfDay();
        $pl->forceFill(['akses_sampai' => $sampai->copy()->utc(), 'akses_cetak' => $request->boolean('cetak'), 'akses_alasan' => $data['alasan']])->save();
        CatatanKeuangan::tulis('Akses sementara dibuka', $pl->nama_pelatihan . ', ' . $pl->penyelenggara, 'Sampai ' . $sampai->format('d/m/Y') . ($request->boolean('cetak') ? ', termasuk syahadah dan raport. ' : '. ') . $data['alasan']);

        return back()->with('success', 'Akses dibuka sampai ' . $sampai->format('d/m/Y') . '. Tagihannya tetap berjalan.');
    }

    public function tutupAkses(int $id)
    {
        $pl = Pelatihan::whereNotNull('akses_sampai')->findOrFail($id);
        $pl->forceFill(['akses_sampai' => null, 'akses_cetak' => false, 'akses_alasan' => null])->save();
        CatatanKeuangan::tulis('Akses sementara ditutup', $pl->nama_pelatihan . ', ' . $pl->penyelenggara);

        return back()->with('success', 'Akses sementara ditutup.');
    }

    public function bebaskan(Request $request, int $id)
    {
        $pl = Pelatihan::findOrFail($id);
        if ($pl->bebas_biaya) {
            abort_if($pl->bebas_alasan === null, 404); // pelatihan lama, tidak pernah ditagih
            $pl->forceFill(['bebas_biaya' => false, 'bebas_alasan' => null])->save();
            CatatanKeuangan::tulis('Pembebasan biaya dicabut', $pl->nama_pelatihan . ', ' . $pl->penyelenggara);

            return back()->with('success', 'Pelatihan ini harus membayar lagi.');
        }
        $request->validate(['catatan' => 'required|string|max:500'], ['catatan.required' => 'Isi alasan pembebasan biaya.']);
        $pl->forceFill(['bebas_biaya' => true, 'bebas_alasan' => $request->catatan])->save();
        CatatanKeuangan::tulis('Dibebaskan dari biaya', $pl->nama_pelatihan . ', ' . $pl->penyelenggara, $request->catatan);

        return back()->with('success', 'Pelatihan ini dibebaskan dari biaya.');
    }

    public function pengaturan()
    {
        $tarif = [];
        foreach (array_keys(JenisPelatihan::DAFTAR) as $j) {
            $tarif[$j] = Pengaturan::tarif($j);
        }

        return view('bendahara.pengaturan', compact('tarif') + ['aktif' => Pengaturan::pembayaranAktif(), 'kekurangan' => Pengaturan::kekurangan(), 'qris' => Pengaturan::ambil('qris_berkas'), 'nama' => Pengaturan::ambil('qris_nama')]);
    }

    public function simpanPengaturan(Request $request)
    {
        $aturan = ['tarif' => 'required|array', 'qris_nama' => 'nullable|string|max:120', 'qris' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:4096'];
        foreach (array_keys(JenisPelatihan::DAFTAR) as $j) {
            $aturan["tarif.$j"] = 'nullable|integer|min:0|max:10000000';
        }
        $request->validate($aturan, ['tarif.*.integer' => 'Tarif ditulis angka saja, tanpa titik atau Rp.', 'tarif.*.max' => 'Tarif paling besar Rp10.000.000 per peserta.', 'qris.mimes' => 'Gambar QRIS harus JPG atau PNG.', 'qris.max' => 'Gambar QRIS paling besar 4 MB.', 'qris.uploaded' => 'Gambar QRIS gagal diunggah, kemungkinan terlalu besar.']);

        foreach (array_keys(JenisPelatihan::DAFTAR) as $j) {
            $baru = $request->input("tarif.$j");
            $lama = Pengaturan::tarif($j);
            if (($baru === null ? null : (int) $baru) !== $lama) {
                Pengaturan::simpan("tarif_$j", $baru === null ? null : (string) (int) $baru);
                CatatanKeuangan::tulis('Tarif diubah', JenisPelatihan::singkat($j), ($lama === null ? 'belum diisi' : Tagihan::rupiah($lama)) . ' menjadi ' . ($baru === null ? 'kosong' : Tagihan::rupiah((int) $baru)));
            }
        }
        if ((string) $request->qris_nama !== (string) Pengaturan::ambil('qris_nama')) {
            Pengaturan::simpan('qris_nama', $request->qris_nama);
            CatatanKeuangan::tulis('Nama penerima diubah', null, $request->qris_nama);
        }
        if ($request->hasFile('qris')) {
            $lama  = Pengaturan::ambil('qris_berkas');
            $jalur = $request->file('qris')->store('qris', 'local');
            abort_unless($jalur, 500, 'Gambar QRIS gagal disimpan.');
            Pengaturan::simpan('qris_berkas', $jalur);
            Storage::disk('local')->delete(array_filter([$lama]));
            CatatanKeuangan::tulis('Gambar QRIS diganti');
        }
        if (Pengaturan::pembayaranAktif() && Pengaturan::kekurangan()) {
            Pengaturan::simpan('pembayaran_aktif', '0');
            CatatanKeuangan::tulis('Pembayaran dimatikan otomatis', null, 'Belum lengkap: ' . implode(', ', Pengaturan::kekurangan()));

            return back()->with('warning', 'Tersimpan, tetapi pembayaran dimatikan karena belum lengkap: ' . implode(', ', Pengaturan::kekurangan()) . '.');
        }

        return back()->with('success', 'Pengaturan pembayaran tersimpan.');
    }

    public function saklar()
    {
        $nyala = !Pengaturan::pembayaranAktif();
        if ($nyala && $kurang = Pengaturan::kekurangan()) {
            return back()->with('error', 'Lengkapi dulu: ' . implode(', ', $kurang) . '.');
        }
        Pengaturan::simpan('pembayaran_aktif', $nyala ? '1' : '0');
        CatatanKeuangan::tulis($nyala ? 'Pembayaran dinyalakan' : 'Pembayaran dimatikan');

        return back()->with('success', $nyala ? 'Pembayaran menyala. Berlaku untuk pelatihan yang didaftarkan mulai sekarang.' : 'Pembayaran dimatikan. Pelatihan baru tidak ditagih.');
    }

    public function riwayat()
    {
        return view('bendahara.riwayat', ['riwayat' => CatatanKeuangan::latest('id')->paginate(40)]);
    }

    /** Mengubah satu tagihan dengan aman walaupun tombolnya ditekan bersamaan. */
    private function ubah(int $id, callable $aksi, string $pesan)
    {
        $hasil = DB::transaction(fn () => $aksi(Tagihan::whereKey($id)->lockForUpdate()->firstOrFail()));

        return back()->with(...($hasil === true ? ['success', $pesan] : ['error', $hasil]));
    }
}
