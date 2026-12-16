<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesAdminCrud;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HotelRequest;
use App\Models\Hotel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class HotelController extends Controller
{
    use HandlesAdminCrud;

    private const KOTA = [
        'Makkah' => 'Makkah',
        'Madinah' => 'Madinah',
    ];

    public function index(Request $request): View
    {
        $kataKunci = trim($request->string('q')->toString());
        $kota = $request->string('kota')->toString();

        $items = Hotel::query()
            ->when(array_key_exists($kota, self::KOTA), fn ($q) => $q->where('kota', $kota))
            ->when($kataKunci !== '', fn ($q) => $q->where('nama_hotel', 'like', like_pattern($kataKunci)))
            ->orderBy('kota')
            ->orderBy('jarak_masjid')
            ->paginate(12)
            ->withQueryString();

        $rows = $items->map(fn (Hotel $h) => [
            'cells' => [
                [
                    'text' => $h->nama_hotel,
                    'image_url' => $h->foto ? Storage::url($h->foto) : null,
                ],
                ['text' => $h->kota],
                ['text' => __('site.mini_ui.bintang', ['n' => $h->bintang]), 'mono' => true],
                ['text' => __('site.mini_ui.jarak_masjid', ['meter' => $h->jarak_masjid]), 'mono' => true],
            ],
            'edit_url' => route('admin.hotel.edit', $h),
            'delete_url' => route('admin.hotel.destroy', $h),
            'delete_label' => $h->nama_hotel,
        ])->all();

        return view('admin.crud.index', [
            'title' => __('site.admin.entitas.hotel'),
            'indexUrl' => route('admin.hotel.index'),
            'createUrl' => route('admin.hotel.create'),
            'kataKunci' => $kataKunci,
            'filters' => [
                [
                    'name' => 'kota',
                    'label' => __('site.admin.fields.hotel.kota'),
                    'value' => $kota,
                    'options' => self::KOTA,
                ],
            ],
            'columns' => [
                __('site.admin.fields.hotel.nama_hotel'),
                __('site.admin.fields.hotel.kota'),
                __('site.admin.fields.hotel.bintang'),
                __('site.admin.fields.hotel.jarak_masjid'),
            ],
            'items' => $items,
            'rows' => $rows,
        ]);
    }

    public function create(): View
    {
        return view('admin.crud.form', [
            'title' => __('site.admin.crud.judul_tambah', ['entitas' => __('site.admin.entitas.hotel')]),
            'backUrl' => route('admin.hotel.index'),
            'actionUrl' => route('admin.hotel.store'),
            'method' => 'POST',
            'hasUpload' => true,
            'fields' => $this->buildFields(),
        ]);
    }

    public function store(HotelRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('foto');

        if ($request->hasFile('foto')) {
            $data['foto'] = $this->simpanGambarTervalidasi(
                $request->file('foto'),
                'hotel',
                'public',
                'foto'
            );
        }

        Hotel::create($data);

        return redirect()
            ->route('admin.hotel.index')
            ->with('success', __('site.messages.simpan_sukses'));
    }

    public function edit(Hotel $hotel): View
    {
        return view('admin.crud.form', [
            'title' => __('site.admin.crud.judul_ubah', ['entitas' => __('site.admin.entitas.hotel')]),
            'backUrl' => route('admin.hotel.index'),
            'actionUrl' => route('admin.hotel.update', $hotel),
            'method' => 'PUT',
            'hasUpload' => true,
            'fields' => $this->buildFields($hotel),
        ]);
    }

    public function update(HotelRequest $request, Hotel $hotel): RedirectResponse
    {
        $data = $request->safe()->except('foto');

        if ($request->hasFile('foto')) {
            $data['foto'] = $this->simpanGambarTervalidasi(
                $request->file('foto'),
                'hotel',
                'public',
                'foto',
                $hotel->foto
            );
        }

        $hotel->update($data);

        return redirect()
            ->route('admin.hotel.index')
            ->with('success', __('site.messages.ubah_sukses'));
    }

    public function destroy(Hotel $hotel): RedirectResponse
    {
        $fotoLama = $hotel->foto;

        return $this->hapusDenganAman($hotel, 'admin.hotel.index', function () use ($fotoLama) {
            if ($fotoLama && Storage::disk('public')->exists($fotoLama)) {
                Storage::disk('public')->delete($fotoLama);
            }
        });
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function buildFields(?Hotel $hotel = null): array
    {
        return [
            [
                'name' => 'nama_hotel',
                'label' => __('site.admin.fields.hotel.nama_hotel'),
                'value' => $hotel?->nama_hotel,
                'required' => true,
                'span' => 2,
            ],
            [
                'name' => 'kota',
                'label' => __('site.admin.fields.hotel.kota'),
                'type' => 'select',
                'options' => self::KOTA,
                'value' => $hotel?->kota,
                'required' => true,
            ],
            [
                'name' => 'bintang',
                'label' => __('site.admin.fields.hotel.bintang'),
                'type' => 'select',
                'options' => [5 => '5', 4 => '4', 3 => '3', 2 => '2', 1 => '1'],
                'value' => $hotel?->bintang ?? 5,
                'required' => true,
            ],
            [
                'name' => 'jarak_masjid',
                'label' => __('site.admin.fields.hotel.jarak_masjid'),
                'type' => 'number',
                'value' => $hotel?->jarak_masjid,
                'required' => true,
                'attrs' => ['min' => '0'],
            ],
            [
                'name' => 'foto',
                'label' => __('site.admin.fields.hotel.foto'),
                'type' => 'file',
                'accept' => '.jpg,.jpeg,.png,.webp',
                'help' => __('site.admin.fields.paket.gambar_help'),
                'current_image' => $hotel?->foto ? Storage::url($hotel->foto) : null,
            ],
        ];
    }
}
