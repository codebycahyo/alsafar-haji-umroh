<?php

namespace App\Http\Requests\Admin;

use App\Services\BiayaKamar;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PendaftaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(BiayaKamar $biayaKamar): array
    {
        $isCreate = $this->isMethod('POST');

        return [
            'id_jamaah' => [$isCreate ? 'required' : 'sometimes', 'string', 'exists:jamaah,id_jamaah'],
            'id_jadwal' => [$isCreate ? 'required' : 'sometimes', 'integer', 'exists:jadwal_keberangkatan,id_jadwal'],
            'id_staff' => ['required', 'integer', 'exists:staff_agen,id_staff'],
            'sumber_lead' => ['required', 'in:Marketing,Walk-in/CS,Agen,Cabang,Website'],
            'tipe_kamar' => ['required', 'string', Rule::in(array_keys($biayaKamar->daftarTipe()))],
            'poin_diklaim' => ['nullable', 'boolean'],
        ];
    }
}
