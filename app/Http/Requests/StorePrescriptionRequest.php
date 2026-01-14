<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePrescriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isDoctor();
    }

    public function rules(): array
    {
        return [
            'examination_id' => ['required', 'integer', 'exists:examinations,id'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.medicine_id' => ['required', 'string'],
            'items.*.medicine_name' => ['required', 'string', 'max:255'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'examination_id.required' => 'Pemeriksaan harus dipilih',
            'examination_id.exists' => 'Pemeriksaan yang dipilih tidak valid',
            'items.required' => 'Minimal satu obat harus ditambahkan',
            'items.min' => 'Minimal satu obat harus ditambahkan',
            'items.*.medicine_id.required' => 'ID obat tidak boleh kosong',
            'items.*.medicine_name.required' => 'Nama obat tidak boleh kosong',
            'items.*.unit_price.required' => 'Harga obat tidak boleh kosong',
            'items.*.unit_price.numeric' => 'Harga obat harus berupa angka',
            'items.*.quantity.required' => 'Kuantitas obat tidak boleh kosong',
            'items.*.quantity.integer' => 'Kuantitas obat harus berupa angka bulat',
            'items.*.quantity.min' => 'Kuantitas obat minimal 1',
        ];
    }
}
