<?php

namespace App\Http\Controllers\Jamaah;

use App\Http\Controllers\Controller;
use App\Http\Requests\Jamaah\StoreDokumenJamaahRequest;
use App\Services\DokumenService;
use Illuminate\Http\JsonResponse;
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
    ): RedirectResponse|JsonResponse {
        $jamaah = $request->user()->jamaah()->firstOrFail();

        $dokumen = $dokumenService->unggah(
            jamaah: $jamaah,
            jenisDokumen: (string) $request->validated('jenis_dokumen'),
            berkas: $request->file('berkas'),
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => __('site.jamaah.dokumen.sukses'),
                'status_verifikasi' => $dokumen->status_verifikasi,
                'diunggah_at' => $dokumen->diunggah_at?->translatedFormat('d M Y, H:i'),
                'lihat_url' => route('jamaah.berkas.show', ['jenis' => 'dokumen', 'id' => $dokumen->id_dokumen]),
                'unduh_url' => route('jamaah.berkas.show', ['jenis' => 'dokumen', 'id' => $dokumen->id_dokumen, 'download' => 1]),
            ]);
        }

        return redirect()
            ->route('jamaah.dokumen.index')
            ->with('success', __('site.jamaah.dokumen.sukses'));
    }
}
