<?php

namespace App\Http\Requests\Admin;

use App\Models\Maskapai;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MaskapaiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('kode_iata')) {
            $this->merge(['kode_iata' => strtoupper(trim((string) $this->input('kode_iata')))]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var ?Maskapai $maskapai */
        $maskapai = $this->route('maskapai');

        return [
            'kode_iata' => [
                'required',
                'string',
                'size:2',
                'alpha:ascii',
                Rule::unique('maskapai', 'kode_iata')->ignore($maskapai?->id_maskapai, 'id_maskapai'),
            ],
            'nama_maskapai' => ['required', 'string', 'max:100'],
        ];
    }
}
