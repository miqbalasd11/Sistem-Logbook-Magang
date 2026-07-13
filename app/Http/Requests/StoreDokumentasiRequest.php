<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDokumentasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kegiatan_id' => [
                'required',
                'exists:kegiatan,id',
            ],

            'judul' => [
                'required',
                'string',
                'max:150',
            ],

            'foto' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'keterangan' => [
                'nullable',
                'string',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'kegiatan_id.required' => 'Kegiatan wajib dipilih.',
            'kegiatan_id.exists' => 'Kegiatan tidak ditemukan.',

            'judul.required' => 'Judul dokumentasi wajib diisi.',
            'judul.max' => 'Judul maksimal 150 karakter.',

            'foto.required' => 'Foto wajib diupload.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format gambar harus JPG, JPEG, PNG atau WEBP.',
            'foto.max' => 'Ukuran gambar maksimal 5 MB.',
        ];
    }
}