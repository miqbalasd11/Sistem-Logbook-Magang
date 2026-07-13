<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kegiatan extends Model
{
	protected $table = "kegiatan";

	protected $fillable = [
		"tanggal",
		"pic",
		"uraian_kegiatan",
		"hasil_capaian",
		"keterangan",
	];

	protected function casts(): array
	{
		return [
			"tanggal" => "date",
		];
	}

	public function mahasiswa(): BelongsToMany
	{
		return $this->belongsToMany(
			Mahasiswa::class,
			"kegiatan_mahasiswa",
		)->withTimestamps();
	}

	/**
	 * Label PIC.
	 */
	public function getPicLabelAttribute(): string
	{
		return match ($this->pic) {
			"individu" => "Individu",
			"team" => "Team",
			default => "-",
		};
	}

	/**
	 * Label hasil capaian.
	 */
	public function getHasilCapaianLabelAttribute(): string
	{
		return match ($this->hasil_capaian) {
			"proses" => "Sedang Dikerjakan",
			"selesai" => "Selesai",
			"revisi" => "Perlu Revisi",
			"ditunda" => "Ditunda",
			default => "-",
		};
	}

	/**
     * Warna badge Bootstrap.

    public function getHasilCapaianBadgeAttribute(): string
    {
        return match ($this->hasil_capaian) {
            'proses' => 'warning text-dark',
            'selesai' => 'success',
            'revisi' => 'info text-dark',
            'ditunda' => 'danger',
            default => 'secondary',
        };
    }     */

	public function dokumentasi(): HasMany
	{
		return $this->hasMany(Dokumentasi::class);
	}
}
