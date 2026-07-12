<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePerusahaanRequest;
use App\Http\Requests\UpdatePerusahaanRequest;
use App\Models\Perusahaan;
use Illuminate\Support\Facades\Storage;

class PerusahaanController extends Controller
{
    public function index()
    {
        $perusahaan = Perusahaan::first();

        return view('perusahaan.index', compact('perusahaan'));
    }

    public function create()
    {
        if (Perusahaan::exists()) {
            return redirect()->route('perusahaan.index');
        }

        return view('perusahaan.create');
    }

    public function store(StorePerusahaanRequest $request)
    {
        $data = $request->validated();

        Perusahaan::create($data);

        return redirect()
            ->route('perusahaan.index')
            ->with('success', 'Data perusahaan berhasil disimpan.');
    }

    public function edit(Perusahaan $perusahaan)
    {
        return view('perusahaan.edit', compact('perusahaan'));
    }

    public function update(UpdatePerusahaanRequest $request, Perusahaan $perusahaan)
    {
        $data = $request->validated();

        $perusahaan->update($data);

        return redirect()
            ->route('perusahaan.index')
            ->with('success', 'Data perusahaan berhasil diperbarui.');
    }
}