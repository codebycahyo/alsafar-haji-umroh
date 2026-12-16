<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class HotelRequest extends FormRequest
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
        return [
            'nama_hotel' => ['required', 'string', 'max:100'],
            'kota' => ['required', 'in:Makkah,Madinah'],
            'bintang' => ['required', 'integer', 'min:1', 'max:5'],
            'jarak_masjid' => ['required', 'integer', 'min:0', 'max:50000'],
            'foto' => ['nullable', 'file', 'max:2048', 'mimes:jpg,jpeg,png,webp'],
        ];
    }
}
