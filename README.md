# 🎓 Sistem Pendukung Keputusan (SPK) Penerimaan Beasiswa - Metode SAW

Sistem Pendukung Keputusan (SPK) untuk menentukan prioritas penerima beasiswa menggunakan metode **Simple Additive Weighting (SAW)**. Dibangun dengan framework Laravel untuk memberikan kemudahan manajemen data dan akurasi perhitungan.

---

## 🚀 Fitur Utama

- **Dashboard**: Overview statistik total siswa, kriteria, dan status bobot.
- **Manajemen Kriteria**: Kelola parameter penilaian (kode, nama, bobot, jenis benefit/cost) secara real-time dengan validasi total bobot = 1.00.
- **Manajemen Siswa**: Kelola data alternatif (calon penerima beasiswa) dengan mudah.
- **Input Penilaian**: Pengisian nilai siswa berdasarkan kriteria yang telah ditentukan.
- **Perhitungan SAW**: Proses perhitungan otomatis yang transparan mulai dari normalisasi hingga perangkingan akhir.
- **Laporan & Cetak**: Cetak hasil perangkingan penerima beasiswa.
- **Dark Premium UI**: Antarmuka modern yang futuristik dengan performa responsif menggunakan Tailwind CSS.

---

## 🛠️ Tech Stack

- **Backend**: PHP 8.2+ & Laravel 12
- **Frontend**: Blade Templating, Tailwind CSS, Vite
- **Database**: MySQL
- **Libraries**: 
  - [DataTables](https://datatables.net/) (Manajemen tabel interaktif)
  - [SweetAlert2](https://sweetalert2.github.io/) (Pop-up konfirmasi modern)
  - [jQuery](https://jquery.com/) (AJAX & DOM manipulation)
  - [AutoNumeric.js](http://autonumeric.org/) (Formatting angka/mata uang)

---

## ⚡ Instalasi Proyek

1. **Clone Repository**
   ```bash
   git clone https://github.com/Danishfa8/SPK-Beasiswa.git
   cd SPK-Beasiswa
   ```

2. **Install Dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi Environment**
   Salin `.env.example` menjadi `.env` dan atur koneksi database:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Migrasi Database & Seeder** (Opsional untuk data demo)
   ```bash
   php artisan migrate --seed
   ```

5. **Jalankan Aplikasi**
   ```bash
   php artisan serve
   npm run dev
   ```

---

## 📖 Alur Penggunaan (Usage Flow)

Ikuti langkah-langkah berikut untuk mendapatkan hasil perangkingan yang akurat:

### 1. Pengaturan Kriteria
Masuk ke menu **Kriteria**. Tentukan kriteria penilaian Anda.
- Pastikan total bobot dari seluruh kriteria tepat berjumlah **1.00 (100%)**.
- Tentukan jenis kriteria:
    - **Benefit**: Semakin tinggi nilai semakin baik (Contoh: Prestasi, IPK).
    - **Cost**: Semakin rendah nilai semakin baik (Contoh: Penghasilan Orang Tua).

### 2. Olah Data Siswa
Masuk ke menu **Siswa**. Daftarkan semua calon penerima beasiswa yang akan dinilai.

### 3. Pengisian Nilai (Penilaian)
Masuk ke menu **Penilaian**. Klik tombol isi nilai pada masing-masing siswa. Masukkan angka yang sesuai untuk setiap kriteria yang telah dibuat.

### 4. Proses Perhitungan
Masuk ke menu **Perhitungan**. Sistem akan secara otomatis melakukan:
- **Normalisasi**: Mengubah nilai awal menjadi skala 0-1 berdasarkan jenis Benefit/Cost.
- **Preferensi**: Mengalikan nilai normalisasi dengan bobot kriteria.
- **Ranking**: Menjumlahkan seluruh nilai preferensi untuk mendapatkan skor akhir.

### 5. Lihat & Cetak Hasil
Masuk ke menu **Hasil**. Lihat daftar peringkat siswa. Siswa dengan skor tertinggi berada di urutan teratas sebagai rekomendasi utama. Gunakan tombol **Cetak** untuk mengunduh laporan hasil akhir.

