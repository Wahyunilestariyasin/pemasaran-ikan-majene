<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegistrasiOtp extends Model
{
    protected $table = 'registrasi_otps';

    protected $fillable = [
        'nama',
        'username',
        'email',
        'no_whatsapp',
        'nama_titik_kumpul',
        'lokasi',
        'role',
        'password',
        'otp_hash',
        'otp_expires_at',
        'attempts',
        'resend_count',
        'last_sent_at',
    ];

    protected function casts(): array
    {
        return [
            'otp_expires_at' => 'datetime',
            'last_sent_at' => 'datetime',
        ];
    }
}