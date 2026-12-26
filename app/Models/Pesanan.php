<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pesanan extends Model
{
    protected $table = 'pesanan';
    protected $primaryKey = 'id_pesanan';
    public $timestamps = false;
    protected $fillable = ['id_pengguna', 'id_ikan', 'jumlah_kg', 'harga_satuan', 'total_harga', 'tanggal_pesanan', 'status_pesanan', 'batas_konfirmasi'];
    protected $casts = ['jumlah_kg' => 'decimal:2', 'harga_satuan' => 'decimal:2', 'total_harga' => 'decimal:2', 'tanggal_pesanan' => 'datetime', 'batas_konfirmasi' => 'datetime'];

    public function pembeli(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }
    public function ikan(): BelongsTo
    {
        return $this->belongsTo(Ikan::class, 'id_ikan', 'id_ikan');
    }
    public function riwayat(): HasMany
    {
        return $this->hasMany(RiwayatPesanan::class, 'id_pesanan', 'id_pesanan')->orderByDesc('tanggal_perubahan');
    }
}
