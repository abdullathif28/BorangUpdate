<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Peserta extends Model
{
    use HasFactory, SoftDeletes; // yang dihapus masuk Sampah bersama nilainya

    protected $table = 'peserta';

    protected $fillable = [
        'nama', 'asal_pimpinan', 'alamat', 'ttl', 'jenis_kelamin',
        'nomor_hp', 'moto_hidup', 'pelatihan_id', 'pretest', 'posttest',
    ];

    /** Tempat berbayar: diisi saat mendaftar, dilepas kalau dihapus sebelum dinilai. */
    protected static function booted(): void
    {
        $isi = function (Peserta $p) {
            if ($p->tagihan_id === null && $p->pelatihan_id) {
                Tagihan::where('pelatihan_id', $p->pelatihan_id)->where('status', 'lunas')->orderBy('id')->get()->each->isiTempat();
            }
        };
        static::created($isi);
        static::restored($isi);
        static::deleting(function (Peserta $p) {
            if ($p->tagihan_id === null) {
                return;
            }
            if ($p->isForceDeleting()) {
                // Hanya sampai di sini kalau sudah dinilai, jadi tempatnya sudah terpakai
                if ($p->punyaNilai()) {
                    Tagihan::whereKey($p->tagihan_id)->increment('hangus');
                }
            } elseif (!$p->punyaNilai()) {
                \Illuminate\Support\Facades\DB::table('peserta')->where('id', $p->id)->update(['tagihan_id' => null]);
                $p->tagihan_id = null;
                $p->syncOriginalAttribute('tagihan_id');
            }
        });
        static::deleted(function (Peserta $p) {
            // Tempat yang baru kosong langsung dipakai peserta yang masih menunggu
            if ($p->pelatihan_id) {
                Tagihan::where('pelatihan_id', $p->pelatihan_id)->where('status', 'lunas')->orderBy('id')->get()->each->isiTempat();
            }
        });
    }

    public function punyaNilai(): bool
    {
        return $this->observasiProses()->exists() || $this->observasiPendalaman()->exists() || $this->observasiImamah()->exists()
            || $this->observasiGames()->exists() || $this->hafalanNilai()->exists() || $this->pretest !== null || $this->posttest !== null;
    }

    public function hafalanNilai()
    {
        return $this->hasMany(HafalanNilai::class, 'peserta_id');
    }

    // Keep backward compat — old hafalan relation (deprecated)
    public function hafalan()
    {
        return $this->hasOne(Hafalan::class, 'peserta_id');
    }

    public function observasiProses()
    {
        return $this->hasMany(Observasi_Proses::class);
    }

    public function observasiPendalaman()
    {
        return $this->hasMany(ObservasiPendalaman::class, 'peserta_id', 'id');
    }

    public function observasiImamah()
    {
        return $this->hasMany(Observasi_Imamah_kajian::class);
    }

    public function observasiGames()
    {
        return $this->hasMany(Observasi_games::class);
    }

    public function pelatihan()
    {
        return $this->belongsTo(Pelatihan::class);
    }

    // ===== PENDAFTARAN GANDA =====
    /** Huruf besar/kecil, spasi, dan tanda baca tidak membedakan nama. */
    public static function namaBaku(?string $nama): string
    {
        return trim(preg_replace('/[^\p{L}\p{N}]+/u', ' ', mb_strtolower((string) $nama)));
    }

    /** 0812..., 62812..., +62 812-..., dan 812... dianggap nomor yang sama. */
    public static function nomorBaku(?string $nomor): string
    {
        return preg_replace('/^(?:62|0)+/', '', preg_replace('/\D+/', '', (string) $nomor));
    }

    /** Peserta di pelatihan yang sama dengan nama dan nomor HP yang sama. */
    public static function kembaran(int $pelatihanId, ?string $nama, ?string $nomor): ?self
    {
        $nama  = self::namaBaku($nama);
        $nomor = self::nomorBaku($nomor);

        return self::where('pelatihan_id', $pelatihanId)->get(['id', 'nama', 'nomor_hp'])
            ->first(fn ($p) => self::namaBaku($p->nama) === $nama && self::nomorBaku($p->nomor_hp) === $nomor);
    }

    // ===== NILAI HELPERS =====
    public function observasiProsesAverage()
    {
        $materi = $this->observasiProses()->get();
        if ($materi->isEmpty()) return null;
        $total = $materi->sum(fn($item) => $item->afektif + $item->kognitif + $item->psikomotorik);
        return round($total / $materi->count(), 2);
    }

    public function observasiPendalamanAverage()
    {
        $materi = $this->observasiPendalaman()->get();
        if ($materi->isEmpty()) return null;
        return round($materi->sum(fn($m) => $m->nilai) / $materi->count(), 2);
    }

    public function observasiImamahAverage()
    {
        $materi = $this->observasiImamah()->get();
        if ($materi->isEmpty()) return null;
        return round($materi->sum(fn($m) => $m->nilai) / $materi->count(), 2);
    }

    public function observasiGamesAverage()
    {
        $materi = $this->observasiGames()->get();
        if ($materi->isEmpty()) return null;
        return round($materi->sum(fn($m) => $m->nilai) / $materi->count(), 2);
    }

    /**
     * Hafalan score normalized to 100 points
     */
    public function hafalanScore(): float
    {
        $hafalan = $this->hafalanNilai()->where('hafal', true)->count();
        if ($hafalan == 0) return 0;

        $totalAyat = \App\Models\AyatPelatihan::where('pelatihan_id', $this->pelatihan_id)->count();
        if ($totalAyat == 0) return 0;

        $score = ($hafalan / $totalAyat) * 100;
        
        // Memastikan jika hafal semua ayat nilainya persis 100
        return round($score, 2);
    }

    public function totalRaportScore()
    {
    $components = [
        'pretest'     => $this->pretest,
        'posttest'    => $this->posttest,
        'hafalan'     => $this->hafalanNilai->isEmpty() ? null : $this->hafalanScore(),
        'obs_proses'  => $this->observasiProses->isEmpty() ? null : $this->observasiProsesAverage(),
        'pendalaman'  => $this->observasiPendalaman->isEmpty() ? null : $this->observasiPendalamanAverage(),
        'imamah'      => $this->observasiImamah->isEmpty() ? null : $this->observasiImamahAverage(),
        'games'       => $this->observasiGames->isEmpty() ? null : $this->observasiGamesAverage(),
    ];

    $assessed = array_filter($components, fn($v) => !is_null($v));

    if (empty($assessed)) return 0;

    return round(array_sum($assessed), 2);
    }

    public function averageRaportScore()
    {
        // Only count components that have data entered (null = not yet assessed, 0 = assessed as zero)
        $components = [
            'pretest'     => $this->pretest,
            'posttest'    => $this->posttest,
            'hafalan'     => $this->hafalanNilai->isEmpty() ? null : $this->hafalanScore(),
            'obs_proses'  => $this->observasiProses->isEmpty() ? null : $this->observasiProsesAverage(),
            'pendalaman'  => $this->observasiPendalaman->isEmpty() ? null : $this->observasiPendalamanAverage(),
            'imamah'      => $this->observasiImamah->isEmpty() ? null : $this->observasiImamahAverage(),
            'games'       => $this->observasiGames->isEmpty() ? null : $this->observasiGamesAverage(),
        ];

        // Filter out null (not yet assessed) — keep 0 scores as valid
        $assessed = array_filter($components, fn($v) => !is_null($v));

        if (empty($assessed)) return 0;
        return round(array_sum($assessed) / count($assessed), 2);
    }

    public function predikatRaport()
    {
        $nilai = $this->averageRaportScore();
        if ($nilai >= 90) return 'A';
        if ($nilai >= 75) return 'B';
        if ($nilai >= 65) return 'C';
        if ($nilai >= 55) return 'D';
        return 'E';
    }

    public function keteranganBimbingan()
    {
        return match($this->predikatRaport()) {
            'A' => 'Sangat Baik',
            'B' => 'Baik',
            'C' => 'Cukup',
            'D' => 'Perlu Bimbingan',
            default => 'Perlu Bimbingan Intensif',
        };
    }
}
