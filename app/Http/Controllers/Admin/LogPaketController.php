<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogPerubahanPaket;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LogPaketController extends Controller
{
    public function index(Request $request): View
    {
        $kataKunci = trim($request->string('q')->toString());

        $daftarLog = LogPerubahanPaket::query()
            ->with('paket')
            ->when($kataKunci !== '', function ($q) use ($kataKunci) {
                $like = '%'.addcslashes($kataKunci, '%_\\').'%';
                $q->where(function ($sub) use ($like) {
                    $sub->where('kode_paket', 'like', $like)
                        ->orWhere('keterangan', 'like', $like);
                });
            })
            ->orderByDesc('waktu_ubah')
            ->orderByDesc('id_log')
            ->paginate(15)
            ->withQueryString();

        return view('admin.log-paket.index', [
            'daftarLog' => $daftarLog,
            'kataKunci' => $kataKunci,
        ]);
    }
}
