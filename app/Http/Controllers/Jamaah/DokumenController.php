<?php

namespace App\Http\Controllers\Jamaah;

use App\Http\Controllers\Controller;
use App\Http\Requests\Jamaah\StoreDokumenJamaahRequest;
use App\Services\DokumenService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DokumenController extends Controller
{
    public function index(Request $request, DokumenService $dokumenService): View
    {
        $jamaah = $request->user()->jamaah()->firstOrFail();

        return view('jamaah.dokumen.index', [
            'jamaah' => $jamaah,
            'dokumenList' => $dokumenService->daftarUntukJamaah($jamaah),
        ]);
    }

    public function store(
        StoreDokumenJamaahRequest $request,
        DokumenService $dokumenService,
    ): RedirectResponse {
        $jamaah = $request->user()->jamaah()->firstOrFail();

        $dokumenService->unggah(
            jamaah: $jamaah,
            jenisDokumen: (string) $request->validated('jenis_dokumen'),
            berkas: $request->file('berkas'),
        );

        return redirect()
            ->route('jamaah.dokumen.index')
            ->with('success', __('site.jamaah.dokumen.sukses'));
    }
}
