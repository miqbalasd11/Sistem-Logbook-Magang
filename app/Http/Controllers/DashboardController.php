<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Dokumentasi;
use App\Models\Kegiatan;
use App\Models\Mahasiswa;
use App\Models\Perusahaan;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalMahasiswa = Mahasiswa::count();
        $totalKegiatan = Kegiatan::count();
        $totalDokumentasi = Dokumentasi::count();
        $totalPerusahaan = Perusahaan::count();
        $totalDosen = Dosen::count();

        $kegiatanTerbaru = Kegiatan::with('mahasiswa')
            ->latest('tanggal')
            ->take(5)
            ->get();

        $grafikBulanan = [];

for ($i = 1; $i <= 12; $i++) {
    $grafikBulanan[] = Kegiatan::whereMonth('tanggal', $i)->count();
}

        $status = Kegiatan::selectRaw('hasil_capaian, COUNT(*) as total')
            ->groupBy('hasil_capaian')
            ->pluck('total', 'hasil_capaian');

        return view('dashboard.index', compact(
            'totalMahasiswa',
            'totalKegiatan',
            'totalDokumentasi',
            'totalPerusahaan',
            'totalDosen',
            'kegiatanTerbaru',
            'grafikBulanan',
            'status'
        ));
    }
}