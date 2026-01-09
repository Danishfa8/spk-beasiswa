<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\Siswa;
use Illuminate\Http\Request;

class PenilaianController extends Controller
{
    public function index()
    {
        $siswa = Siswa::orderBy('nama')->get();
        $kriteria = Kriteria::orderBy('kode')->get();
        
        // Build matrix of existing values
        $penilaian = [];
        foreach ($siswa as $s) {
            $penilaian[$s->id] = [];
            foreach ($kriteria as $k) {
                $nilai = Penilaian::where('siswa_id', $s->id)
                    ->where('kriteria_id', $k->id)
                    ->first();
                $penilaian[$s->id][$k->id] = $nilai ? $nilai->nilai : '';
            }
        }
        
        return view('penilaian.index', compact('siswa', 'kriteria', 'penilaian'));
    }

    public function store(Request $request)
    {
        $data = $request->input('nilai', []);
        
        foreach ($data as $siswaId => $kriteriaValues) {
            foreach ($kriteriaValues as $kriteriaId => $nilai) {
                if ($nilai !== null && $nilai !== '') {
                    Penilaian::updateOrCreate(
                        [
                            'siswa_id' => $siswaId,
                            'kriteria_id' => $kriteriaId,
                        ],
                        [
                            'nilai' => $nilai,
                        ]
                    );
                }
            }
        }
        
        return redirect()->route('penilaian.index')
            ->with('success', 'Penilaian berhasil disimpan.');
    }
}
