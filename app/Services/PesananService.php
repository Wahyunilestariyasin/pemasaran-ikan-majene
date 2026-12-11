<?php

namespace App\Services;

use App\Models\Ikan;
use App\Models\Pesanan;
use App\Events\PesananStatusBerubah;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PesananService
{
    public function buat(int $pembeliId, int $ikanId, float $jumlah): Pesanan
    {
        if ($jumlah < 0.5 || abs(($jumlah * 2) - round($jumlah * 2)) > 0.00001) {
            throw ValidationException::withMessages(['jumlah_kg' => 'Jumlah minimal 0,5 kg dan harus kelipatan 0,5 kg.']);
        }
        return DB::transaction(function () use ($pembeliId, $ikanId, $jumlah) {
            $ikan = Ikan::query()->lockForUpdate()->findOrFail($ikanId);
            if ((float) $ikan->stok < $jumlah) throw ValidationException::withMessages(['jumlah_kg'=>'Stok ikan tidak mencukupi.']);
            $ikan->decrement('stok', $jumlah);
            $now = now();
            $pesanan = Pesanan::create([
                'id_pengguna'=>$pembeliId, 'id_ikan'=>$ikan->id_ikan, 'jumlah_kg'=>$jumlah,
                'harga_satuan'=>$ikan->harga_per_kg, 'total_harga'=>round((float)$ikan->harga_per_kg * $jumlah, 2),
                'tanggal_pesanan'=>$now, 'status_pesanan'=>'Menunggu Konfirmasi', 'batas_konfirmasi'=>$now->copy()->addHour(),
            ]);
            event(new PesananStatusBerubah($pesanan->id_pesanan, null, 'Menunggu Konfirmasi', $pembeliId, 'Pesanan dibuat; stok dikurangi.'));
            return $pesanan;
        }, 3);
    }

    public function ubahStatus(Pesanan $pesanan, string $statusBaru, ?int $aktorId, ?string $keterangan = null): Pesanan
    {
        $boleh = [
            'Menunggu Konfirmasi'=>['Dikonfirmasi','Ditolak','Dibatalkan','Kedaluwarsa'],
            'Dikonfirmasi'=>['Selesai','Gagal'],
        ];
        return DB::transaction(function () use ($pesanan, $statusBaru, $aktorId, $keterangan, $boleh) {
            $pesanan = Pesanan::query()->lockForUpdate()->findOrFail($pesanan->id_pesanan);
            $lama = $pesanan->status_pesanan;
            if (!in_array($statusBaru, $boleh[$lama] ?? [], true)) throw ValidationException::withMessages(['status'=>'Perubahan status pesanan tidak diizinkan.']);
            if ($lama === 'Menunggu Konfirmasi' && $pesanan->batas_konfirmasi->isPast() && $statusBaru !== 'Kedaluwarsa') {
                throw ValidationException::withMessages(['status'=>'Batas konfirmasi telah berakhir.']);
            }
            $pesanan->status_pesanan = $statusBaru;
            $pesanan->save();
            if (in_array($statusBaru, ['Ditolak','Dibatalkan','Kedaluwarsa','Gagal'], true)) {
                $ikan = Ikan::query()->lockForUpdate()->find($pesanan->id_ikan);
                if ($ikan) $ikan->increment('stok', $pesanan->jumlah_kg);
            }
            event(new PesananStatusBerubah($pesanan->id_pesanan, $lama, $statusBaru, $aktorId, $keterangan));
            return $pesanan->fresh(['ikan.pengelola','pembeli']);
        }, 3);
    }

}
