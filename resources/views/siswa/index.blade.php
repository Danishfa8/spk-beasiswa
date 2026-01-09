@extends('layouts.app')

@section('title', 'Data Siswa')
@section('page-title', 'Manajemen Siswa')
@section('page-description', 'Kelola data siswa sebagai alternatif penerima beasiswa')

@section('content')
<div class="space-y-6">
    <!-- Header Actions -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="glass-card flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-indigo-500/20 flex items-center justify-center text-indigo-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-slate-400 text-xs text-nowrap">Total Siswa Terdaftar</p>
                <p class="text-xl font-bold text-white">{{ count($siswa) }} Siswa</p>
            </div>
        </div>
        
        <div class="glass-card sm:col-span-1 lg:col-span-2 flex items-center justify-end">
            <button onclick="openModal('modal-add')" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white font-bold rounded-2xl transition-all duration-200 shadow-lg shadow-indigo-500/25">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Siswa Baru
            </button>
        </div>
    </div>

    <!-- Table -->
    <div class="glass-card !p-0 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-700/50 flex items-center justify-between bg-slate-800/30">
            <h3 class="font-bold text-white">Database Siswa</h3>
        </div>
        <div class="p-6">
            <div class="table-responsive">
                <table class="datatable w-full border-separate border-spacing-y-2">
                <thead>
                    <tr class="text-slate-400 text-xs uppercase tracking-wider">
                        <th class="px-4 py-2 font-semibold">Siswa</th>
                        <th class="px-4 py-2 font-semibold text-left">NISN</th>
                        <th class="px-4 py-2 font-semibold text-left">Kelas</th>
                        <th class="px-4 py-2 font-semibold text-left">Jurusan</th>
                        <th class="px-4 py-2 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    @foreach($siswa as $s)
                        <tr class="bg-slate-800/40 hover:bg-slate-800/60 transition-colors group">
                            <td class="px-4 py-4 rounded-l-xl">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold shadow-lg shadow-indigo-500/20">
                                        {{ strtoupper(substr($s->nama, 0, 1)) }}
                                    </div>
                                    <p class="font-medium text-white">{{ $s->nama }}</p>
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                <span class="px-3 py-1 rounded-lg bg-slate-700/50 text-slate-300 font-mono">
                                    {{ $s->nisn }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-slate-300">{{ $s->kelas }}</td>
                            <td class="px-4 py-4">
                                <span class="px-3 py-1 rounded-lg bg-indigo-500/10 text-indigo-400 border border-indigo-500/20">
                                    {{ $s->jurusan }}
                                </span>
                            </td>
                            <td class="px-4 py-4 rounded-r-xl">
                                <div class="flex items-center justify-end gap-2">
                                    <button onclick="openModal('modal-edit-{{ $s->id }}')" class="p-2 rounded-lg bg-indigo-500/10 text-indigo-400 hover:bg-indigo-500 hover:text-white transition-all shadow-sm" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </button>
                                    <form action="{{ route('siswa.destroy', $s) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn-delete p-2 rounded-lg bg-rose-500/10 text-rose-400 hover:bg-rose-500 hover:text-white transition-all shadow-sm" title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        <!-- Modal Edit -->
                        <div id="modal-edit-{{ $s->id }}" class="fixed inset-0 z-50 flex items-center justify-center hidden p-4">
                            <div class="absolute inset-0 bg-slate-950/80 backdrop-blur-md" onclick="closeModal('modal-edit-{{ $s->id }}')"></div>
                            <div class="glass-card w-full max-w-lg relative z-10 !p-0 shadow-2xl animate__animated animate__zoomIn animate__faster">
                                <div class="px-6 py-4 border-b border-slate-700/50 flex items-center justify-between bg-slate-800/50 rounded-t-2xl">
                                     <h3 class="font-bold text-white text-lg">Edit Data Siswa</h3>
                                    <button onclick="closeModal('modal-edit-{{ $s->id }}')" class="text-slate-400 hover:text-white">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                </div>
                                <form action="{{ route('siswa.update', $s) }}" method="POST" class="p-6 space-y-4">
                                    @csrf
                                    @method('PUT')
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div class="sm:col-span-2">
                                            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Nama Lengkap</label>
                                            <input type="text" name="nama" value="{{ old('nama', $s->nama) }}" required class="input-field" placeholder="Masukkan nama lengkap">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">NISN</label>
                                            <input type="text" name="nisn" value="{{ old('nisn', $s->nisn) }}" required class="input-field" placeholder="10 digit angka">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Kelas</label>
                                            <select name="kelas" required class="input-field">
                                                <option value="X" {{ $s->kelas == 'X' ? 'selected' : '' }}>Kelas X</option>
                                                <option value="XI" {{ $s->kelas == 'XI' ? 'selected' : '' }}>Kelas XI</option>
                                                <option value="XII" {{ $s->kelas == 'XII' ? 'selected' : '' }}>Kelas XII</option>
                                            </select>
                                        </div>
                                        <div class="sm:col-span-2">
                                            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Jurusan</label>
                                            <input type="text" name="jurusan" value="{{ old('jurusan', $s->jurusan) }}" required class="input-field" placeholder="Contoh: Rekayasa Perangkat Lunak">
                                        </div>
                                    </div>
                                    <div class="pt-4 text-right">
                                        <button type="submit" class="w-full btn-primary !py-3 font-bold">Update Data Siswa</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </tbody>
            </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Add -->
<div id="modal-add" class="fixed inset-0 z-50 flex items-center justify-center hidden p-4">
    <div class="absolute inset-0 bg-slate-950/80 backdrop-blur-md" onclick="closeModal('modal-add')"></div>
    <div class="glass-card w-full max-w-lg relative z-10 !p-0 shadow-2xl animate__animated animate__zoomIn animate__faster">
        <div class="px-6 py-4 border-b border-slate-700/50 flex items-center justify-between bg-slate-800/50 rounded-t-2xl">
            <h3 class="font-bold text-white text-lg">Hadirkan Siswa Baru</h3>
            <button onclick="closeModal('modal-add')" class="text-slate-400 hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <form action="{{ route('siswa.store') }}" method="POST" class="p-6 space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Nama Lengkap</label>
                    <input type="text" name="nama" value="{{ old('nama') }}" required class="input-field" placeholder="Masukkan nama lengkap">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">NISN</label>
                    <input type="text" name="nisn" value="{{ old('nisn') }}" required class="input-field" placeholder="10 digit angka">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Kelas</label>
                    <select name="kelas" required class="input-field">
                        <option value="">Pilih Kelas</option>
                        <option value="X" {{ old('kelas') == 'X' ? 'selected' : '' }}>Kelas X</option>
                        <option value="XI" {{ old('kelas') == 'XI' ? 'selected' : '' }}>Kelas XI</option>
                        <option value="XII" {{ old('kelas') == 'XII' ? 'selected' : '' }}>Kelas XII</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Jurusan</label>
                    <input type="text" name="jurusan" value="{{ old('jurusan') }}" required class="input-field" placeholder="Contoh: Teknik Komputer Jaringan">
                </div>
            </div>
            <div class="pt-4">
                <button type="submit" class="w-full btn-primary !py-3 font-bold">Simpan Data Siswa</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openModal(id) {
        $(`#${id}`).removeClass('hidden').addClass('flex');
    }

    function closeModal(id) {
        $(`#${id}`).addClass('hidden').removeClass('flex');
    }

    @if ($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Gagal Menyimpan',
            text: "{{ $errors->first() }}",
            background: '#1e293b',
            color: '#fff'
        });
    @endif
</script>
@endpush
@endsection

