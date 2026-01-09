@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Overview')
@section('page-description', 'Pusat kendali dan ringkasan sistem pendukung keputusan')

@section('content')
<div class="space-y-10">
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Siswa -->
        <div class="glass-card flex flex-col justify-between group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-2xl bg-indigo-500/20 flex items-center justify-center text-indigo-400 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Alternatif</span>
            </div>
            <div>
                <p class="text-3xl font-black text-white">{{ $totalSiswa }}</p>
                <p class="text-xs text-slate-400 mt-1">Siswa terdaftar dalam sistem</p>
            </div>
        </div>

        <!-- Total Kriteria -->
        <div class="glass-card flex flex-col justify-between group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-2xl bg-purple-500/20 flex items-center justify-center text-purple-400 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Kriteria</span>
            </div>
            <div>
                <p class="text-3xl font-black text-white">{{ $totalKriteria }}</p>
                <p class="text-xs text-slate-400 mt-1">Parameter penilaian beasiswa</p>
            </div>
        </div>

        <!-- Terisi -->
        <div class="glass-card flex flex-col justify-between group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-2xl bg-emerald-500/20 flex items-center justify-center text-emerald-400 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Penilaian</span>
            </div>
            <div>
                <p class="text-3xl font-black text-white">{{ $totalPenilaian }}</p>
                <p class="text-xs text-slate-400 mt-1">Siswa yang telah mendapatkan nilai</p>
            </div>
        </div>

        <!-- Validasi Bobot -->
        <div class="glass-card flex flex-col justify-between group {{ $totalBobot == 1 ? 'border-emerald-500/30 bg-emerald-500/5' : 'border-rose-500/30 bg-rose-500/5' }}">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-2xl {{ $totalBobot == 1 ? 'bg-emerald-500/20 text-emerald-400' : 'bg-rose-500/20 text-rose-400' }} flex items-center justify-center group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/>
                    </svg>
                </div>
                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Akurasi</span>
            </div>
            <div>
                <p class="text-3xl font-black text-white">{{ number_format($totalBobot * 100, 0) }}%</p>
                <p class="text-xs font-bold mt-1 {{ $totalBobot == 1 ? 'text-emerald-400' : 'text-rose-400' }}">
                    {{ $totalBobot == 1 ? 'TOTAL BOBOT VALID' : 'TOTAL BOBOT TIDAK VALID' }}
                </p>
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-8">
        <!-- Workflow Section -->
        <div class="lg:col-span-3 space-y-6">
            <div class="glass-card">
                <h3 class="font-bold text-white mb-8 border-b border-slate-700/50 pb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    Alur Kerja Sistem
                </h3>
                
                <div class="relative space-y-12">
                    <!-- Line -->
                    <div class="absolute left-6 top-2 bottom-2 w-0.5 bg-gradient-to-b from-indigo-500 via-purple-500 to-emerald-500 opacity-20"></div>

                    <!-- Step 1 -->
                    <div class="relative flex items-start gap-6 group">
                        <div class="w-12 h-12 rounded-xl bg-slate-900 border-2 border-indigo-500/50 flex items-center justify-center text-indigo-400 font-black z-10 group-hover:shadow-[0_0_15px_rgba(99,102,241,0.5)] transition-all">1</div>
                        <div class="flex-1 pt-1">
                            <h4 class="font-bold text-white group-hover:text-indigo-400 transition-colors">Konfigurasi Kriteria</h4>
                            <p class="text-xs text-slate-400 mt-1">Tentukan acuan penilaian dengan bobot total 100%.</p>
                            <a href="{{ route('kriteria.index') }}" class="inline-flex items-center gap-1 text-[10px] font-bold text-indigo-500 hover:text-indigo-400 uppercase tracking-widest mt-3 transition-colors">
                                Menuju Kriteria <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>

                    <!-- Step 2 -->
                    <div class="relative flex items-start gap-6 group">
                        <div class="w-12 h-12 rounded-xl bg-slate-900 border-2 border-purple-500/50 flex items-center justify-center text-purple-400 font-black z-10 group-hover:shadow-[0_0_15px_rgba(168,85,247,0.5)] transition-all">2</div>
                        <div class="flex-1 pt-1">
                            <h4 class="font-bold text-white group-hover:text-purple-400 transition-colors">Registrasi Alternatif</h4>
                            <p class="text-xs text-slate-400 mt-1">Input data siswa yang akan diseleksi dalam program.</p>
                            <a href="{{ route('siswa.index') }}" class="inline-flex items-center gap-1 text-[10px] font-bold text-purple-500 hover:text-purple-400 uppercase tracking-widest mt-3 transition-colors">
                                Kelola Siswa <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>

                    <!-- Step 3 -->
                    <div class="relative flex items-start gap-6 group">
                        <div class="w-12 h-12 rounded-xl bg-slate-900 border-2 border-emerald-500/50 flex items-center justify-center text-emerald-400 font-black z-10 group-hover:shadow-[0_0_15px_rgba(16,185,129,0.5)] transition-all">3</div>
                        <div class="flex-1 pt-1">
                            <h4 class="font-bold text-white group-hover:text-emerald-400 transition-colors">Evaluasi & Penilaian</h4>
                            <p class="text-xs text-slate-400 mt-1">Berikan skor pada masing-masing kriteria untuk tiap siswa.</p>
                            <a href="{{ route('penilaian.index') }}" class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-500 hover:text-emerald-400 uppercase tracking-widest mt-3 transition-colors">
                                Input Nilai <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>

                    <!-- Step 4 -->
                    <div class="relative flex items-start gap-6 group">
                        <div class="w-12 h-12 rounded-xl bg-slate-900 border-2 border-amber-500/50 flex items-center justify-center text-amber-400 font-black z-10 group-hover:shadow-[0_0_15px_rgba(245,158,11,0.5)] transition-all">4</div>
                        <div class="flex-1 pt-1">
                            <h4 class="font-bold text-white group-hover:text-amber-400 transition-colors">Hasil & Perangkingan</h4>
                            <p class="text-xs text-slate-400 mt-1">Sistem otomatis menghitung ranking terbaik metode SAW.</p>
                            <a href="{{ route('hasil.index') }}" class="inline-flex items-center gap-1 text-[10px] font-bold text-amber-500 hover:text-amber-400 uppercase tracking-widest mt-3 transition-colors">
                                Lihat Laporan <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Info & Tips -->
        <div class="lg:col-span-2 space-y-6">
            <div class="glass-card">
                <h3 class="font-bold text-white mb-4">Informasi Metode</h3>
                <div class="p-4 rounded-xl bg-slate-800/50 border border-slate-700/50 space-y-4">
                    <p class="text-xs text-slate-400 leading-relaxed italic">
                        "SAW sering juga dikenal istilah metode penjumlahan terbobot. Konsep dasar metode SAW adalah mencari penjumlahan terbobot dari rating kinerja pada setiap alternatif di semua kriteria."
                    </p>
                    <div class="pt-4 border-t border-slate-700/50">
                        <p class="text-[10px] font-bold text-indigo-400 uppercase tracking-tighter mb-2">Tips Optimal:</p>
                        <ul class="text-[11px] text-slate-300 space-y-2">
                            <li class="flex items-start gap-2">
                                <span class="text-emerald-400">●</span> Gunakan minimal 3 kriteria untuk hasil yang lebih akurat.
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-emerald-400">●</span> Pastikan seluruh siswa telah dinilai sebelum melihat laporan.
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="glass-card bg-indigo-500/10 border-indigo-500/20">
                <h3 class="font-bold text-indigo-400 mb-2">Bantuan Cepat</h3>
                <p class="text-xs text-slate-400 leading-relaxed">
                    Jika ada kendala dalam penggunaan sistem, silakan hubungi administrator IT sekolah atau periksa buku panduan penggunaan aplikasi SPK ini.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
