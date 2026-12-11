<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatPesanan extends Model
{
    protected $table = 'riwayat_pesanan';
    protected $primaryKey = 'id_riwayat';
    public $timestamps = false;
    protected $fillable = ['id_pesanan','diubah_oleh','tanggal_perubahan','status_lama','status_baru','keterangan'];
    protected $casts = ['tanggal_perubahan'=>'datetime'];
    public function pesanan(): BelongsTo { return $this->belongsTo(Pesanan::class, 'id_pesanan', 'id_pesanan'); }
    public function pengguna(): BelongsTo { return $this->belongsTo(Pengguna::class, 'diubah_oleh', 'id_pengguna'); }
}
