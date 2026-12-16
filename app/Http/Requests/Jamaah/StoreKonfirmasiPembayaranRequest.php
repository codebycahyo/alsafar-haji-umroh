<?php

namespace App\Http\Requests\Jamaah;

use App\Services\PembayaranService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreKonfirmasiPembayaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isJamaah() === true && $this->user()?->id_jamaah !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'no_pendaftaran' => ['required', 'string', 'exists:pendaftaran,no_pendaftaran'],
            'nominal' => ['required', 'numeric', 'min:10000', 'max:9999999999'],
            'metode' => ['required', 'string', Rule::in(PembayaranService::METODE)],
            'tgl_transfer' => ['required', 'date', 'before_or_equal:today'],
            'bukti' => ['required', 'file', 'max:4096', 'mimes:pdf,jpg,jpeg,png'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'bukti.*' => __('site.messages.berkas_tidak_valid'),
        ];
    }
}
