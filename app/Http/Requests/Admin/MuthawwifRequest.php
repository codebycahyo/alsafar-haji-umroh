<?php

namespace App\Http\Requests\Admin;

use App\Models\Muthawwif;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MuthawwifRequest extends FormRequest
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
        /** @var ?Muthawwif $muthawwif */
        $muthawwif = $this->route('muthawwif');

        return [
            'nama_muthawwif' => ['required', 'string', 'max:100'],
            'bahasa' => ['required', 'string', 'max:50'],
            'no_hp' => [
                'required',
                'string',
                'max:20',
                Rule::unique('muthawwif', 'no_hp')->ignore($muthawwif?->id_muthawwif, 'id_muthawwif'),
            ],
        ];
    }
}
