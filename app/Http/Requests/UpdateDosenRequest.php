<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDosenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => 'required|string|max:100',

            'nik' => [
                'required',
                'string',
                'max:50',
                Rule::unique('dosen', 'nik')->ignore($this->dosen),
            ],
        ];
    }
}