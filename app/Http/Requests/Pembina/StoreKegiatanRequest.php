<?php

namespace App\Http\Requests\Pembina;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreKegiatanRequest extends FormRequest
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
            'nama_kegiatan' => ['required', 'string', 'max:255'],
            'tanggal' => ['required', 'date'],
            'jam' => ['required', 'date_format:H:i'],
        ];
    }

    public function messages(): array
    {
        return [
            'ekskul_id.exists' => 'Ekstrakurikuler harus merupakan ekskul binaan Anda.',
        ];
    }
}
