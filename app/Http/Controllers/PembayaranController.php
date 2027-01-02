<?php

namespace App\Http\Controllers;

use App\Models\CatatanKeuangan;
use App\Models\Pelatihan;
use App\Models\Pengaturan;
use App\Models\Peserta;
use App\Models\Tagihan;
use App\Traits\AksesPelatihan;
use App\Traits\PelatihanContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/** Sisi admin: membuat tagihan, melihat QRIS, dan mengunggah bukti bayar. */
class PembayaranController extends Controller
{
    use AksesPelatihan, PelatihanContext;

    public function index()
    {
        $pelatihan    = $this->getActivePelatihan();
        $allPelatihan = $this->getAccessiblePelatihan();
        $tagihan      = $pelatihan ? Tagihan::where('pelatihan_id', $pelatihan->id)->latest('id')->get() : collect();
        $belum        = $pelatihan ? Peserta::where('pelatihan_id', $pelatihan->id)->whereNull('tagihan_id')->count() : 0;
        $tarif        = $pelatihan ? Pengaturan::tarif($pelatihan->jenis ?? 'lainnya') : null;
        $qris         = ['ada' => (bool) Pengaturan::ambil('qris_berkas'), 'nama' => Pengaturan::ambil('qris_nama')];

        return view('pembayaran.index', compact('pelatihan', 'allPelatihan', 'tagihan', 'belum', 'tarif', 'qris'));
    }

    public function buat(int $pelatihanId)
    {
        $this->pastikanAksesPelatihan(Pelatihan::findOrFail($pelatihanId));

        $hasil = DB::transaction(function () use ($pelatihanId) {
            $pl = Pelatihan::whereKey($pelatihanId)->lockForUpdate()->firstOrFail();
            if ($pl->bebas_biaya || !in_array($pl->status, ['aktif', 'selesai'], true)) {
                return 'Pelatihan ini tidak perlu dibayar, atau belum disetujui Super Admin.';
            }
            if (Tagihan::where('pelatihan_id', $pl->id)->whereIn('status', ['menunggu', 'diperiksa'])->exists()) {
                return 'Masih ada tagihan yang belum selesai. Selesaikan atau batalkan dulu.';
            }
            $tarif = Pengaturan::tarif($pl->jenis ?? 'lainnya');
            if ($tarif === null) {
                return 'Tarif jenis pelatihan ini belum diisi Bendahara.';
            }
            $jumlah = Peserta::where('pelatihan_id', $pl->id)->whereNull('tagihan_id')->count();
            if ($jumlah === 0) {
                return 'Tidak ada peserta yang perlu ditagih.';
            }

            $t = Tagihan::create([
                'pelatihan_id' => $pl->id, 'admin_id' => $pl->admin_id, 'nama_pelatihan' => $pl->nama_pelatihan,
                'penyelenggara' => $pl->penyelenggara, 'nama_admin' => $pl->admin?->nama_pimpinan, 'jenis' => $pl->jenis ?? 'lainnya',
                'jumlah' => $jumlah, 'tarif' => $tarif, 'total' => $jumlah * $tarif,
                'status' => $tarif === 0 ? 'lunas' : 'menunggu', 'lunas_at' => $tarif === 0 ? now() : null, 'dikonfirmasi_oleh' => $tarif === 0 ? 'Otomatis, tarif gratis' : null,
            ]);
            $t->isiTempat();
            CatatanKeuangan::tulis('Tagihan dibuat', $t->tentang(), "$jumlah peserta x " . Tagihan::rupiah($tarif) . ' = ' . Tagihan::rupiah($t->total));

            return $t;
        });

        return redirect()->route('pembayaran.index', ['pelatihan_id' => $pelatihanId])
            ->with(...($hasil instanceof Tagihan ? ['success', 'Tagihan ' . $hasil->nomor() . ' dibuat untuk ' . $hasil->jumlah . ' peserta.'] : ['error', $hasil]));
    }

    public function batal(int $id)
    {
        $t = $this->tagihanSaya($id);
        $ok = DB::transaction(function () use ($t) {
            $kini = Tagihan::whereKey($t->id)->lockForUpdate()->first();
            if ($kini->status !== 'menunggu') {
                return false;
            }
            $kini->update(['status' => 'batal']);
            DB::table('peserta')->where('tagihan_id', $kini->id)->update(['tagihan_id' => null]);
            CatatanKeuangan::tulis('Tagihan dibatalkan', $kini->tentang());

            return true;
        });

        return back()->with(...($ok ? ['success', 'Tagihan dibatalkan. Anda bisa membuat yang baru.'] : ['error', 'Tagihan ini tidak bisa dibatalkan lagi.']));
    }

    public function bukti(Request $request, int $id)
    {
        $t = $this->tagihanSaya($id);
        $request->validate(['bukti' => 'required|file|mimes:jpg,jpeg,png,webp,pdf|max:8192'], [
            'bukti.required' => 'Pilih foto atau tangkapan layar bukti bayar.',
            'bukti.uploaded' => 'Berkas gagal diunggah, kemungkinan terlalu besar. Coba tangkapan layar yang lebih kecil.',
            'bukti.mimes'    => 'Bukti harus berupa foto (JPG, PNG) atau PDF.',
            'bukti.max'      => 'Ukuran bukti paling besar 8 MB.',
        ]);
        $berkas = $request->file('bukti');
        $jalur  = $berkas->store('bukti-bayar', 'local');
        abort_unless($jalur, 500, 'Bukti gagal disimpan.');

        $lama = null;
        $ok = DB::transaction(function () use ($t, $berkas, $jalur, &$lama) {
            $kini = Tagihan::whereKey($t->id)->lockForUpdate()->first();
            if (!in_array($kini->status, ['menunggu', 'diperiksa'], true)) {
                return false;
            }
            $lama = $kini->bukti;
            $kini->update(['status' => 'diperiksa', 'bukti' => $jalur, 'bukti_hash' => hash_file('sha256', $berkas->getRealPath()), 'bukti_at' => now(), 'catatan' => null]);
            CatatanKeuangan::tulis('Bukti bayar diunggah', $kini->tentang(), Tagihan::rupiah($kini->total));

            return true;
        });
        Storage::disk('local')->delete(array_filter([$ok ? $lama : $jalur]));

        return back()->with(...($ok ? ['success', 'Bukti terkirim. Penilaian terbuka setelah Bendahara mengonfirmasi.'] : ['error', 'Tagihan ini sudah selesai, jadi buktinya tidak diganti.']));
    }

    /** Bukti bayar: hanya pemilik pelatihan, Bendahara, dan Super Admin. */
    public function lihatBukti(int $id)
    {
        $t = Tagihan::with('pelatihan')->findOrFail($id);
        abort_unless(Auth::user()->isBendahara() || $this->bolehAksesPelatihan($t->pelatihan), 404);

        return self::kirimBerkas($t->bukti);
    }

    public function gambarQris()
    {
        return self::kirimBerkas(Pengaturan::ambil('qris_berkas'));
    }

    private static function kirimBerkas(?string $jalur)
    {
        abort_unless($jalur && Storage::disk('local')->exists($jalur), 404);

        return response()->file(Storage::disk('local')->path($jalur), ['X-Content-Type-Options' => 'nosniff', 'Cache-Control' => 'private, no-cache', 'Content-Security-Policy' => "default-src 'none'; img-src 'self'; style-src 'unsafe-inline'"]);
    }

    private function tagihanSaya(int $id): Tagihan
    {
        $t = Tagihan::with('pelatihan')->findOrFail($id);
        $this->pastikanAksesPelatihan($t->pelatihan);

        return $t;
    }
}
