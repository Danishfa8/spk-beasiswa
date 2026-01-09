<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Siswa;
use App\Models\Penilaian;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSiswa = Siswa::count();
        $totalKriteria = Kriteria::count();
        $totalPenilaian = Penilaian::distinct('siswa_id')->count('siswa_id');
        
        // Get total bobot for validation
        $totalBobot = Kriteria::sum('bobot');
        
        return view('dashboard', compact(
            'totalSiswa',
            'totalKriteria',
            'totalPenilaian',
            'totalBobot'
        ));
    }
}
