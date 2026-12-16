<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class PrivasiController extends Controller
{
    public function __invoke(): View
    {
        return view('public.privasi');
    }
}
