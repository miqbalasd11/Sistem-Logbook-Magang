<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMahasiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => 'required|string|max:100',
            'nim' => [
                'required',
                'string',
                'max:30',
                Rule::unique('mahasiswa', 'nim')->ignore($this->mahasiswa),
            ],
            'program_studi' => 'required|string|max:100',
            'fakultas' => 'required|string|max:100',
            'universitas' => 'required|string|max:150',
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama mahasiswa wajib diisi.',
            'nim.required' => 'NIM wajib diisi.',
            'nim.unique' => 'NIM sudah digunakan.',
            'program_studi.required' => 'Program studi wajib diisi.',
            'fakultas.required' => 'Fakultas wajib diisi.',
            'universitas.required' => 'Universitas wajib diisi.',
            
        ];
    }
}