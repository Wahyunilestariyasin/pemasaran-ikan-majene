<?php
namespace App\Listeners;

use App\Events\PesananStatusBerubah;
use App\Models\RiwayatPesanan;

class SimpanRiwayatPesanan
{
    public function handle(PesananStatusBerubah $event): void
    {
        RiwayatPesanan::create([
            'id_pesanan'=>$event->pesananId,
            'diubah_oleh'=>$event->aktorId,
            'tanggal_perubahan'=>now(),
            'status_lama'=>$event->statusLama,
            'status_baru'=>$event->statusBaru,
            'keterangan'=>$event->keterangan,
        ]);
    }
}
