<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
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
     * Preview logbook berdasarkan bulan dan tahun.
     */
    public function preview(Request $request)
    {
        $validated = $request->validate([
            'bulan' => ['required', 'integer', 'between:1,12'],
            'tahun' => ['required', 'integer', 'digits:4'],
        ]);

        $kegiatan = Kegiatan::with('mahasiswa')
            ->whereMonth('tanggal', $validated['bulan'])
            ->whereYear('tanggal', $validated['tahun'])
            ->orderBy('tanggal')
            ->get();

        return view('logbook.preview', [
            'kegiatan' => $kegiatan,
            'bulan' => $validated['bulan'],
            'tahun' => $validated['tahun'],
        ]);
    }

    /**
     * Generate PDF.
     */
    public function pdf(Request $request)
    {
        // Akan kita isi pada tahap berikutnya.
    }
}