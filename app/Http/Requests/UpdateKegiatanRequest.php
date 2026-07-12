<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateKegiatanRequest extends FormRequest
{
	public function authorize(): bool
	{
		return true;
	}

	public function rules(): array
	{
		return [
			"tanggal" => ["required", "date"],

			"pic" => ["required", Rule::in(["individu", "team"])],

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

	public function messages(): array
	{
		return [
			"tanggal.required" => "Tanggal wajib diisi.",
			"tanggal.date" => "Format tanggal tidak valid.",

			"pic.required" => "PIC wajib dipilih.",
			"pic.in" => "PIC harus berupa individu atau team.",

			"mahasiswa_id.required" => "Pilih minimal satu mahasiswa.",
			"mahasiswa_id.array" => "Data mahasiswa tidak valid.",
			"mahasiswa_id.min" => "Pilih minimal satu mahasiswa.",

			"mahasiswa_id.*.required" => "Mahasiswa wajib dipilih.",
			"mahasiswa_id.*.integer" => "ID mahasiswa tidak valid.",
			"mahasiswa_id.*.exists" => "Mahasiswa tidak ditemukan.",
			"mahasiswa_id.*.distinct" =>
				"Mahasiswa tidak boleh dipilih lebih dari satu kali.",

			"uraian_kegiatan.required" => "Uraian kegiatan wajib diisi.",

			"hasil_capaian.required" => "Hasil capaian wajib diisi.",
		];
	}
}
