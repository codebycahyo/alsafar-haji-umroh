<?php

namespace App\View\Components;

use App\Models\DokumenJamaah;
use App\Models\KonfirmasiPembayaran;
use Illuminate\View\Component;
use Illuminate\View\View;

class AdminLayout extends Component
{
    public string $heading;

    public string $pageTitle;

    public int $konfirmasiMenunggu;

    public int $dokumenMenunggu;

    public function __construct(?string $title = null)
    {
        $brand = (string) config('brand.name', 'Al-Safar');
        $this->heading = $title ?? __('site.admin.menu.dashboard');
        $this->pageTitle = "{$this->heading} · ".__('site.admin.brand_badge')." | {$brand}";

        $this->konfirmasiMenunggu = KonfirmasiPembayaran::query()
            ->where('status', 'Menunggu')
            ->count();

        $this->dokumenMenunggu = DokumenJamaah::query()
            ->where('status_verifikasi', 'Menunggu Cek')
            ->count();
    }

    public function render(): View
    {
        return view('layouts.admin');
    }
}
