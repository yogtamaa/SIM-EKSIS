<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEkstrakurikulerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'pembina_id' => [
                'required',
                Rule::exists('users', 'id')->where('role', 'pembina'),
            ],
            'jadwal' => ['required', 'string', 'max:255'],
            'lokasi' => ['required', 'string', 'max:255'],
            'kuota' => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'pembina_id.required' => 'Pembina wajib dipilih.',
            'pembina_id.exists' => 'Pembina yang dipilih harus pengguna dengan role pembina.',
            'kuota.min' => 'Kuota harus angka positif.',
        ];
    }
}
