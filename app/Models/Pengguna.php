<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class Pengguna extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'pengguna';
    protected $primaryKey = 'id_pengguna';

    protected $fillable = [
        'nama',
        'username',
        'email',
        'no_telepon',
        'no_whatsapp',
        'password',
        'role',
        'status_akun',
        'nama_titik_kumpul',
        'lokasi',
    ];
    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function pesanan()
    {
        return $this->hasMany(Pesanan::class, 'id_pengguna', 'id_pengguna');
    }
    public function nelayans()
    {
        return $this->hasMany(Nelayan::class, 'id_pengelola', 'id_pengguna');
    }
    public function ikans()
    {
        return $this->hasMany(Ikan::class, 'id_pengelola', 'id_pengguna');
    }

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }
}
