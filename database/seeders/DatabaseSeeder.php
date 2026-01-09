<?php

namespace Database\Seeders;

use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\Siswa;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Kriteria
        $kriteriaData = [
            ['kode' => 'C1', 'nama' => 'Nilai Rata-rata', 'bobot' => 0.30, 'jenis' => 'benefit'],
            ['kode' => 'C2', 'nama' => 'Penghasilan Orang Tua', 'bobot' => 0.25, 'jenis' => 'cost'],
            ['kode' => 'C3', 'nama' => 'Jumlah Tanggungan', 'bobot' => 0.20, 'jenis' => 'benefit'],
            ['kode' => 'C4', 'nama' => 'Prestasi', 'bobot' => 0.15, 'jenis' => 'benefit'],
            ['kode' => 'C5', 'nama' => 'Kehadiran', 'bobot' => 0.10, 'jenis' => 'benefit'],
        ];

        foreach ($kriteriaData as $data) {
            Kriteria::firstOrCreate(['kode' => $data['kode']], $data);
        }

        // Create Siswa
        $siswaData = [
            ['nisn' => '0012345678', 'nama' => 'Ahmad Fadillah', 'kelas' => 'XII', 'jurusan' => 'Teknik Komputer Jaringan'],
            ['nisn' => '0012345679', 'nama' => 'Budi Santoso', 'kelas' => 'XII', 'jurusan' => 'Rekayasa Perangkat Lunak'],
            ['nisn' => '0012345680', 'nama' => 'Citra Dewi', 'kelas' => 'XI', 'jurusan' => 'Multimedia'],
            ['nisn' => '0012345681', 'nama' => 'Dian Pratama', 'kelas' => 'XII', 'jurusan' => 'Teknik Komputer Jaringan'],
            ['nisn' => '0012345682', 'nama' => 'Eka Putri', 'kelas' => 'XI', 'jurusan' => 'Rekayasa Perangkat Lunak'],
            ['nisn' => '0012345683', 'nama' => 'Fajar Ramadhan', 'kelas' => 'XII', 'jurusan' => 'Multimedia'],
            ['nisn' => '0012345684', 'nama' => 'Gita Sari', 'kelas' => 'XI', 'jurusan' => 'Teknik Komputer Jaringan'],
            ['nisn' => '0012345685', 'nama' => 'Hendra Wijaya', 'kelas' => 'XII', 'jurusan' => 'Rekayasa Perangkat Lunak'],
        ];

        foreach ($siswaData as $data) {
            Siswa::firstOrCreate(['nisn' => $data['nisn']], $data);
        }

        // Get actual kriteria IDs by kode
        $kriteriaIds = Kriteria::pluck('id', 'kode')->toArray();
        
        // Get actual siswa IDs by nisn
        $siswaIds = Siswa::pluck('id', 'nisn')->toArray();

        // Penilaian data with NISN and Kode references
        // Format: [nisn, kode_kriteria, nilai]
        $penilaianData = [
            // Ahmad Fadillah
            ['0012345678', 'C1', 85],    // Nilai Rata-rata
            ['0012345678', 'C2', 2000000], // Penghasilan Orang Tua (2jt)
            ['0012345678', 'C3', 4],     // Jumlah Tanggungan
            ['0012345678', 'C4', 80],    // Prestasi
            ['0012345678', 'C5', 95],    // Kehadiran (95%)

            // Budi Santoso
            ['0012345679', 'C1', 78],
            ['0012345679', 'C2', 3500000],
            ['0012345679', 'C3', 2],
            ['0012345679', 'C4', 75],
            ['0012345679', 'C5', 90],    // Kehadiran (90%)

            // Citra Dewi
            ['0012345680', 'C1', 90],
            ['0012345680', 'C2', 1500000],
            ['0012345680', 'C3', 5],
            ['0012345680', 'C4', 85],
            ['0012345680', 'C5', 98],    // Kehadiran (98%)

            // Dian Pratama
            ['0012345681', 'C1', 72],
            ['0012345681', 'C2', 4000000],
            ['0012345681', 'C3', 3],
            ['0012345681', 'C4', 70],
            ['0012345681', 'C5', 85],    // Kehadiran (85%)

            // Eka Putri
            ['0012345682', 'C1', 88],
            ['0012345682', 'C2', 1800000],
            ['0012345682', 'C3', 4],
            ['0012345682', 'C4', 90],
            ['0012345682', 'C5', 92],    // Kehadiran (92%)

            // Fajar Ramadhan
            ['0012345683', 'C1', 75],
            ['0012345683', 'C2', 2500000],
            ['0012345683', 'C3', 2],
            ['0012345683', 'C4', 65],
            ['0012345683', 'C5', 88],    // Kehadiran (88%)

            // Gita Sari
            ['0012345684', 'C1', 82],
            ['0012345684', 'C2', 3000000],
            ['0012345684', 'C3', 3],
            ['0012345684', 'C4', 78],
            ['0012345684', 'C5', 94],    // Kehadiran (94%)

            // Hendra Wijaya
            ['0012345685', 'C1', 80],
            ['0012345685', 'C2', 2200000],
            ['0012345685', 'C3', 5],
            ['0012345685', 'C4', 72],
            ['0012345685', 'C5', 90],    // Kehadiran (90%)
        ];

        foreach ($penilaianData as $data) {
            $siswaId = $siswaIds[$data[0]] ?? null;
            $kriteriaId = $kriteriaIds[$data[1]] ?? null;
            
            if ($siswaId && $kriteriaId) {
                Penilaian::updateOrCreate(
                    ['siswa_id' => $siswaId, 'kriteria_id' => $kriteriaId],
                    ['nilai' => $data[2]]
                );
            }
        }
    }
}
