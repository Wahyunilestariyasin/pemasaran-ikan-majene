<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Models\Pesanan;
use App\Services\PesananService;

Artisan::command('pesanan:expire', function (PesananService $service) {
    Pesanan::where('status_pesanan', 'Menunggu Konfirmasi')->where('batas_konfirmasi', '<=', now())
        ->select('id_pesanan')->chunkById(100, function ($rows) use ($service) {
            foreach ($rows as $row) {
                try {
                    $service->ubahStatus($row, 'Kedaluwarsa', null, 'Kedaluwarsa otomatis setelah 1 jam.');
                } catch (\Throwable $e) {
                    report($e);
                }
            }
        }, 'id_pesanan');
})->purpose('Mengubah pesanan yang melewati batas konfirmasi menjadi Kedaluwarsa');

Schedule::command('pesanan:expire')->everyMinute()->withoutOverlapping();
