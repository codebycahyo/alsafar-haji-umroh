<?php

namespace App\Http\Requests\Admin;

use App\Models\Cabang;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CabangRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('kode_cabang')) {
            $this->merge(['kode_cabang' => strtoupper(trim((string) $this->input('kode_cabang')))]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var ?Cabang $cabang */
        $cabang = $this->route('cabang');

        return [
            'kode_cabang' => [
                'required',
                'string',
                'max:10',
                Rule::unique('cabang', 'kode_cabang')->ignore($cabang?->id_cabang, 'id_cabang'),
            ],
            'nama_cabang' => ['required', 'string', 'max:100'],
            'kota' => ['required', 'string', 'max:50'],
            'alamat' => ['nullable', 'string', 'max:500'],
        ];
    }
}
