@extends('layouts.app')

@section('title', 'Penilaian')
@section('page-title', 'Input Penilaian')
@section('page-description', 'Masukkan nilai setiap siswa untuk masing-masing kriteria')

@section('content')
<div class="space-y-6">
    @if(count($siswa) === 0 || count($kriteria) === 0)
        <div class="rounded-2xl bg-gradient-to-br from-amber-500/10 to-orange-500/10 border border-amber-500/20 p-8 text-center">
            <div class="w-16 h-16 rounded-full bg-amber-500/20 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-white mb-2">Data Belum Lengkap</h3>
            <p class="text-slate-400 mb-4">
                @if(count($siswa) === 0 && count($kriteria) === 0)
                    Tambahkan data kriteria dan siswa terlebih dahulu.
                @elseif(count($siswa) === 0)
                    Tambahkan data siswa terlebih dahulu.
                @else
                    Tambahkan data kriteria terlebih dahulu.
                @endif
            </p>
            <div class="flex items-center justify-center gap-4">
                @if(count($kriteria) === 0)
                    <a href="{{ route('kriteria.index') }}" class="px-5 py-2 bg-indigo-500 hover:bg-indigo-600 text-white rounded-xl transition-colors">
                        Kelola Kriteria
                    </a>
                @endif
                @if(count($siswa) === 0)
                    <a href="{{ route('siswa.index') }}" class="px-5 py-2 bg-purple-500 hover:bg-purple-600 text-white rounded-xl transition-colors">
                        Kelola Siswa
                    </a>
                @endif
            </div>
        </div>
    @else
        <form action="{{ route('penilaian.store') }}" method="POST">
            @csrf
            
            <!-- Matrix Table -->
            <div class="glass-card !p-0 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-700/50 flex items-center justify-between bg-slate-800/30">
                    <div>
                        <h3 class="font-bold text-white">Matriks Keputusan</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Berikan penilaian untuk setiap siswa</p>
                    </div>
                    <div class="flex items-center gap-4 text-xs">
                        <div class="flex items-center gap-1.5 text-emerald-400">
                            <div class="w-2 h-2 rounded-full bg-emerald-400"></div> Benefit
                        </div>
                        <div class="flex items-center gap-1.5 text-rose-400">
                            <div class="w-2 h-2 rounded-full bg-rose-400"></div> Cost
                        </div>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full border-separate border-spacing-0">
                        <thead>
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider sticky left-0 bg-slate-900 z-10 border-b border-slate-800">Siswa</th>
                                @foreach($kriteria as $k)
                                    <th class="px-4 py-4 text-center text-xs font-semibold text-slate-400 uppercase tracking-wider border-b border-slate-800 min-w-[140px]">
                                        <div class="flex flex-col items-center gap-1">
                                            <span class="px-2 py-0.5 rounded bg-indigo-500/10 text-indigo-400 border border-indigo-500/20">{{ $k->kode }}</span>
                                            <span class="text-slate-500 font-normal truncate max-w-[120px]" title="{{ $k->nama }}">{{ $k->nama }}</span>
                                        </div>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800">
                            @foreach($siswa as $s)
                                <tr class="hover:bg-slate-800/30 transition-colors">
                                    <td class="px-6 py-4 sticky left-0 bg-slate-900/95 backdrop-blur-sm z-10 border-r border-slate-800">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-xs ring-2 ring-indigo-500/20">
                                                {{ strtoupper(substr($s->nama, 0, 1)) }}
                                            </div>
                                            <div>
                                                <p class="font-medium text-white text-sm truncate max-w-[150px]">{{ $s->nama }}</p>
                                                <p class="text-[10px] text-slate-500 font-mono">{{ $s->nisn }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    @foreach($kriteria as $k)
                                        <td class="px-3 py-4">
                                            @php
                                                $isCurrency = str_contains(strtolower($k->nama), 'penghasilan') || str_contains(strtolower($k->nama), 'pendapatan');
                                            @endphp
                                            <input type="{{ $isCurrency ? 'text' : 'number' }}" 
                                                   name="nilai[{{ $s->id }}][{{ $k->id }}]" 
                                                   value="{{ $penilaian[$s->id][$k->id] ?? '' }}"
                                                   @if(!$isCurrency) step="0.01" @endif
                                                   placeholder="0"
                                                   class="w-full px-3 py-2 rounded-lg bg-slate-800/50 border border-slate-700/50 text-white text-center placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 transition-all font-mono text-sm {{ $isCurrency ? 'currency-mask' : '' }}">
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Submit -->
            <div class="flex items-center justify-end gap-4">
                <button type="submit" class="w-full sm:w-auto px-8 py-4 bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white font-bold rounded-2xl transition-all duration-200 shadow-lg shadow-indigo-500/25 flex items-center justify-center gap-2 group">
                    <span>Simpan Semua Penilaian</span>
                    <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </button>
            </div>
        </form>
    @endif
</div>
@endsection
