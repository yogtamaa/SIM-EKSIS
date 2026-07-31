<?php

namespace App\Http\Requests\Pembina;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBatasKetidakhadiranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPembina() === true;
    }

    public function rules(): array
    {
        return [
            'batas_ketidakhadiran' => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'batas_ketidakhadiran.min' => 'Batas ketidakhadiran minimal 1.',
        ];
    }
}
