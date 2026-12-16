<?php

namespace App\Http\Requests\Admin;

use App\Models\StaffAgen;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StaffRequest extends FormRequest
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
        /** @var ?StaffAgen $staff */
        $staff = $this->route('staff');

        return [
            'id_cabang' => ['required', 'integer', 'exists:cabang,id_cabang'],
            'nama_staff' => ['required', 'string', 'max:100'],
            'jabatan' => ['required', 'in:CS,Admin,Marketing,Agen'],
            'email' => [
                'required',
                'email',
                'max:100',
                Rule::unique('staff_agen', 'email')->ignore($staff?->id_staff, 'id_staff'),
            ],
            'no_hp' => [
                'required',
                'string',
                'max:20',
                Rule::unique('staff_agen', 'no_hp')->ignore($staff?->id_staff, 'id_staff'),
            ],
        ];
    }
}
