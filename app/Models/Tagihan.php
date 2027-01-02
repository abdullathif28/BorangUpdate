<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * Satu tagihan membayar sejumlah tempat peserta. Peserta yang menempatinya
 * ditandai lewat peserta.tagihan_id.
 *
 * Peserta yang dihapus sebelum dinilai melepas tempatnya, jadi bisa diganti
 * orang lain. Yang sudah dinilai tetap dihitung memakai tempat itu.
 */
class Tagihan extends Model
{
    protected $table = 'tagihan';
    protected $fillable = [
        'pelatihan_id', 'admin_id', 'nama_pelatihan', 'penyelenggara', 'nama_admin', 'jenis',
        'jumlah', 'tarif', 'total', 'status', 'bukti', 'bukti_hash', 'bukti_at',
        'catatan', 'lunas_at', 'dikonfirmasi_oleh',
    ];
    protected $casts = ['bukti_at' => 'datetime', 'lunas_at' => 'datetime', 'jumlah' => 'int', 'hangus' => 'int', 'tarif' => 'int', 'total' => 'int'];

    public function pelatihan()
    {
        return $this->belongsTo(Pelatihan::class);
    }

    public function nomor(): string
    {
        return 'BD-' . $this->created_at->format('Y') . '-' . str_pad((string) $this->id, 4, '0', STR_PAD_LEFT);
    }

    public function tentang(): string
    {
        return $this->nomor() . ', ' . $this->nama_pelatihan . ', ' . $this->penyelenggara;
    }

    public function sisaTempat(): int
    {
        return max(0, $this->jumlah - $this->hangus - Peserta::withTrashed()->where('tagihan_id', $this->id)->count());
    }

    /** Mengisi tempat kosong dengan peserta yang belum punya tagihan, dari yang paling dulu mendaftar. */
    public function isiTempat(): void
    {
        $sisa = $this->sisaTempat();
        if ($sisa > 0 && $this->pelatihan_id) {
            $ids = Peserta::where('pelatihan_id', $this->pelatihan_id)->whereNull('tagihan_id')->orderBy('id')->limit($sisa)->pluck('id');
            DB::table('peserta')->whereIn('id', $ids)->update(['tagihan_id' => $this->id]);
        }
    }

    public static function rupiah(int|float|null $n): string
    {
        return 'Rp' . number_format((float) $n, 0, ',', '.');
    }

    public function statusTeks(): string
    {
        return ['menunggu' => 'Belum dibayar', 'diperiksa' => 'Menunggu konfirmasi', 'lunas' => 'Lunas', 'batal' => 'Dibatalkan'][$this->status];
    }

    public function lencana(): string
    {
        $w = ['menunggu' => 'bg-warning', 'diperiksa' => 'bg-warning', 'lunas' => 'bg-success', 'batal' => 'bg-secondary'][$this->status];

        return '<span class="badge ' . $w . '">' . e($this->statusTeks()) . '</span>';
    }
}
