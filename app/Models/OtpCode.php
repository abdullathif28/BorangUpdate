<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OtpCode extends Model
{
    protected $table = 'otp_codes';

    protected $fillable = [
        'user_id', 'tujuan', 'email', 'kode_hash', 'percobaan', 'kedaluwarsa_at', 'dipakai_at',
    ];

    protected $casts = [
        'kedaluwarsa_at' => 'datetime',
        'dipakai_at'     => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
