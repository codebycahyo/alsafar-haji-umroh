<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KonfirmasiPembayaran;
use App\Services\PembayaranService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class KonfirmasiPembayaranController extends Controller
{
    public const STATUS_VALID = ['Menunggu', 'Disetujui', 'Ditolak'];

    public function index(Request $request): View
    {
        $statusInput = $request->string('status')->toString();
        $statusAktif = in_array($statusInput, self::STATUS_VALID, true) ? $statusInput : null;
        $kataKunci = trim($request->string('q')->toString());

        $daftarKonfirmasi = KonfirmasiPembayaran::query()
            ->with(['pendaftaran.jamaah', 'pendaftaran.jadwal.paket', 'pembayaran'])
            ->when($statusAktif !== null, fn ($q) => $q->where('status', $statusAktif))
            ->when($kataKunci !== '', function ($q) use ($kataKunci) {
                $like = '%'.addcslashes($kataKunci, '%_\\').'%';
                $q->where(function ($sub) use ($like) {
                    $sub->where('no_pendaftaran', 'like', $like)
                        ->orWhereHas('pendaftaran.jamaah', fn ($jq) => $jq->where('nama_lengkap', 'like', $like));
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.konfirmasi.index', [
            'daftarKonfirmasi' => $daftarKonfirmasi,
            'statusValid' => self::STATUS_VALID,
            'statusAktif' => $statusAktif,
            'kataKunci' => $kataKunci,
        ]);
    }

    public function show(KonfirmasiPembayaran $konfirmasi, PembayaranService $pembayaranService): View
    {
        Gate::authorize('view', $konfirmasi);

        $konfirmasi->load(['pendaftaran.jamaah', 'pendaftaran.jadwal.paket', 'pembayaran.staff']);
        $pendaftaran = $konfirmasi->pendaftaran;

        return view('admin.konfirmasi.show', [
            'konfirmasi' => $konfirmasi,
            'pendaftaran' => $pendaftaran,
            'totalDibayarSah' => $pendaftaran ? $pembayaranService->totalDibayarSah($pendaftaran) : 0.0,
            'sisaTagihan' => $pendaftaran ? $pembayaranService->sisaTagihan($pendaftaran) : 0.0,
        ]);
    }

    public function setujui(
        Request $request,
        KonfirmasiPembayaran $konfirmasi,
        PembayaranService $pembayaranService,
    ): RedirectResponse {
        Gate::authorize('review', $konfirmasi);

        $validated = $request->validate([
            'catatan_admin' => ['nullable', 'string', 'max:255'],
        ]);

        $pembayaran = $pembayaranService->setujuiKonfirmasi(
            konfirmasi: $konfirmasi,
            admin: $request->user(),
            catatan: $validated['catatan_admin'] ?? null,
        );

        return redirect()
            ->route('admin.konfirmasi.show', $konfirmasi)
            ->with('success', __('site.admin.konfirmasi.setujui_sukses', [
                'kuitansi' => $pembayaran->no_kuitansi,
            ]));
    }

    public function tolak(
        Request $request,
        KonfirmasiPembayaran $konfirmasi,
        PembayaranService $pembayaranService,
    ): RedirectResponse {
        Gate::authorize('review', $konfirmasi);

        $validated = $request->validate([
            'catatan_admin' => ['nullable', 'string', 'max:255'],
        ]);

        $pembayaranService->tolakKonfirmasi(
            konfirmasi: $konfirmasi,
            catatan: $validated['catatan_admin'] ?? null,
        );

        return redirect()
            ->route('admin.konfirmasi.show', $konfirmasi)
            ->with('success', __('site.admin.konfirmasi.tolak_sukses'));
    }
}
