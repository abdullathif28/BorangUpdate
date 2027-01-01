<?php

namespace App\Traits;

use App\Models\Pelatihan;
use App\Models\Peserta;
use Illuminate\Support\Facades\Auth;

/**
 * Satu-satunya tempat aturan "data ini milik siapa".
 *
 * - Super Admin : semua data
 * - Admin       : hanya pelatihan yang ia buat
 * - Admin Wilayah : juga MELIHAT dan MENGUNDUH pelatihan daerah di provinsinya,
 *                   lewat bolehLihatPelatihan(). Untuk mengubah data tetap
 *                   memakai bolehAksesPelatihan(), jadi pasti ditolak
 * - IOT/MOG/Observer : hanya pelatihan tempat ia ditugaskan
 *
 * Data milik orang lain dijawab 404, bukan 403, supaya tidak ketahuan
 * nomor mana yang ada datanya.
 */
trait AksesPelatihan
{
    protected function bolehAksesPelatihan(?Pelatihan $pelatihan): bool
    {
        $user = Auth::user();

        if (!$user) {
            return false;
        }
        if ($user->isSuperadmin()) {
            return true;
        }
        if (!$pelatihan) {
            return false; // data tanpa pelatihan hanya untuk Super Admin
        }
        if ($user->isAdmin()) {
            return (int) $pelatihan->admin_id === (int) $user->id;
        }
        if ($user->isSubRole()) {
            return (int) $pelatihan->id === (int) $user->pelatihan_id;
        }

        return false;
    }

    /** Pelatihan ini dibuat oleh daerah yang dibina admin wilayah yang sedang masuk. */
    protected function wilayahMembina(?Pelatihan $pelatihan): bool
    {
        $user = Auth::user();

        return $pelatihan && $pelatihan->admin_id && $user?->isWilayah()
            && $user->daerahBinaan()->whereKey($pelatihan->admin_id)->exists();
    }

    /** Hanya untuk melihat dan mengunduh. Jangan dipakai sebelum mengubah data. */
    protected function bolehLihatPelatihan(?Pelatihan $pelatihan): bool
    {
        return $this->bolehAksesPelatihan($pelatihan) || $this->wilayahMembina($pelatihan);
    }

    protected function pastikanBolehLihat(?Pelatihan $pelatihan): void
    {
        abort_unless($this->bolehLihatPelatihan($pelatihan), 404);
    }

    protected function pastikanAksesPelatihan(?Pelatihan $pelatihan): void
    {
        abort_unless($this->bolehAksesPelatihan($pelatihan), 404);
    }

    protected function pastikanAksesPeserta(?Peserta $peserta): void
    {
        abort_unless($peserta && $this->bolehAksesPelatihan($peserta->pelatihan), 404);
    }

    /**
     * Daftar peserta sah dalam satu pelatihan: [id => nama].
     */
    protected function pesertaSah(int $pelatihanId): array
    {
        return Peserta::where('pelatihan_id', $pelatihanId)->pluck('nama', 'id')->all();
    }

    /**
     * Ambil isian absensi borang, buang item dan peserta di luar pelatihan ini.
     * Hasil: daftar [item_id, peserta_id, nama_peserta, hadir].
     *
     * @param string $modelItem Model materi/imamah/games yang dinilai
     */
    protected function isianBorangSah(string $modelItem, int $pelatihanId, $absensi): array
    {
        $item    = array_flip($modelItem::where('pelatihan_id', $pelatihanId)->pluck('id')->all());
        $peserta = $this->pesertaSah($pelatihanId);
        $hasil   = [];

        foreach ((array) $absensi as $itemId => $perPeserta) {
            if (!isset($item[$itemId]) || !is_array($perPeserta)) {
                continue;
            }
            foreach ($perPeserta as $pesertaId => $hadir) {
                if (array_key_exists($pesertaId, $peserta)) {
                    $hasil[] = [$itemId, $pesertaId, $peserta[$pesertaId], $hadir];
                }
            }
        }

        return $hasil;
    }
}
