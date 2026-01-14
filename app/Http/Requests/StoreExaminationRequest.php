<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Carbon\Carbon;

class StoreExaminationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isDoctor();
    }

    /**
     * Normalisasi input sebelum validasi
     * - Terima format manusia
     * - Simpan format database
     */
    protected function prepareForValidation(): void
    {
        if ($this->filled('examined_at')) {
            $this->merge([
                'examined_at' => Carbon::parse(trim($this->examined_at))
                    ->format('Y-m-d H:i:s'),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'patient_id' => ['required', 'integer', 'exists:patients,id'],
            'examined_at' => ['required', 'date'],
            'height' => ['nullable', 'numeric', 'min:0', 'max:300'],
            'weight' => ['nullable', 'numeric', 'min:0', 'max:500'],
            'systole' => ['nullable', 'integer', 'min:0', 'max:300'],
            'diastole' => ['nullable', 'integer', 'min:0', 'max:300'],
            'heart_rate' => ['nullable', 'integer', 'min:0', 'max:300'],
            'respiration_rate' => ['nullable', 'integer', 'min:0', 'max:100'],
            'temperature' => ['nullable', 'numeric', 'min:30', 'max:45'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'patient_id.required' => 'Pasien harus dipilih',
            'patient_id.exists' => 'Pasien yang dipilih tidak valid',
            'examined_at.required' => 'Waktu pemeriksaan harus diisi',
            'examined_at.date' => 'Format tanggal pemeriksaan tidak valid',
            'height.numeric' => 'Tinggi badan harus berupa angka',
            'weight.numeric' => 'Berat badan harus berupa angka',
            'systole.integer' => 'Tekanan sistolik harus berupa angka',
            'diastole.integer' => 'Tekanan diastolik harus berupa angka',
            'heart_rate.integer' => 'Detak jantung harus berupa angka',
            'respiration_rate.integer' => 'Frekuensi pernapasan harus berupa angka',
            'temperature.numeric' => 'Suhu badan harus berupa angka',
            'attachment.mimes' => 'File harus berformat PDF, JPG, atau PNG',
            'attachment.max' => 'Ukuran file maksimal 5MB',
        ];
    }
}
