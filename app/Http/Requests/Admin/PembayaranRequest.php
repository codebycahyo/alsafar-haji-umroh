<?php

namespace App\Http\Requests\Admin;

use App\Services\PembayaranService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PembayaranRequest extends FormRequest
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
        $isCreate = $this->isMethod('POST');

        return [
            'no_pendaftaran' => [$isCreate ? 'required' : 'sometimes', 'string', 'exists:pendaftaran,no_pendaftaran'],
            'nominal_bayar' => [$isCreate ? 'required' : 'sometimes', 'numeric', 'min:10000', 'max:9999999999'],
            'metode' => ['required', 'string', Rule::in(PembayaranService::METODE)],
            'id_staff' => ['required', 'integer', 'exists:staff_agen,id_staff'],
            'tgl_bayar' => ['required', 'date'],
            'bukti_bayar' => ['nullable', 'file', 'max:4096', 'mimes:pdf,jpg,jpeg,png'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'bukti_bayar.*' => __('site.messages.berkas_tidak_valid'),
        ];
    }
}
