@extends('layouts.app')

@section('title', 'Perhitungan SAW')
@section('page-title', 'Perhitungan SAW')
@section('page-description', 'Proses perhitungan menggunakan metode Simple Additive Weighting')

@section('content')
<div class="space-y-12">
    @if(count($siswa) === 0 || count($kriteria) === 0)
        <div class="glass-card p-12 text-center">
            <div class="w-20 h-20 rounded-full bg-amber-500/10 flex items-center justify-center mx-auto mb-6 text-amber-500">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <h3 class="text-xl font-bold text-white mb-2">Data Belum Lengkap</h3>
            <p class="text-slate-400">Silakan lengkapi data kriteria, siswa, dan penilaian terlebih dahulu.</p>
        </div>
    @else
        <!-- Step 1: Matriks Keputusan -->
        <div class="glass-card !p-0 overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-700/50 bg-slate-800/30 flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-indigo-500/20 flex items-center justify-center text-indigo-400 font-bold border border-indigo-500/20">1</div>
                <div>
                    <h3 class="font-bold text-white">Matriks Keputusan (X)</h3>
                    <p class="text-xs text-slate-400">Nilai awal alternatif terhadap kriteria</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="text-slate-400 text-[10px] uppercase tracking-widest border-b border-slate-800">
                            <th class="px-6 py-4 text-left font-semibold sticky left-0 bg-slate-900">Alternatif</th>
                            @foreach($kriteria as $k)
                                <th class="px-4 py-4 text-center font-semibold min-w-[120px]">
                                    {{ $k->kode }}
                                    <span class="block text-slate-600 font-normal mt-0.5">(W={{ $k->bobot }})</span>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-slate-800">
                        @foreach($siswa as $s)
                            <tr class="hover:bg-slate-800/30 transition-colors">
                                <td class="px-6 py-4 font-medium text-white sticky left-0 bg-slate-900/95 backdrop-blur-sm border-r border-slate-800">{{ $s->nama }}</td>
                                @foreach($kriteria as $k)
                                    @php
                                        $val = $matrix[$s->id][$k->id] ?? 0;
                                        $isCurrency = str_contains(strtolower($k->nama), 'penghasilan') || str_contains(strtolower($k->nama), 'pendapatan');
                                    @endphp
                                    <td class="px-4 py-4 text-center font-mono {{ $isCurrency ? 'text-indigo-400' : 'text-slate-300' }}">
                                        @if($isCurrency)
                                            Rp. {{ number_format($val, 0, ',', '.') }}
                                        @else
                                            {{ $val }}
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                        <tr class="bg-indigo-500/5 font-bold text-xs uppercase tracking-wider">
                            <td class="px-6 py-4 text-emerald-400 sticky left-0 bg-slate-900/95">Nilai Maksimal</td>
                            @foreach($kriteria as $k)
                                <td class="px-4 py-4 text-center text-emerald-400 font-mono">
                                    @if(str_contains(strtolower($k->nama), 'penghasilan') || str_contains(strtolower($k->nama), 'pendapatan'))
                                        Rp. {{ number_format($max[$k->id] ?? 0, 0, ',', '.') }}
                                    @else
                                        {{ $max[$k->id] ?? 0 }}
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                        <tr class="bg-rose-500/5 font-bold text-xs uppercase tracking-wider">
                            <td class="px-6 py-4 text-rose-400 sticky left-0 bg-slate-900/95">Nilai Minimal</td>
                            @foreach($kriteria as $k)
                                <td class="px-4 py-4 text-center text-rose-400 font-mono">
                                    @if(str_contains(strtolower($k->nama), 'penghasilan') || str_contains(strtolower($k->nama), 'pendapatan'))
                                        Rp. {{ number_format($min[$k->id] ?? 0, 0, ',', '.') }}
                                    @else
                                        {{ $min[$k->id] ?? 0 }}
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Step 2: Matriks Normalisasi -->
        <div class="glass-card !p-0 overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-700/50 bg-slate-800/30 flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-purple-500/20 flex items-center justify-center text-purple-400 font-bold border border-purple-500/20">2</div>
                <div>
                    <h3 class="font-bold text-white">Matriks Normalisasi (R)</h3>
                    <p class="text-xs text-slate-400">Hasil normalisasi berdasarkan kriteria Benefit & Cost</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="text-slate-400 text-[10px] uppercase tracking-widest border-b border-slate-800">
                            <th class="px-6 py-4 text-left font-semibold sticky left-0 bg-slate-900">Alternatif</th>
                            @foreach($kriteria as $k)
                                <th class="px-4 py-4 text-center font-semibold min-w-[120px]">
                                    {{ $k->kode }}
                                    <span class="block mt-1 font-bold {{ $k->jenis === 'benefit' ? 'text-emerald-500' : 'text-rose-500' }}">
                                        {{ $k->jenis }}
                                    </span>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-slate-800 font-mono">
                        @foreach($siswa as $s)
                            <tr class="hover:bg-slate-800/30 transition-colors">
                                <td class="px-6 py-4 font-medium text-white sticky left-0 bg-slate-900/95 backdrop-blur-sm border-r border-slate-800 font-sans">{{ $s->nama }}</td>
                                @foreach($kriteria as $k)
                                    <td class="px-4 py-4 text-center text-slate-300">
                                        {{ number_format($normalized[$s->id][$k->id] ?? 0, 4) }}
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Step 3: Nilai Preferensi -->
        <div class="glass-card !p-0 overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-700/50 bg-slate-800/30 flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-emerald-500/20 flex items-center justify-center text-emerald-400 font-bold border border-emerald-500/20">3</div>
                <div>
                    <h3 class="font-bold text-white">Nilai Preferensi (V) & Ranking</h3>
                    <p class="text-xs text-slate-400">V = Σ (W × R)</p>
                </div>
            </div>
            <div class="p-6">
                <table class="datatable w-full border-separate border-spacing-y-2">
                    <thead>
                        <tr class="text-slate-400 text-[10px] uppercase tracking-widest">
                            <th class="px-4 py-2 text-center w-20">Rank</th>
                            <th class="px-4 py-2 text-left">Alternatif</th>
                            <th class="px-4 py-2 text-center">Detail Perhitungan (W × R)</th>
                            <th class="px-4 py-2 text-right">Nilai Akhir (V)</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        @foreach($ranking as $r)
                            @php
                                $isTop = $r['rank'] <= 3;
                            @endphp
                            <tr class="{{ $isTop ? 'bg-indigo-500/10' : 'bg-slate-800/30' }} hover:bg-slate-800/60 transition-all group">
                                <td class="px-4 py-4 rounded-l-xl text-center">
                                    @if($r['rank'] === 1)
                                        <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-gradient-to-br from-amber-300 to-amber-600 text-slate-900 font-bold shadow-lg shadow-amber-500/30">1</span>
                                    @elseif($r['rank'] === 2)
                                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gradient-to-br from-slate-200 to-slate-400 text-slate-800 font-bold shadow-lg shadow-slate-400/20">2</span>
                                    @elseif($r['rank'] === 3)
                                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gradient-to-br from-orange-400 to-orange-700 text-orange-50 font-bold shadow-lg shadow-orange-600/20">3</span>
                                    @else
                                        <span class="text-slate-500 font-bold font-mono">{{ $r['rank'] }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4">
                                    <p class="font-bold text-white">{{ $r['siswa']->nama }}</p>
                                    <p class="text-[10px] text-slate-500 mt-0.5">{{ $r['siswa']->nisn }}</p>
                                </td>
                                <td class="px-4 py-4">
                                    <div class="flex flex-wrap justify-center gap-1.5 font-mono text-[10px]">
                                        @foreach($kriteria as $k)
                                            <span class="px-1.5 py-0.5 rounded bg-slate-800 text-slate-400 border border-slate-700">
                                                {{ $k->kode }}: {{ number_format($k->bobot * ($normalized[$r['siswa']->id][$k->id] ?? 0), 3) }}
                                            </span>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="px-4 py-4 rounded-r-xl text-right">
                                    <span class="px-4 py-2 rounded-xl bg-indigo-500 text-white font-bold shadow-lg shadow-indigo-500/40">
                                        {{ number_format($r['nilai'], 4) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row items-center justify-between gap-6 pt-4">
            <div class="flex items-center gap-2 text-slate-500 text-sm italic">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Perhitungan otomatis disesuaikan dengan data terbaru.
            </div>
            <a href="{{ route('hasil.index') }}" class="w-full sm:w-auto px-8 py-4 bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white font-bold rounded-2xl transition-all duration-200 shadow-xl shadow-indigo-500/30 flex items-center justify-center gap-3 group">
                <span>Lanjut ke Hasil Perangkingan</span>
                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </a>
        </div>
    @endif
</div>
@endsection
