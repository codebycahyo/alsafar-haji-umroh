<?php

namespace App\Http\Requests\Admin;

use App\Models\PerlengkapanJamaah;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PerlengkapanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var ?PerlengkapanJamaah $perlengkapan */
        $perlengkapan = $this->route('perlengkapan');

        return [
            'no_pendaftaran' => [
                'required',
                'string',
                'exists:pendaftaran,no_pendaftaran',
                Rule::unique('perlengkapan_jamaah', 'no_pendaftaran')->ignore($perlengkapan?->id_perlengkapan, 'id_perlengkapan'),
            ],
            'status_koper' => ['required', 'in:Belum Diambil,Sudah Diambil'],
            'status_ihram' => ['required', 'in:Belum Diambil,Sudah Diambil'],
            'status_buku' => ['required', 'in:Belum Diambil,Sudah Diambil'],
            'tgl_ambil' => ['nullable', 'date'],
        ];
    }
}
