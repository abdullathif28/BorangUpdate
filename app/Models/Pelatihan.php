<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Pelatihan extends Model
{
    use HasFactory;

    protected $table = 'pelatihan';

    protected $fillable = [
        'admin_id', 'status', 'catatan_superadmin', 'token_pendaftaran',
        'nama_lfp', 'email_lfp', 'nama_mot', 'nba_mot', 'nama_asisten_mot', 'hp_asisten_mot',
        'nama_pelatihan', 'jenis', 'penyelenggara', 'nama_ketum', 'nba_ketum',
        // Poin 3: tanggal_pelatihan diganti tanggal_mulai + tanggal_selesai
        'tanggal_mulai', 'tanggal_selesai',
        'tempat_pelatihan',
        'jumlah_materi', 'jumlah_fgd', 'jumlah_hafalan', 'jumlah_kajian', 'jumlah_games',
    ];

    protected $casts = [
        'tanggal_mulai'   => 'date',
        'tanggal_selesai' => 'date',
        'bebas_biaya'     => 'boolean',
        'akses_cetak'     => 'boolean',
        'akses_sampai'    => 'datetime',
    ];

    /** Pelatihan baru harus membayar hanya kalau pembayaran sudah dinyalakan Bendahara. */
    protected static function booted(): void
    {
        static::creating(function (Pelatihan $p) {
            $p->bebas_biaya = !Pengaturan::pembayaranAktif();
        });
    }

    // ===== RELASI =====
    public function tagihan()
    {
        return $this->hasMany(Tagihan::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function materi()
    {
        return $this->hasMany(MateriPelatihan::class);
    }

    public function fgd()
    {
        return $this->hasMany(FgdPelatihan::class);
    }

    public function materipelatihan()
    {
        return $this->hasMany(MateriPelatihan::class);
    }

    public function observasiPendalaman()
    {
        return $this->hasMany(ObservasiPendalaman::class);
    }

    public function pesertas()
    {
        return $this->hasMany(Peserta::class);
    }

    public function imamahKajian()
    {
        return $this->hasMany(Imamah_kajian::class);
    }

    public function games()
    {
        return $this->hasMany(games::class);
    }

    public function ayatPelatihan()
    {
        return $this->hasMany(AyatPelatihan::class);
    }

    public function subRoles()
    {
        return $this->hasMany(User::class, 'pelatihan_id');
    }

    // ===== STATUS HELPERS =====
    public function isPending(): bool  { return $this->status === 'pending'; }
    public function isAktif(): bool    { return $this->status === 'aktif'; }
    public function isSelesai(): bool  { return $this->status === 'selesai'; }
    public function isDitolak(): bool  { return $this->status === 'ditolak'; }

    public function getStatusBadge(): string
    {
        return match($this->status) {
            'pending'  => '<span class="badge bg-warning text-dark">Menunggu Konfirmasi</span>',
            'aktif'    => '<span class="badge bg-success">Aktif</span>',
            'selesai'  => '<span class="badge bg-secondary">Selesai</span>',
            'ditolak'  => '<span class="badge bg-danger">Ditolak</span>',
            default    => '<span class="badge bg-light">-</span>',
        };
    }

    // ===== TANGGAL HELPERS (Poin 3) =====

    /**
     * Format tanggal mulai - selesai untuk ditampilkan.
     * Contoh: "12 Mei 2026 – 15 Mei 2026"
     * Jika bulan sama: "12 – 15 Mei 2026"
     * Jika tanggal sama: "12 Mei 2026"
     */
    public function getTanggalFormatted(): string
    {
        if (!$this->tanggal_mulai || !$this->tanggal_selesai) {
            return '-';
        }

        $mulai   = Carbon::parse($this->tanggal_mulai)->locale('id');
        $selesai = Carbon::parse($this->tanggal_selesai)->locale('id');

        if ($mulai->isSameDay($selesai)) {
            return $mulai->translatedFormat('d F Y');
        }

        if ($mulai->month === $selesai->month && $mulai->year === $selesai->year) {
            return $mulai->translatedFormat('d') . ' – ' . $selesai->translatedFormat('d F Y');
        }

        return $mulai->translatedFormat('d F Y') . ' – ' . $selesai->translatedFormat('d F Y');
    }

    /**
     * Format singkat untuk tabel/kartu.
     * Contoh: "12–15 Mei 2026"
     */
    public function getTanggalShort(): string
    {
        if (!$this->tanggal_mulai || !$this->tanggal_selesai) {
            return '-';
        }

        $mulai   = Carbon::parse($this->tanggal_mulai)->locale('id');
        $selesai = Carbon::parse($this->tanggal_selesai)->locale('id');

        if ($mulai->isSameDay($selesai)) {
            return $mulai->translatedFormat('d M Y');
        }

        if ($mulai->month === $selesai->month && $mulai->year === $selesai->year) {
            return $mulai->translatedFormat('d') . '–' . $selesai->translatedFormat('d M Y');
        }

        return $mulai->translatedFormat('d M Y') . ' – ' . $selesai->translatedFormat('d M Y');
    }

    /**
     * Generate unique token pendaftaran
     */
    public static function generateToken(): string
    {
        $attempts = 0;
        do {
            if (++$attempts > 20) {
                $token = strtoupper(\Illuminate\Support\Str::random(12));
                break;
            }
            $token = strtoupper(\Illuminate\Support\Str::random(8));
        } while (self::where('token_pendaftaran', $token)->exists());

        return $token;
    }

    /**
     * Kode untuk nomor syahadah, diambil dari nama pelatihan yang ditulis admin.
     * "Pelatihan Kader Dasar Taruna Melati 1" dan "PKDTM 1" sama-sama menjadi PKDTM1.
     */
    public function kodeNama(): string
    {
        $romawi  = ['I' => 1, 'II' => 2, 'III' => 3, 'IV' => 4, 'V' => 5, 'VI' => 6, 'VII' => 7, 'VIII' => 8, 'IX' => 9, 'X' => 10];
        $kata    = preg_split('/[^\p{L}\p{N}]+/u', (string) $this->nama_pelatihan, -1, PREG_SPLIT_NO_EMPTY);
        $huruf   = array_filter($kata, fn($k) => preg_match('/\p{L}/u', $k) && !isset($romawi[$k]));
        $kapital = count($huruf) > 1 && !array_filter($huruf, fn($k) => $k !== mb_strtoupper($k));
        $kode    = '';

        foreach ($kata as $i => $k) {
            $besar = mb_strtoupper($k);

            if (ctype_digit($k)) {
                $kode .= $k;
            } elseif ($i > 0 && isset($romawi[$k])) {
                $kode .= $romawi[$k];                       // III menjadi 3
            } elseif (mb_strlen($k) > 1 && (
                !preg_match('/[AIUEO]/', $besar)            // PKDTM, pkdtm, TM1
                || (!$kapital && $k === $besar && mb_strlen($k) <= 8)   // IPM di antara kata biasa
            )) {
                $kode .= $besar;
            } else {
                $kode .= mb_substr($besar, 0, 1);
            }
        }

        return $kode !== '' ? mb_substr($kode, 0, 20) : 'BD';
    }

    // ===== PEMBAYARAN =====
    /** Akses sementara dari Bendahara yang masih berlaku. */
    public function aksesDarurat(): bool
    {
        return $this->akses_sampai !== null && $this->akses_sampai->isFuture();
    }

    /** Penilaian terbuka kalau bebas biaya, sudah ada tagihan lunas, atau diberi akses sementara. */
    public function sudahTerbuka(): bool
    {
        return $this->bebas_biaya || $this->aksesDarurat() || $this->tagihan()->where('status', 'lunas')->exists();
    }

    /** Nilai hanya bisa dilihat: pelatihannya sudah ditutup, atau belum dibayar. */
    public function nilaiTerkunci(): bool
    {
        return $this->terkunci() || !$this->sudahTerbuka();
    }

    /** Peserta yang syahadah dan raportnya ditahan karena belum dibayar: [id => 1]. */
    public function pesertaTertahan($peserta): array
    {
        if ($this->bebas_biaya || ($this->aksesDarurat() && $this->akses_cetak)) {
            return [];
        }
        $lunas = $this->tagihan()->where('status', 'lunas')->pluck('id')->flip();

        return $peserta->reject(fn ($p) => $p->tagihan_id !== null && $lunas->has($p->tagihan_id))->pluck('id')->flip()->map(fn () => 1)->all();
    }

    /** Dipanggil sebelum menyimpan nilai. Mendaftarkan peserta tetap boleh sebelum membayar. */
    public function tolakJikaNilaiTerkunci(): void
    {
        $this->tolakJikaTerkunci();
        if ($this->sudahTerbuka()) {
            return;
        }

        $pesan = 'Penilaian belum terbuka karena pelatihan ini belum dibayar. Lihat menu Pembayaran, atau hubungi Bendahara.';

        throw new \Illuminate\Http\Exceptions\HttpResponseException(
            request()->expectsJson()
                ? response()->json(['message' => $pesan], 402)
                : redirect()->back()->with('error', $pesan)
        );
    }

    /** Pelatihan yang sudah ditutup Super Admin hanya bisa dilihat. */
    public function terkunci(): bool
    {
        return $this->status === 'selesai';
    }

    /**
     * Dipanggil sebelum mengubah nilai atau peserta. Berlaku untuk semua peran,
     * termasuk Super Admin, supaya raport dan syahadah yang sudah dibagikan
     * tidak berubah tanpa sengaja. Untuk mengoreksi, pelatihannya dibuka dulu.
     */
    public function tolakJikaTerkunci(): void
    {
        if (!$this->terkunci()) {
            return;
        }

        $pesan = 'Pelatihan ini sudah selesai dan dikunci, jadi datanya tidak bisa diubah. Super Admin bisa membukanya lewat Kelola Pelatihan.';

        throw new \Illuminate\Http\Exceptions\HttpResponseException(
            request()->expectsJson()
                ? response()->json(['message' => $pesan], 423)
                : redirect()->back()->with('error', $pesan)
        );
    }
}
