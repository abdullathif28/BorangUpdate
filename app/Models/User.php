<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'username', 'firstname', 'lastname', 'name', 'email', 'password',
        'address', 'city', 'country', 'postal', 'about',
        'role', 'nama_pimpinan', 'tingkat_pimpinan', 'nama_ketum',
        'kode_provinsi', 'kode_daerah', 'nomor_hp', 'jumlah_cabang', 'status', 'catatan_penolakan',
        'admin_id', 'token_login', 'pelatihan_id',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = ['email_verified_at' => 'datetime'];

    /**
     * Setiap kali email diganti, statusnya kembali "belum terverifikasi".
     */
    protected static function booted(): void
    {
        static::updating(function (User $user) {
            if ($user->isDirty('email') && !$user->isDirty('email_verified_at')) {
                $user->email_verified_at = null;
            }
        });
    }

    /**
     * Ganti password lalu keluarkan akun ini dari perangkat lain.
     */
    public function gantiPassword(string $passwordBaru, ?string $kecualiSession = null): void
    {
        $this->forceFill([
            'password'       => $passwordBaru, // di-hash otomatis oleh setPasswordAttribute
            'remember_token' => Str::random(60),
        ])->save();

        if (config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))
                ->where('user_id', $this->id)
                ->when($kecualiSession, fn ($q) => $q->where('id', '!=', $kecualiSession))
                ->delete();
        }
    }

    /**
     * Kolom username harus unik. Kalau nama sudah dipakai, tambahkan angka di belakangnya.
     */
    public static function usernameUnik(string $nama): string
    {
        $username = $nama;
        for ($i = 2; self::where('username', $username)->exists(); $i++) {
            $username = \Illuminate\Support\Str::limit($nama, 240, '') . ' ' . $i;
        }

        return $username;
    }

    public function emailTerverifikasi(): bool
    {
        return $this->email_verified_at !== null;
    }

    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = bcrypt($value);
    }

    public function isSuperadmin(): bool { return $this->role === 'superadmin'; }
    public function isAdmin(): bool      { return $this->role === 'admin'; }
    /** Admin Wilayah yang sudah dihubungkan ke provinsinya, jadi bisa memantau daerah. */
    public function isWilayah(): bool
    {
        return $this->isAdmin() && $this->tingkat_pimpinan === 'Wilayah' && $this->kode_provinsi !== null;
    }

    /** Akun Daerah di provinsi yang sama. Akun yang belum atau tidak disetujui tidak ikut. */
    public function daerahBinaan()
    {
        return self::where('role', 'admin')->where('tingkat_pimpinan', 'Daerah')->where('status', 'approved')
            ->whereNotNull('kode_provinsi')->where('kode_provinsi', $this->kode_provinsi);
    }

    public function isBendahara(): bool  { return $this->role === 'bendahara'; }
    public function isIOT(): bool        { return $this->role === 'iot'; }
    public function isMOG(): bool        { return $this->role === 'mog'; }
    public function isObserver(): bool   { return $this->role === 'observer'; }
    public function isSubRole(): bool    { return in_array($this->role, ['iot', 'mog', 'observer']); }
    public function isApproved(): bool   { return $this->status === 'approved'; }

    public function getRoleLabel(): string
    {
        return match($this->role) {
            'superadmin' => 'Super Admin',
            'admin'      => 'Admin',
            'bendahara'  => 'Bendahara',
            'iot'        => 'Imam of Trainer (IOT)',
            'mog'        => 'Master of Games (MOG)',
            'observer'   => 'Observer',
            default      => ucfirst($this->role),
        };
    }

    public function subRoles()
    {
        return $this->hasMany(User::class, 'admin_id');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function pelatihan()
    {
        return $this->hasMany(Pelatihan::class, 'admin_id');
    }

    /**
     * Pelatihan yang ditugaskan untuk sub-role
     */
    public function pelatihanTugas()
    {
        return $this->belongsTo(Pelatihan::class, 'pelatihan_id');
    }

    /**
     * Get admin_id — for sub-role returns their admin_id, for admin returns own id
     */
    public function getEffectiveAdminId(): ?int
    {
        if ($this->isSubRole()) {
            return $this->admin_id; // could be null if sub-role somehow has no admin
        }
        return $this->id;
    }

    /**
     * Get pelatihan_id — for sub-role returns their assigned pelatihan, for admin returns null (must select)
     */
    public function getEffectivePelatihanId(): ?int
    {
        if ($this->isSubRole()) {
            return $this->pelatihan_id;
        }
        return null;
    }
}
