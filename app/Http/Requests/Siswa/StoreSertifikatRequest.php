<?php

namespace App\Http\Requests\Siswa;

use Illuminate\Foundation\Http\FormRequest;

class StoreSertifikatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isSiswa() === true;
    }

    public function rules(): array
    {
        return [
            'kategori' => ['required', 'string', 'max:255'],
            'tingkat_lomba' => ['required', 'string', 'max:255'],
            'tahun' => ['required', 'integer', 'digits:4', 'min:2000', 'max:' . now()->year],
            'file' => [
                'required',
                'file',
                'max:5120',
                'mimes:pdf,jpg,jpeg,png',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'file.mimes' => 'File sertifikat harus berupa PDF, JPG, JPEG, atau PNG.',
            'file.max' => 'Ukuran file sertifikat maksimal 5MB.',
        ];
    }
}
