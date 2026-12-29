<?php

namespace App\Traits;

use App\Models\Pelatihan;
use App\Models\Peserta;
use App\Models\MateriPelatihan;
use App\Models\Imamah_kajian;
use App\Models\games;
use App\Models\AyatPelatihan;
use App\Models\Absensi;
use Illuminate\Support\Facades\Auth;

trait PelatihanContext
{
    /**
     * Mendapatkan pelatihan_id yang sedang "dipilih/aktif" untuk konteks halaman saat ini.
     *
     * Perubahan dari versi sebelumnya:
     * - Admin kini bisa punya LEBIH DARI 1 pelatihan aktif secara bersamaan.
     * - Konsep "satu pelatihan aktif di session" diganti dengan "pelatihan yang dipilih
     *   di halaman ini" (via query string ?pelatihan_id=X atau session per-halaman).
     * - Jika tidak ada pilihan eksplisit, fallback ke pelatihan aktif terbaru milik admin.
     *
     * Priority:
     * 1. Sub-role: pakai pelatihan_id yang ditetapkan di akun mereka (tidak berubah)
     * 2. Query string: ?pelatihan_id=X (prioritas tertinggi untuk admin/superadmin)
     * 3. Session 'pelatihan_konteks_id' (tersimpan dari pilihan terakhir)
     * 4. Fallback: pelatihan aktif terbaru milik admin
     */
    protected function getActivePelatihanId(): ?int
    {
        $user = Auth::user();

        // Sub-role: selalu pakai pelatihan yang ditetapkan
        if ($user->isSubRole()) {
            return $user->pelatihan_id;
        }

        // Cek query string terlebih dahulu
        $requestId = request()->query('pelatihan_id');
        if ($requestId) {
            $valid = $this->validatePelatihanAccess((int)$requestId, $user);
            if ($valid) {
                // Simpan ke session agar halaman berikutnya masih ingat
                session(['pelatihan_konteks_id' => (int)$requestId]);
                return (int)$requestId;
            }
        }

        // Cek session
        $sessionId = session('pelatihan_konteks_id');
        if ($sessionId) {
            $valid = $this->validatePelatihanAccess((int)$sessionId, $user);
            if ($valid) {
                return (int)$sessionId;
            }
            // Session tidak valid lagi (misalnya pelatihan dihapus), hapus session
            session()->forget('pelatihan_konteks_id');
        }

        // Fallback: pelatihan aktif terbaru milik admin
        if ($user->isAdmin()) {
            $pelatihan = Pelatihan::where('admin_id', $user->id)
                ->where('status', 'aktif')
                ->latest()
                ->first();
            if ($pelatihan) {
                session(['pelatihan_konteks_id' => $pelatihan->id]);
                return $pelatihan->id;
            }
        }

        // Superadmin fallback: pelatihan aktif terbaru secara global
        if ($user->isSuperadmin()) {
            $pelatihan = Pelatihan::where('status', 'aktif')->latest()->first();
            if ($pelatihan) {
                session(['pelatihan_konteks_id' => $pelatihan->id]);
                return $pelatihan->id;
            }
        }

        return null;
    }

    /**
     * Validasi apakah user berhak mengakses pelatihan dengan ID tertentu.
     */
    private function validatePelatihanAccess(int $pelatihanId, $user): bool
    {
        if ($user->isSuperadmin()) {
            return Pelatihan::where('id', $pelatihanId)->exists();
        }
        if ($user->isAdmin()) {
            return Pelatihan::where('id', $pelatihanId)
                ->where('admin_id', $user->id)
                ->exists();
        }
        return false;
    }

    /**
     * Get the active Pelatihan model
     */
    protected function getActivePelatihan(): ?Pelatihan
    {
        $id = $this->getActivePelatihanId();
        return $id ? Pelatihan::find($id) : null;
    }

    /**
     * Get admin_id for data scoping
     */
    protected function getScopedAdminId(): ?int
    {
        $user = Auth::user();
        if ($user->isSuperadmin()) {
            $pelatihan = $this->getActivePelatihan();
            return $pelatihan?->admin_id;
        }
        if ($user->isSubRole()) {
            return $user->admin_id;
        }
        return $user->id;
    }

    /**
     * Get peserta filtered by active pelatihan
     */
    protected function getPesertaForActivePelatihan()
    {
        $pelatihanId = $this->getActivePelatihanId();
        if (!$pelatihanId) {
            return collect();
        }
        return Peserta::where('pelatihan_id', $pelatihanId)->get();
    }

    /**
     * Get materi filtered by active pelatihan
     */
    protected function getMateriForActivePelatihan()
    {
        $pelatihanId = $this->getActivePelatihanId();
        if (!$pelatihanId) {
            return collect();
        }
        return MateriPelatihan::where('pelatihan_id', $pelatihanId)->get();
    }

    /**
     * Get imamah/kajian filtered by active pelatihan
     */
    protected function getImamahForActivePelatihan()
    {
        $pelatihanId = $this->getActivePelatihanId();
        if (!$pelatihanId) {
            return collect();
        }
        return Imamah_kajian::where('pelatihan_id', $pelatihanId)->get();
    }

    /**
     * Get games filtered by active pelatihan
     */
    protected function getGamesForActivePelatihan()
    {
        $pelatihanId = $this->getActivePelatihanId();
        if (!$pelatihanId) {
            return collect();
        }
        return games::where('pelatihan_id', $pelatihanId)->get();
    }

    /**
     * Get ayat pelatihan filtered by active pelatihan
     */
    protected function getAyatForActivePelatihan()
    {
        $pelatihanId = $this->getActivePelatihanId();
        if (!$pelatihanId) {
            return collect();
        }
        return AyatPelatihan::where('pelatihan_id', $pelatihanId)->orderBy('urutan')->get();
    }

    /**
     * Get list of pelatihan yang bisa diakses user (untuk selector).
     * Admin: semua pelatihan miliknya (semua status) — bukan hanya yang aktif.
     */
    protected function getAccessiblePelatihan()
    {
        $user = Auth::user();

        if ($user->isSuperadmin()) {
            return Pelatihan::with('admin')->latest()->get();
        }

        if ($user->isAdmin()) {
            // Tampilkan semua pelatihan milik admin, bukan hanya yang aktif
            return Pelatihan::where('admin_id', $user->id)->latest()->get();
        }

        // Sub-role: hanya pelatihan yang ditugaskan
        if ($user->isSubRole() && $user->pelatihan_id) {
            return Pelatihan::where('id', $user->pelatihan_id)->get();
        }

        return collect();
    }

    /**
     * Helper: set pelatihan konteks secara eksplisit (dipakai di controller saat user pilih pelatihan)
     */
    protected function setPelatihanKonteks(int $pelatihanId): void
    {
        session(['pelatihan_konteks_id' => $pelatihanId]);
    }

    /**
     * Helper: hapus session pelatihan konteks
     */
    protected function clearPelatihanKonteks(): void
    {
        session()->forget('pelatihan_konteks_id');
    }
}
