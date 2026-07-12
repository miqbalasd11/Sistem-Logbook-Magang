<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreKegiatanRequest extends FormRequest
{
	public function authorize(): bool
	{
		return true;
	}

	public function rules(): array
	{
		return [
			"tanggal" => ["required", "date"],

			"pic" => ["required", "in:individu,team"],

			"mahasiswa_id" => ["required", "array", "min:1"],

			"mahasiswa_id.*" => [
				"required",
				"integer",
				"exists:mahasiswa,id",
				"distinct",
			],

			"uraian_kegiatan" => ["required", "string"],

			"hasil_capaian" => [
				"required",
                "in:proses,selesai,revisi,ditunda",
			],

			"keterangan" => ["nullable", "string"],
		];
	}
}
