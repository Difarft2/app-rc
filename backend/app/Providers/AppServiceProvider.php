<?php

namespace App\Providers;

use App\Models\DataDiriSiswa;
use App\Models\TahunAjaran;
use App\Models\DataDiriPendaftar;
use App\Observers\DataDiriSiswaObserver;
use Illuminate\Support\ServiceProvider;
use App\Observers\TahunAjaranObserver;
use App\Observers\DataDiriPendaftarObserver;
use App\Observers\DataDiriSiswaJumlahObserver;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        DataDiriSiswa::observe(DataDiriSiswaObserver::class);
        TahunAjaran::observe(TahunAjaranObserver::class);
        DataDiriPendaftar::observe(DataDiriPendaftarObserver::class);
        DataDiriSiswa::observe(DataDiriSiswaJumlahObserver::class);
    }
}