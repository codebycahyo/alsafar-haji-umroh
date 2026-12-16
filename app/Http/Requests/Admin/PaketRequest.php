<?php

namespace App\Http\Requests\Admin;

use App\Models\Paket;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PaketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('kode_paket')) {
            $this->merge(['kode_paket' => strtoupper(trim((string) $this->input('kode_paket')))]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var ?Paket $paket */
        $paket = $this->route('paket');

        return [
            'kode_paket' => [
                'required',
                'string',
                'max:15',
                Rule::unique('paket', 'kode_paket')->ignore($paket?->id_paket, 'id_paket'),
            ],
            'nama_paket' => ['required', 'string', 'max:120'],
            'jenis_paket' => ['required', 'in:Umrah Reguler,Umrah Plus,Haji Khusus,Haji Reguler'],
            'harga_paket' => ['required', 'numeric', 'min:0', 'max:9999999999'],
            'estimasi_biaya' => ['nullable', 'numeric', 'min:0', 'max:9999999999'],
            'durasi_hari' => ['required', 'integer', 'min:1', 'max:365'],
            'fasilitas' => ['nullable', 'string', 'max:2000'],
            'gambar' => ['nullable', 'file', 'max:2048', 'mimes:jpg,jpeg,png,webp'],
        ];
    }
}
