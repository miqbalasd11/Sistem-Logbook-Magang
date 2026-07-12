<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKegiatanRequest;
use App\Http\Requests\UpdateKegiatanRequest;
use App\Models\Kegiatan;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class KegiatanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;
        $pic = $request->pic;
        $tanggalAwal = $request->tanggal_awal;
        $tanggalAkhir = $request->tanggal_akhir;

        $kegiatan = Kegiatan::query()
            ->with([
                'mahasiswa:id,nim,nama'
            ])

            ->when($search, function ($query) use ($search) {

                $query->where(function ($q) use ($search) {

                    $q->where('uraian_kegiatan', 'like', "%{$search}%")
                        ->orWhere('hasil_capaian', 'like', "%{$search}%")
                        ->orWhere('keterangan', 'like', "%{$search}%")
                        ->orWhereHas('mahasiswa', function ($m) use ($search) {

                            $m->where('nama', 'like', "%{$search}%")
                                ->orWhere('nim', 'like', "%{$search}%");

                        });

                });

            })

            ->when($pic, function ($query) use ($pic) {

                $query->where('pic', $pic);

            })

            ->when($tanggalAwal, function ($query) use ($tanggalAwal) {

                $query->whereDate('tanggal', '>=', $tanggalAwal);

            })

            ->when($tanggalAkhir, function ($query) use ($tanggalAkhir) {

                $query->whereDate('tanggal', '<=', $tanggalAkhir);

            })

            ->orderByDesc('tanggal')
            ->paginate(10)
            ->withQueryString();

        return view('kegiatan.index', compact('kegiatan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $mahasiswa = Mahasiswa::orderBy('nama')->get();

        return view('kegiatan.create', compact('mahasiswa'));
    }

    /**
     * Store a newly created resource.
     */
    public function store(StoreKegiatanRequest $request)
    {
        DB::beginTransaction();

        try {

            $validated = $request->validated();

            $kegiatan = Kegiatan::create([

                'tanggal' => $validated['tanggal'],
                'pic' => $validated['pic'],
                'uraian_kegiatan' => $validated['uraian_kegiatan'],
                'hasil_capaian' => $validated['hasil_capaian'],
                'keterangan' => $validated['keterangan'] ?? null,

            ]);

            $kegiatan->mahasiswa()->sync($validated['mahasiswa_id']);

            DB::commit();

            return redirect()
                ->route('kegiatan.index')
                ->with('success', 'Data kegiatan berhasil ditambahkan.');

        } catch (Throwable $e) {

            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', 'Gagal menyimpan kegiatan.')
                ->withErrors([
                    'system' => $e->getMessage(),
                ]);

        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Kegiatan $kegiatan)
    {
        $kegiatan->load([
            'mahasiswa:id,nim,nama'
        ]);

        return view('kegiatan.show', compact('kegiatan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kegiatan $kegiatan)
    {
        $mahasiswa = Mahasiswa::orderBy('nama')->get();

        $kegiatan->load('mahasiswa');

        return view(
            'kegiatan.edit',
            compact('kegiatan', 'mahasiswa')
        );
    }

    /**
     * Update the specified resource.
     */
    public function update(
        UpdateKegiatanRequest $request,
        Kegiatan $kegiatan
    ) {

        DB::beginTransaction();

        try {

            $validated = $request->validated();

            $kegiatan->update([

                'tanggal' => $validated['tanggal'],
                'pic' => $validated['pic'],
                'uraian_kegiatan' => $validated['uraian_kegiatan'],
                'hasil_capaian' => $validated['hasil_capaian'],
                'keterangan' => $validated['keterangan'] ?? null,

            ]);

            $kegiatan->mahasiswa()->sync($validated['mahasiswa_id']);

            DB::commit();

            return redirect()
                ->route('kegiatan.index')
                ->with('success', 'Data kegiatan berhasil diperbarui.');

        } catch (Throwable $e) {

            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', 'Gagal memperbarui kegiatan.')
                ->withErrors([
                    'system' => $e->getMessage(),
                ]);

        }
    }

    /**
     * Remove the specified resource.
     */
    public function destroy(Kegiatan $kegiatan)
    {
        DB::beginTransaction();

        try {

            $kegiatan->mahasiswa()->detach();

            $kegiatan->delete();

            DB::commit();

            return redirect()
                ->route('kegiatan.index')
                ->with('success', 'Data kegiatan berhasil dihapus.');

        } catch (Throwable $e) {

            DB::rollBack();

            return back()
                ->with('error', 'Data kegiatan gagal dihapus.')
                ->withErrors([
                    'system' => $e->getMessage(),
                ]);

        }
    }
}