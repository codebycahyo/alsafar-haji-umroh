<?php

namespace App\Http\Requests\Jamaah;

use App\Models\DokumenJamaah;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDokumenJamaahRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isJamaah() === true && $this->user()?->id_jamaah !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'jenis_dokumen' => ['required', 'string', Rule::in(DokumenJamaah::JENIS)],
            'berkas' => ['required', 'file', 'max:4096', 'mimes:pdf,jpg,jpeg,png'],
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
