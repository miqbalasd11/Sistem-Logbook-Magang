<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
	public function up(): void
	{
		Schema::create("kegiatan", function (Blueprint $table) {
			$table->id();

			$table->date("tanggal");

			$table->enum("pic", ["individu", "team"]);

			$table->text("uraian_kegiatan");

			$table->enum("hasil_capaian", [
				"proses",
				"selesai",
				"revisi",
				"ditunda",
			]);

			$table->text("keterangan")->nullable();

			$table->timestamps();
		});
	}

	public function down(): void
	{
		Schema::dropIfExists("kegiatan");
	}
};
