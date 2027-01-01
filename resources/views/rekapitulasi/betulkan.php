<?php
/**
 * Pretest/posttest yang tidak pernah diisi di pelatihan yang sudah selesai.
 * Cara pakai: php betulkan.php <proyek> lihat|terapkan|kembalikan <folder rumah>
 *
 * Dianggap tidak pernah diisi kalau SEMUA peserta di pelatihan itu bernilai 0.
 * Pelatihan yang punya nilai di atas 100 dilewati, karena angkanya harus dibetulkan dulu.
 */
[$_, $proyek, $mode, $rumah] = $argv + [3 => ''];
chdir($proyek); require 'vendor/autoload.php'; $app = require 'bootstrap/app.php'; $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Pelatihan;
use Illuminate\Support\Facades\DB;

const TES = ['pretest', 'posttest'];

function gagal(string $pesan): never { echo "BERHENTI: $pesan\n"; exit(1); }

/** [id pelatihan => kolom yang tidak pernah diisi], dan yang dilewati. */
function rencana(): array
{
    $ubah = $lewat = [];
    foreach (Pelatihan::where('status', 'selesai')->orderBy('tanggal_selesai')->get() as $pl) {
        $semua = DB::table('peserta')->where('pelatihan_id', $pl->id);
        if ((clone $semua)->doesntExist()) continue;
        $kosong = array_values(array_filter(TES, fn ($k) => (clone $semua)->where($k, '<>', 0)->doesntExist() && (clone $semua)->where($k, 0)->exists()));
        if (!$kosong) continue;
        if ((clone $semua)->where(fn ($q) => $q->where('pretest', '>', 100)->orWhere('posttest', '>', 100))->exists()) $lewat[] = $pl;
        else $ubah[] = [$pl, $kosong];
    }
    return [$ubah, $lewat];
}

try {
    if (!class_exists(App\Support\KelengkapanNilai::class) || !Illuminate\Support\Facades\Schema::hasColumn('peserta', 'deleted_at')) {
        gagal('pasang-fitur belum terpasang. Pasang itu dulu, lalu jalankan ini lagi.');
    }

    if ($mode === 'kembalikan') {
        $berkas = glob("$rumah/cadangan-betulkan-*/nilai-lama.json") ?: [];
        if (!$berkas) gagal('tidak ada cadangan.');
        $data = json_decode(file_get_contents(end($berkas)), true);
        if (!is_array($data) || !$data) gagal('cadangan tidak bisa dibaca.');
        $n = DB::transaction(function () use ($data) {
            $n = 0;
            foreach ($data as $d) foreach (TES as $k) {
                // Hanya yang masih kosong, supaya nilai yang diisi sesudahnya tidak tertimpa
                if ($d[$k] !== null) $n += DB::table('peserta')->where('id', $d['id'])->whereNull($k)->update([$k => $d[$k]]);
            }
            return $n;
        });
        echo "SELESAI. $n nilai dikembalikan seperti sebelum dibetulkan.\n"; exit;
    }

    [$ubah, $lewat] = rencana();
    if ($mode === 'lihat') {
        $baris = []; $jml = ['peserta' => 0, 'predikat' => 0, 'lulus' => 0];
        foreach ($ubah as [$pl, $kosong]) {
            $n = $pr = $lu = 0;
            foreach ($pl->pesertas()->orderBy('nama')->get() as $p) {
                $lama = [$p->averageRaportScore(), $p->predikatRaport()];
                foreach ($kosong as $k) $p->$k = null;
                $baru = [$p->averageRaportScore(), $p->predikatRaport()];
                $dulu = in_array($lama[1], ['A', 'B', 'C']); $kini = in_array($baru[1], ['A', 'B', 'C']);
                $n++; $pr += $lama[1] !== $baru[1]; $lu += !$dulu && $kini;
                $ket = fn ($l) => $l ? 'Lulus' : 'Telah mengikuti';
                $baris[] = [$pl->nama_pelatihan, $pl->penyelenggara, $p->nama, $p->asal_pimpinan, $lama[0], $lama[1], $ket($dulu), $baru[0], $baru[1], $ket($kini),
                    $lama[1] !== $baru[1] ? 'Ya, predikat berubah' : ($lama[0] != $baru[0] ? 'Hanya angka rata-rata berubah' : 'Tidak')];
            }
            echo "\n- {$pl->nama_pelatihan}, {$pl->penyelenggara}\n  Tidak pernah diisi: ".implode(' dan ', $kosong)."\n  $n peserta, $pr predikat naik, $lu di antaranya menjadi Lulus\n";
            $jml['peserta'] += $n; $jml['predikat'] += $pr; $jml['lulus'] += $lu;
        }
        foreach ($lewat as $pl) echo "\n- DILEWATI: {$pl->nama_pelatihan}, {$pl->penyelenggara}\n  Ada nilai tes di atas 100. Betulkan dulu angkanya.\n";
        if (!$ubah) { echo "\nTidak ada yang perlu dibetulkan.\n"; exit(3); }

        $nama = "$rumah/daftar-perubahan-predikat.csv"; $f = fopen($nama, 'w'); if (!$f) gagal('daftar tidak bisa ditulis.'); chmod($nama, 0600);
        fwrite($f, "sep=;\r\n");
        foreach (array_merge([['Pelatihan', 'Penyelenggara', 'Nama', 'Asal pimpinan', 'Rata-rata lama', 'Predikat lama', 'Hasil lama', 'Rata-rata baru', 'Predikat baru', 'Hasil baru', 'Perlu cetak ulang']], $baris) as $b) {
            fputcsv($f, array_map(fn ($v) => is_string($v) && preg_match('/^[=+\-@\t\r]/', $v) ? "'$v" : $v, $b), ';', '"', '');
        }
        fclose($f);
        echo "\nJumlah: {$jml['peserta']} peserta, {$jml['predikat']} predikat naik, {$jml['lulus']} menjadi Lulus.\nDaftar namanya: $nama\n"; exit;
    }

    if ($mode === 'terapkan') {
        if (!$ubah) gagal('tidak ada yang perlu dibetulkan.');
        $ids = array_map(fn ($x) => $x[0]->id, $ubah);
        $lama = DB::table('peserta')->whereIn('pelatihan_id', $ids)->orderBy('id')->get(['id', 'pretest', 'posttest']);
        $cad = "$rumah/cadangan-betulkan-".date('Ymd-His');
        if (!mkdir($cad, 0700) || file_put_contents("$cad/nilai-lama.json", $lama->toJson()) === false) gagal('cadangan tidak bisa dibuat. Belum ada yang diubah.');
        $n = DB::transaction(function () use ($ubah) {
            $n = [];
            foreach ($ubah as [$pl, $kosong]) foreach ($kosong as $k) {
                foreach (DB::table('peserta')->where('pelatihan_id', $pl->id)->where($k, 0)->pluck('id') as $i) $n[$i] = 1;
                DB::table('peserta')->where('pelatihan_id', $pl->id)->where($k, 0)->update([$k => null]);
            }
            return count($n);
        });
        echo "Cadangan: $cad\nSELESAI. Nilai $n peserta sudah dibetulkan.\n"; exit;
    }
    gagal('pilihan tidak dikenal.');
} catch (Throwable $e) { gagal($e->getMessage()); }
