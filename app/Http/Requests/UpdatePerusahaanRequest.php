<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePerusahaanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            'nama'=>'required|max:150',

            'alamat'=>'required',

            'nama_pembimbing'=>'required|max:100',

        ];
    }
}