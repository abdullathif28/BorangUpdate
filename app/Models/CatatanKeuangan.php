<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

/** Riwayat tindakan keuangan. Hanya ditambah, tidak pernah diubah atau dihapus dari web. */
class CatatanKeuangan extends Model
{
    protected $table = 'catatan_keuangan';
    public const UPDATED_AT = null;
    protected $fillable = ['user_id', 'nama_user', 'aksi', 'tentang', 'keterangan'];

    public static function tulis(string $aksi, ?string $tentang = null, ?string $keterangan = null): void
    {
        $u = Auth::user();
        self::create([
            'user_id'    => $u?->id,
            'nama_user'  => $u ? ($u->nama_pimpinan ?: $u->name) . ' (' . $u->getRoleLabel() . ')' : 'Sistem',
            'aksi'       => $aksi,
            'tentang'    => $tentang === null ? null : mb_substr($tentang, 0, 255),
            'keterangan' => $keterangan,
        ]);
    }
}
