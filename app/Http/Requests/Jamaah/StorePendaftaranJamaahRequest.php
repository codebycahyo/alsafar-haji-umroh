<?php

namespace App\Http\Requests\Jamaah;

use App\Services\BiayaKamar;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePendaftaranJamaahRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isJamaah() === true && $this->user()?->id_jamaah !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(BiayaKamar $biayaKamar): array
    {
        return [
            'tipe_kamar' => ['required', 'string', Rule::in(array_keys($biayaKamar->daftarTipe()))],
        ];
    }
}
