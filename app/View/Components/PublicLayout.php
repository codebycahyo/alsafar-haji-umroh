<?php

namespace App\View\Components;

use App\Models\Cabang;
use Illuminate\Support\Collection;
use Illuminate\View\Component;
use Illuminate\View\View;

class PublicLayout extends Component
{
    public string $pageTitle;

    public string $metaDescription;

    /** @var Collection<int, Cabang> */
    public Collection $cabangList;

    public function __construct(?string $title = null, ?string $description = null)
    {
        $brand = (string) config('brand.name', 'Al-Safar');

        $this->pageTitle = $title ?? __('site.global.seo_title', ['brand' => $brand]);
        $this->metaDescription = $description ?? __('site.global.meta_description');

        try {
            $this->cabangList = Cabang::query()->orderBy('id_cabang')->get();
        } catch (\Throwable) {
            $this->cabangList = collect();
        }
    }

    public function render(): View
    {
        return view('layouts.public');
    }
}
