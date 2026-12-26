<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ikan extends Model
{
    protected $table = 'ikan';
    protected $primaryKey = 'id_ikan';
    protected $fillable = ['id_pengelola', 'id_nelayan', 'nama_ikan', 'jenis_ikan', 'harga_per_kg', 'stok', 'foto', 'deskripsi'];
    protected $casts = ['harga_per_kg' => 'decimal:2', 'stok' => 'decimal:2'];

    public function pengelola(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pengelola', 'id_pengguna');
    }
    public function nelayan(): BelongsTo
    {
        return $this->belongsTo(Nelayan::class, 'id_nelayan', 'id_nelayan');
    }
    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'id_ikan', 'id_ikan');
    }
}
