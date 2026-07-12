<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Kegiatan;
use App\Models\Mahasiswa;
use App\Models\Perusahaan;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LogbookController extends Controller
{
    /**
     * Halaman filter logbook.
     */
    public function index()
    {
        return view('logbook.index');
    }

    /**
     * Preview logbook.
     */
    public function preview(Request $request)
    {
        $validated = $request->validate([
            'bulan' => ['required', 'integer', 'between:1,12'],
            'tahun' => ['required', 'integer', 'digits:4'],
        ]);

        Carbon::setLocale('id');

        $perusahaan = Perusahaan::first();

        $dosen = Dosen::first();

        $mahasiswa = Mahasiswa::orderBy('nama')->get();

        $kegiatan = Kegiatan::with('mahasiswa')
            ->whereMonth('tanggal', $validated['bulan'])
            ->whereYear('tanggal', $validated['tahun'])
            ->orderBy('tanggal')
            ->get();

        $namaBulan = Carbon::createFromDate(
            $validated['tahun'],
            $validated['bulan'],
            1
        )->translatedFormat('F');

        return view('logbook.preview', [
            'perusahaan' => $perusahaan,
            'dosen' => $dosen,
            'mahasiswa' => $mahasiswa,
            'kegiatan' => $kegiatan,
            'bulan' => $validated['bulan'],
            'tahun' => $validated['tahun'],
            'namaBulan' => $namaBulan,
        ]);
    }

    /**
     * Export PDF.
     */
    public function pdf(Request $request)
    {
        $validated = $request->validate([
            'bulan' => ['required', 'integer', 'between:1,12'],
            'tahun' => ['required', 'integer', 'digits:4'],
        ]);

        Carbon::setLocale('id');

        $perusahaan = Perusahaan::first();

        $dosen = Dosen::first();

        $mahasiswa = Mahasiswa::orderBy('nama')->get();

        $kegiatan = Kegiatan::with('mahasiswa')
            ->whereMonth('tanggal', $validated['bulan'])
            ->whereYear('tanggal', $validated['tahun'])
            ->orderBy('tanggal')
            ->get();

        $namaBulan = Carbon::createFromDate(
            $validated['tahun'],
            $validated['bulan'],
            1
        )->translatedFormat('F');

        $pdf = Pdf::loadView('logbook.pdf', [
            'perusahaan' => $perusahaan,
            'dosen' => $dosen,
            'mahasiswa' => $mahasiswa,
            'kegiatan' => $kegiatan,
            'bulan' => $validated['bulan'],
            'tahun' => $validated['tahun'],
            'namaBulan' => $namaBulan,
        ]);

        $pdf->setPaper('a4', 'portrait');

        return $pdf->download(
            "Logbook-$namaBulan-$validated[tahun].pdf"
        );      
    }
}