<?php

namespace App\Http\Requests\Jamaah;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfilJamaahRequest extends FormRequest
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
        $user = $this->user();
        $idJamaah = $user?->id_jamaah;

        return [
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->id)],
            'no_hp' => ['required', 'string', 'min:8', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'no_paspor' => ['nullable', 'string', 'max:20', Rule::unique('jamaah', 'no_paspor')->ignore($idJamaah, 'id_jamaah')],
            'status_pernikahan' => ['required', 'in:Belum Menikah,Menikah,Cerai'],
            'status_keluarga' => ['nullable', 'string', 'max:50'],
            'foto' => ['nullable', 'file', 'max:2048', 'mimes:jpg,jpeg,png,webp'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama_lengkap.required' => __('site.auth.errors.nama_required'),
            'email.required' => __('site.auth.errors.email_required'),
            'email.email' => __('site.auth.errors.email_format'),
            'email.unique' => __('site.auth.errors.email_unique'),
            'no_hp.required' => __('site.auth.errors.no_hp_required'),
            'no_hp.regex' => __('site.auth.errors.no_hp_format'),
            'foto.*' => __('site.jamaah.profil.berkas_foto_tidak_valid'),
        ];
    }
}
