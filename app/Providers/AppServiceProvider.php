<?php

namespace App\Providers;

use App\Models\DokumenJamaah;
use App\Models\Jamaah;
use App\Models\KonfirmasiPembayaran;
use App\Models\Paket;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Observers\PaketObserver;
use App\Policies\DokumenPolicy;
use App\Policies\JamaahPolicy;
use App\Policies\KonfirmasiPolicy;
use App\Policies\PembayaranPolicy;
use App\Policies\PendaftaranPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paket::observe(PaketObserver::class);

        Gate::policy(Pendaftaran::class, PendaftaranPolicy::class);
        Gate::policy(DokumenJamaah::class, DokumenPolicy::class);
        Gate::policy(Pembayaran::class, PembayaranPolicy::class);
        Gate::policy(KonfirmasiPembayaran::class, KonfirmasiPolicy::class);
        Gate::policy(Jamaah::class, JamaahPolicy::class);
    }
}
