<?php

namespace App\Http\Requests\Pembina;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreNilaiAkhirRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPembina() === true;
    }

    public function rules(): array
    {
        return [
            'ekskul_id' => [
                'required',
                Rule::exists('ekstrakurikuler', 'id')->where('pembina_id', $this->user()->id),
            ],
            'periode' => ['required', 'string', 'max:50'],
            'nilai_prestasi' => ['nullable', 'array'],
            'nilai_prestasi.*' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'ekskul_id.required' => 'Ekstrakurikuler wajib dipilih.',
            'ekskul_id.exists' => 'Ekstrakurikuler harus berada di bawah pembinaan Anda.',
            'periode.required' => 'Periode laporan wajib diisi.',
            'periode.max' => 'Periode laporan maksimal 50 karakter.',
            'nilai_prestasi.*.numeric' => 'Nilai prestasi harus berupa angka.',
            'nilai_prestasi.*.min' => 'Nilai prestasi minimal 0.',
            'nilai_prestasi.*.max' => 'Nilai prestasi maksimal 100.',
        ];
    }
}
