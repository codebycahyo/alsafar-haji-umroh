<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterJamaahRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'nik' => ['required', 'digits:16', 'unique:jamaah,nik'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'tgl_lahir' => ['required', 'date', 'before:today'],
            'no_hp' => ['required', 'string', 'min:8', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama_lengkap.required' => __('site.auth.errors.nama_required'),
            'nik.required' => __('site.auth.errors.nik_required'),
            'nik.digits' => __('site.auth.errors.nik_digits'),
            'nik.unique' => __('site.auth.errors.nik_unique'),
            'jenis_kelamin.required' => __('site.auth.errors.jk_required'),
            'jenis_kelamin.in' => __('site.auth.errors.jk_required'),
            'tgl_lahir.required' => __('site.auth.errors.tgl_lahir_required'),
            'tgl_lahir.before' => __('site.auth.errors.tgl_lahir_before'),
            'no_hp.required' => __('site.auth.errors.no_hp_required'),
            'no_hp.regex' => __('site.auth.errors.no_hp_format'),
            'email.required' => __('site.auth.errors.email_required'),
            'email.email' => __('site.auth.errors.email_format'),
            'email.unique' => __('site.auth.errors.email_unique'),
            'password.required' => __('site.auth.errors.password_required'),
            'password.min' => __('site.auth.errors.password_required'),
            'password.confirmed' => __('site.auth.errors.password_confirmed'),
        ];
    }
}
