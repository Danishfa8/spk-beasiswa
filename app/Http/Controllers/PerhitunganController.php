<?php

namespace App\Http\Controllers;

use App\Services\SAWService;
use Illuminate\Http\Request;

class PerhitunganController extends Controller
{
    protected SAWService $sawService;

    public function __construct(SAWService $sawService)
    {
        $this->sawService = $sawService;
    }

    public function index()
    {
        $data = $this->sawService->getPreferensi();
        
        return view('perhitungan.index', $data);
    }

    public function hasil(Request $request)
    {
        $data = $this->sawService->getPreferensi();
        $kuota = $request->input('kuota', 5);
        
        // Mark lolos/tidak lolos based on kuota
        foreach ($data['ranking'] as $key => $item) {
            $data['ranking'][$key]['status'] = $item['rank'] <= $kuota ? 'Lolos' : 'Tidak Lolos';
        }
        
        return view('hasil.index', array_merge($data, ['kuota' => $kuota]));
    }

    public function cetak(Request $request)
    {
        $data = $this->sawService->getPreferensi();
        $kuota = $request->input('kuota', 5);
        
        foreach ($data['ranking'] as $key => $item) {
            $data['ranking'][$key]['status'] = $item['rank'] <= $kuota ? 'Lolos' : 'Tidak Lolos';
        }
        
        return view('hasil.cetak', array_merge($data, ['kuota' => $kuota]));
    }
}
