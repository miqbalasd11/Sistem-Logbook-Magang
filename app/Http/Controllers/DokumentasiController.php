<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDokumentasiRequest;
use App\Http\Requests\UpdateDokumentasiRequest;
use App\Models\Dokumentasi;
use App\Models\Kegiatan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DokumentasiController extends Controller
{
	public function index(): View
	{
		$search = request("search");

		$dokumentasi = Dokumentasi::with("kegiatan")
			->when($search, function ($query) use ($search) {
				$query
					->where("judul", "like", "%{$search}%")
					->orWhereHas("kegiatan", function ($q) use ($search) {
						$q->where("uraian_kegiatan", "like", "%{$search}%");
					});
			})
			->latest()
			->paginate(10)
			->withQueryString();

		return view("dokumentasi.index", compact("dokumentasi"));
	}

	public function create()
	{
		$kegiatan = Kegiatan::orderBy("tanggal", "desc")->get();

		$selectedKegiatan = request("kegiatan_id");

		return view(
			"dokumentasi.create",
			compact("kegiatan", "selectedKegiatan"),
		);
	}

	public function store(StoreDokumentasiRequest $request): RedirectResponse
	{
		DB::transaction(function () use ($request) {
			$path = $request->file("foto")->store("dokumentasi", "public");

			Dokumentasi::create([
				"kegiatan_id" => $request->kegiatan_id,
				"judul" => $request->judul,
				"foto" => $path,
				"keterangan" => $request->keterangan,
			]);
		});

		return redirect()
			->route("dokumentasi.index")
			->with("success", "Dokumentasi berhasil ditambahkan.");
	}

	public function show(Dokumentasi $dokumentasi): View
	{
		$dokumentasi->load("kegiatan");

		return view("dokumentasi.show", compact("dokumentasi"));
	}

	public function edit(Dokumentasi $dokumentasi): View
	{
		$kegiatan = Kegiatan::orderBy("tanggal", "desc")->get();

		return view("dokumentasi.edit", compact("dokumentasi", "kegiatan"));
	}

	public function update(
		UpdateDokumentasiRequest $request,
		Dokumentasi $dokumentasi,
	): RedirectResponse {
		DB::transaction(function () use ($request, $dokumentasi) {
			$data = [
				"kegiatan_id" => $request->kegiatan_id,
				"judul" => $request->judul,
				"keterangan" => $request->keterangan,
			];

			if ($request->hasFile("foto")) {
				if (
					$dokumentasi->foto &&
					Storage::disk("public")->exists($dokumentasi->foto)
				) {
					Storage::disk("public")->delete($dokumentasi->foto);
				}

				$data["foto"] = $request
					->file("foto")
					->store("dokumentasi", "public");
			}

			$dokumentasi->update($data);
		});

		return redirect()
			->route("dokumentasi.index")
			->with("success", "Dokumentasi berhasil diperbarui.");
	}

	public function destroy(Dokumentasi $dokumentasi): RedirectResponse
	{
		DB::transaction(function () use ($dokumentasi) {
			if (
				$dokumentasi->foto &&
				Storage::disk("public")->exists($dokumentasi->foto)
			) {
				Storage::disk("public")->delete($dokumentasi->foto);
			}

			$dokumentasi->delete();
		});

		return redirect()
			->route("dokumentasi.index")
			->with("success", "Dokumentasi berhasil dihapus.");
	}
}
