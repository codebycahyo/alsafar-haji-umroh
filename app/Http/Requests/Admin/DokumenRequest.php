<?php

namespace App\Http\Requests\Admin;

use App\Models\DokumenJamaah;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DokumenRequest extends FormRequest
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
        $isCreate = $this->isMethod('POST');

        return [
            'id_jamaah' => [$isCreate ? 'required' : 'sometimes', 'string', 'exists:jamaah,id_jamaah'],
            'jenis_dokumen' => [$isCreate ? 'required' : 'sometimes', 'string', Rule::in(DokumenJamaah::JENIS)],
            'status_verifikasi' => ['required', 'in:Belum Ada,Menunggu Cek,Valid,Ditolak'],
            'catatan_verifikasi' => ['nullable', 'string', 'max:255'],
            'berkas' => [$isCreate ? 'required' : 'nullable', 'file', 'max:4096', 'mimes:pdf,jpg,jpeg,png'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'berkas.*' => __('site.messages.berkas_tidak_valid'),
        ];
    }
}
