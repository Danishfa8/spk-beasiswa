<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KriteriaController extends Controller
{
    /**
     * Display kriteria list
     */
    public function index()
    {
        $kriteria = Kriteria::orderBy('kode')->get();
        $totalBobot = Kriteria::sum('bobot');
        
        return view('kriteria.index', [
            'kriteria' => $kriteria,
            'totalBobot' => $totalBobot,
            'isMaxWeight' => $totalBobot >= 0.99
        ]);
    }

    /**
     * Get total bobot for AJAX requests
     */
    public function getTotalBobot()
    {
        $totalBobot = Kriteria::sum('bobot');
        
        return response()->json([
            'totalBobot' => round($totalBobot, 2),
            'isValid' => abs($totalBobot - 1.0) < 0.01
        ]);
    }

    /**
     * Store new kriteria
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|string|max:10|unique:kriteria,kode',
            'nama' => 'required|string|max:255',
            'bobot' => 'required|numeric|min:0|max:1',
            'jenis' => 'required|in:benefit,cost',
        ]);

        $currentWeight = Kriteria::sum('bobot');
        
        if (($currentWeight + $validated['bobot']) > 1.001) {
            return $this->errorResponse($request, 'Total bobot tidak boleh melebihi 1.0');
        }

        $kriteria = Kriteria::create($validated);

        return $this->successResponse($request, 'Kriteria berhasil ditambahkan.', [
            'kriteria' => $kriteria,
            'totalBobot' => round(Kriteria::sum('bobot'), 2)
        ]);
    }

    /**
     * Update existing kriteria
     */
    public function update(Request $request, Kriteria $kriteria)
    {
        $validated = $request->validate([
            'kode' => 'required|string|max:10|unique:kriteria,kode,' . $kriteria->id,
            'nama' => 'required|string|max:255',
            'bobot' => 'required|numeric|min:0|max:1',
            'jenis' => 'required|in:benefit,cost',
        ]);

        $otherWeights = Kriteria::where('id', '!=', $kriteria->id)->sum('bobot');
        
        if (($otherWeights + $validated['bobot']) > 1.001) {
            return $this->errorResponse($request, 'Total bobot akan melebihi 1.0');
        }

        $kriteria->update($validated);

        return $this->successResponse($request, 'Kriteria berhasil diupdate.', [
            'kriteria' => $kriteria->fresh(),
            'totalBobot' => round(Kriteria::sum('bobot'), 2)
        ]);
    }

    /**
     * Delete kriteria by ID
     */
    public function destroy(Request $request, $id)
    {
        $kriteria = Kriteria::find($id);
        
        if (!$kriteria) {
            return $this->errorResponse($request, 'Kriteria tidak ditemukan.', 404);
        }

        DB::beginTransaction();
        try {
            // Delete related penilaian first
            DB::table('penilaian')->where('kriteria_id', $id)->delete();
            
            // Delete kriteria
            DB::table('kriteria')->where('id', $id)->delete();
            
            DB::commit();

            return $this->successResponse($request, 'Kriteria berhasil dihapus.', [
                'totalBobot' => round(Kriteria::sum('bobot'), 2),
                'deleted_id' => $id
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->errorResponse($request, 'Gagal menghapus kriteria.', 500);
        }
    }

    /**
     * Helper: Return success response (JSON or redirect)
     */
    private function successResponse(Request $request, string $message, array $data = [])
    {
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(array_merge(['success' => true, 'message' => $message], $data));
        }
        return redirect()->route('kriteria.index')->with('success', $message);
    }

    /**
     * Helper: Return error response (JSON or redirect)
     */
    private function errorResponse(Request $request, string $message, int $code = 422)
    {
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => false, 'message' => $message], $code);
        }
        return redirect()->back()->with('error', $message);
    }
}
