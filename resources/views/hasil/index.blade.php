@extends('layouts.app')

@section('title', 'Hasil & Laporan')
@section('page-title', 'Hasil Seleksi')
@section('page-description', 'Finalisasi perangkingan dan penetapan penerima beasiswa')

@section('content')
<div class="space-y-8">
    @if(count($ranking) === 0)
        <div class="glass-card p-12 text-center text-slate-400">
            <div class="w-16 h-16 rounded-full bg-slate-800 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <p class="font-bold text-white text-lg">Basis Data Kosong</p>
            <p class="text-sm">Silakan lakukan penilaian terlebih dahulu di menu Penilaian.</p>
        </div>
    @else
        <!-- Filter and Action Row -->
        <div class="flex flex-col lg:flex-row gap-6">
            <div class="glass-card flex-1 !p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
                <form action="{{ route('hasil.index') }}" method="GET" class="flex flex-wrap items-center gap-4">
                    <label for="kuota" class="text-sm font-bold text-slate-400 uppercase tracking-wider">Kuota Beasiswa:</label>
                    <div class="relative group">
                        <input type="number" id="kuota" name="kuota" 
                               value="{{ $kuota }}" min="1" max="{{ count($ranking) }}"
                               class="w-32 px-4 py-2 rounded-xl bg-slate-800/80 border border-slate-700/50 text-white font-bold text-center focus:ring-2 focus:ring-indigo-500/50 transition-all outline-none">
                    </div>
                    <button type="submit" class="p-2.5 rounded-xl bg-indigo-500 hover:bg-indigo-600 text-white transition-all shadow-lg shadow-indigo-500/25">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                    </button>
                    <p class="text-xs text-slate-500 font-medium italic">Menampilkan {{ $kuota }} kandidat terbaik</p>
                </form>

                <a href="{{ route('hasil.cetak', ['kuota' => $kuota]) }}" target="_blank" class="inline-flex items-center gap-2 px-6 py-3 bg-emerald-500/10 hover:bg-emerald-500 text-emerald-400 hover:text-white font-bold rounded-2xl border border-emerald-500/20 transition-all group">
                    <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    Cetak Laporan Resmi
                </a>
            </div>
        </div>

        <!-- Metric Overview -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="glass-card flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-emerald-500/20 flex items-center justify-center text-emerald-400 shadow-lg shadow-emerald-500/10">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <h4 class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Kandidat Terpilih</h4>
                    <p class="text-2xl font-black text-white leading-none mt-1">{{ $kuota }} <span class="text-xs font-normal text-slate-500">Siswa</span></p>
                </div>
            </div>
            <div class="glass-card flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-indigo-500/20 flex items-center justify-center text-indigo-400 shadow-lg shadow-indigo-500/10">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <div>
                    <h4 class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Total Partisipan</h4>
                    <p class="text-2xl font-black text-white leading-none mt-1">{{ count($ranking) }} <span class="text-xs font-normal text-slate-500">Siswa</span></p>
                </div>
            </div>
            <div class="glass-card flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-rose-500/20 flex items-center justify-center text-rose-400 shadow-lg shadow-rose-500/10">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <h4 class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Belum Terakomodasi</h4>
                    <p class="text-2xl font-black text-white leading-none mt-1">{{ count($ranking) - $kuota }} <span class="text-xs font-normal text-slate-500">Siswa</span></p>
                </div>
            </div>
        </div>

        <!-- Data Table -->
        <div class="glass-card !p-0 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-700/50 bg-slate-800/30">
                <h3 class="font-bold text-white uppercase tracking-wider text-sm">Tabel Hasil Seleksi Akhir</h3>
            </div>
            <div class="p-6">
                <table class="datatable w-full border-separate border-spacing-y-2">
                    <thead>
                        <tr class="text-slate-400 text-[10px] uppercase tracking-widest">
                            <th class="px-4 py-2 text-center w-20">Rank</th>
                            <th class="px-4 py-2 text-left">Nama Lengkap</th>
                            <th class="px-4 py-2 text-left">NISN</th>
                            <th class="px-4 py-2 text-left">Pendidikan</th>
                            <th class="px-4 py-2 text-center">Skor SAW</th>
                            <th class="px-4 py-2 text-right">Status Akhir</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        @foreach($ranking as $r)
                            @php $isWinner = $r['status'] === 'Lolos'; @endphp
                            <tr class="bg-slate-800/40 hover:bg-slate-800/60 transition-all group">
                                <td class="px-4 py-4 rounded-l-xl text-center">
                                    <div class="flex items-center justify-center">
                                        @if($r['rank'] === 1)
                                            <span class="w-10 h-10 rounded-xl bg-amber-500/20 text-amber-500 flex items-center justify-center font-black shadow-lg shadow-amber-500/10">1</span>
                                        @elseif($r['rank'] === 2)
                                            <span class="w-8 h-8 rounded-lg bg-slate-400/20 text-slate-300 flex items-center justify-center font-bold">2</span>
                                        @elseif($r['rank'] === 3)
                                            <span class="w-8 h-8 rounded-lg bg-orange-600/20 text-orange-400 flex items-center justify-center font-bold">3</span>
                                        @else
                                            <span class="text-slate-500 font-bold font-mono">{{ $r['rank'] }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-4 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-xs">
                                            {{ strtoupper(substr($r['siswa']->nama, 0, 1)) }}
                                        </div>
                                        <p class="font-bold text-white group-hover:text-indigo-400 transition-colors">{{ $r['siswa']->nama }}</p>
                                    </div>
                                </td>
                                <td class="px-4 py-4 font-mono text-slate-400">{{ $r['siswa']->nisn }}</td>
                                <td class="px-4 py-4">
                                    <p class="text-white text-xs font-semibold">{{ $r['siswa']->kelas }}</p>
                                    <p class="text-[10px] text-slate-500 truncate max-w-[120px]">{{ $r['siswa']->jurusan }}</p>
                                </td>
                                <td class="px-4 py-4 text-center">
                                    <span class="px-3 py-1.5 rounded-lg bg-indigo-500/10 text-indigo-400 font-black border border-indigo-500/20">
                                        {{ number_format($r['nilai'], 4) }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 rounded-r-xl text-right">
                                    @if($isWinner)
                                        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-500 text-white text-xs font-black shadow-lg shadow-emerald-500/30">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            TERPILIH
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-700/50 text-slate-400 text-xs font-bold border border-slate-700/50">
                                            TIDAK LOLOS
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
