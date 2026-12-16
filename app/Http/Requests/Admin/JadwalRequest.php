<?php

namespace App\Http\Requests\Admin;

use App\Models\Jadwal;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JadwalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('kode_kloter')) {
            $this->merge(['kode_kloter' => strtoupper(trim((string) $this->input('kode_kloter')))]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var ?Jadwal $jadwal */
        $jadwal = $this->route('jadwal');

        return [
            'kode_kloter' => [
                'required',
                'string',
                'max:20',
                Rule::unique('jadwal_keberangkatan', 'kode_kloter')->ignore($jadwal?->id_jadwal, 'id_jadwal'),
            ],
            'id_paket' => ['required', 'integer', 'exists:paket,id_paket'],
            'id_maskapai' => ['required', 'integer', 'exists:maskapai,id_maskapai'],
            'id_muthawwif' => ['required', 'integer', 'exists:muthawwif,id_muthawwif'],
            'id_hotel_makkah' => [
                'required',
                'integer',
                Rule::exists('hotel', 'id_hotel')->where('kota', 'Makkah'),
            ],
            'id_hotel_madinah' => [
                'required',
                'integer',
                Rule::exists('hotel', 'id_hotel')->where('kota', 'Madinah'),
            ],
            'tgl_berangkat' => ['required', 'date'],
            'kuota_total' => ['required', 'integer', 'min:1', 'max:1000'],
        ];
    }
}
