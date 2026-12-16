<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class JamaahLayout extends Component
{
    public string $pageTitle;

    public function __construct(?string $title = null)
    {
        $brand = (string) config('brand.name', 'Al-Safar');
        $this->pageTitle = $title ? "{$title} | {$brand}" : __('site.jamaah.area_label')." | {$brand}";
    }

    public function render(): View
    {
        return view('layouts.jamaah');
    }
}
