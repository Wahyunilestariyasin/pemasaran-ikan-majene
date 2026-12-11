<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
use App\Events\PesananStatusBerubah;
use App\Listeners\SimpanRiwayatPesanan;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Event::listen(PesananStatusBerubah::class, SimpanRiwayatPesanan::class);
        Paginator::useBootstrapFive();
        //
    }
}
