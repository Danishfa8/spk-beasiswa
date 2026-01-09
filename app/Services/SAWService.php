<?php

namespace App\Services;

use App\Models\Kriteria;
use App\Models\Siswa;
use App\Models\Penilaian;
use Illuminate\Support\Collection;

class SAWService
{
    /**
     * Get the decision matrix (Matriks Keputusan).
     *
     * @return array{siswa: Collection, kriteria: Collection, matrix: array}
     */
    public function getMatriksKeputusan(): array
    {
        $siswa = Siswa::orderBy('nama')->get();
        $kriteria = Kriteria::orderBy('kode')->get();
        
        $matrix = [];
        
        foreach ($siswa as $s) {
            $row = [];
            foreach ($kriteria as $k) {
                $penilaian = Penilaian::where('siswa_id', $s->id)
                    ->where('kriteria_id', $k->id)
                    ->first();
                $row[$k->id] = $penilaian ? (float)$penilaian->nilai : 0;
            }
            $matrix[$s->id] = $row;
        }
        
        return [
            'siswa' => $siswa,
            'kriteria' => $kriteria,
            'matrix' => $matrix,
        ];
    }

    /**
     * Calculate the normalized matrix (Matriks Normalisasi R).
     *
     * @return array{siswa: Collection, kriteria: Collection, matrix: array, normalized: array}
     */
    public function getNormalisasi(): array
    {
        $data = $this->getMatriksKeputusan();
        $kriteria = $data['kriteria'];
        $matrix = $data['matrix'];
        
        // Find max and min for each kriteria
        $maxValues = [];
        $minValues = [];
        
        foreach ($kriteria as $k) {
            $values = array_column($matrix, $k->id);
            $maxValues[$k->id] = count($values) > 0 ? max($values) : 0;
            $minValues[$k->id] = count($values) > 0 ? min(array_filter($values, fn($v) => $v > 0) ?: [0]) : 0;
        }
        
        // Normalize
        $normalized = [];
        foreach ($matrix as $siswaId => $row) {
            $normalizedRow = [];
            foreach ($kriteria as $k) {
                $value = $row[$k->id];
                $max = $maxValues[$k->id];
                $min = $minValues[$k->id];
                
                if ($k->jenis === 'benefit') {
                    // Benefit: R = X / max(X)
                    $normalizedRow[$k->id] = $max > 0 ? round($value / $max, 4) : 0;
                } else {
                    // Cost: R = min(X) / X
                    $normalizedRow[$k->id] = $value > 0 ? round($min / $value, 4) : 0;
                }
            }
            $normalized[$siswaId] = $normalizedRow;
        }
        
        return [
            'siswa' => $data['siswa'],
            'kriteria' => $kriteria,
            'matrix' => $matrix,
            'normalized' => $normalized,
            'max' => $maxValues,
            'min' => $minValues,
        ];
    }

    /**
     * Calculate the preference values (Nilai Preferensi V) and ranking.
     *
     * @return array{siswa: Collection, kriteria: Collection, matrix: array, normalized: array, preferensi: array, ranking: array}
     */
    public function getPreferensi(): array
    {
        $data = $this->getNormalisasi();
        $kriteria = $data['kriteria'];
        $normalized = $data['normalized'];
        $siswa = $data['siswa'];
        
        // Calculate V = sum(W[j] * R[i][j])
        $preferensi = [];
        foreach ($normalized as $siswaId => $row) {
            $v = 0;
            foreach ($kriteria as $k) {
                $v += (float)$k->bobot * $row[$k->id];
            }
            $preferensi[$siswaId] = round($v, 4);
        }
        
        // Create ranking
        arsort($preferensi);
        
        $ranking = [];
        $rank = 1;
        foreach ($preferensi as $siswaId => $nilai) {
            $s = $siswa->firstWhere('id', $siswaId);
            $ranking[] = [
                'rank' => $rank,
                'siswa' => $s,
                'nilai' => $nilai,
            ];
            $rank++;
        }
        
        return [
            'siswa' => $siswa,
            'kriteria' => $kriteria,
            'matrix' => $data['matrix'],
            'normalized' => $normalized,
            'max' => $data['max'],
            'min' => $data['min'],
            'preferensi' => $preferensi,
            'ranking' => $ranking,
        ];
    }
}
