<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\Mahasiswa;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard.index', [
            'jumlahMahasiswa' => Mahasiswa::count(),
            'jumlahKegiatan' => Kegiatan::count(),
        ]);
    }
}