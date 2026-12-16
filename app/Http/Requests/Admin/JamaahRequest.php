<?php

namespace App\Http\Requests\Admin;

use App\Models\Jamaah;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JamaahRequest extends FormRequest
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
        /** @var ?Jamaah $jamaah */
        $jamaah = $this->route('jamaah');

        return [
            'nik' => [
                'required',
                'digits:16',
                Rule::unique('jamaah', 'nik')->ignore($jamaah?->id_jamaah, 'id_jamaah'),
            ],
            'no_paspor' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('jamaah', 'no_paspor')->ignore($jamaah?->id_jamaah, 'id_jamaah'),
            ],
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'tgl_lahir' => ['required', 'date', 'before:today'],
            'status_pernikahan' => ['required', 'in:Belum Menikah,Menikah,Cerai'],
            'status_keluarga' => ['nullable', 'string', 'max:50'],
            'no_hp' => ['required', 'string', 'min:8', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'poin_loyalitas' => ['required', 'integer', 'min:0', 'max:1000000'],
            'foto' => ['nullable', 'file', 'max:2048', 'mimes:jpg,jpeg,png,webp'],
        ];
    }
}
