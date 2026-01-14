<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isPharmacist();
    }

    public function rules(): array
    {
        return [
            'prescription_id' => ['required', 'integer', 'exists:prescriptions,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'prescription_id.required' => 'Resep harus dipilih',
            'prescription_id.exists' => 'Resep yang dipilih tidak valid',
        ];
    }
}
