@extends('layouts.app')

@section('title', 'Kriteria')
@section('page-title', 'Kelola Kriteria')
@section('page-description', 'Manajemen kriteria penilaian beasiswa')

@section('content')
<div class="space-y-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Total Kriteria -->
        <div class="glass-card">
            <div class="flex items-center gap-4">
                <div class="p-3 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <div>
                    <p class="text-slate-400 text-xs uppercase tracking-wider font-semibold">Total Kriteria</p>
                    <p id="kriteria-count" class="text-2xl font-bold text-white">{{ count($kriteria) }}</p>
                </div>
            </div>
        </div>

        <!-- Total Bobot -->
        <div class="glass-card">
            <div class="flex items-center gap-4">
                <div id="bobot-icon" class="p-3 rounded-xl {{ $totalBobot >= 0.99 && $totalBobot <= 1.01 ? 'bg-gradient-to-br from-emerald-500 to-green-600' : 'bg-gradient-to-br from-amber-500 to-orange-600' }}">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/>
                    </svg>
                </div>
                <div>
                    <p class="text-slate-400 text-xs uppercase tracking-wider font-semibold">Total Bobot</p>
                    <p id="total-bobot" class="text-2xl font-bold {{ $totalBobot >= 0.99 && $totalBobot <= 1.01 ? 'text-emerald-400' : 'text-amber-400' }}">{{ number_format($totalBobot, 2) }}</p>
                </div>
            </div>
            <p id="bobot-warning" class="mt-2 text-xs {{ $totalBobot >= 0.99 && $totalBobot <= 1.01 ? 'text-emerald-400' : 'text-amber-400' }}">
                {{ $totalBobot >= 0.99 && $totalBobot <= 1.01 ? '✓ Total bobot valid (= 1.00)' : '⚠ Total bobot harus = 1.00' }}
            </p>
        </div>

        <!-- Add Button -->
        <div class="glass-card flex items-center justify-center">
            <button onclick="openAddModal()" class="btn-primary w-full !py-3 font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                Tambah Kriteria
            </button>
        </div>
    </div>

    <!-- Kriteria Table -->
    <div class="glass-card !p-0">
        <div class="px-6 py-4 border-b border-slate-700/50">
            <h3 class="font-bold text-white">Daftar Kriteria</h3>
        </div>
        <div class="p-6">
            <div class="table-responsive">
                <table id="kriteria-table" class="w-full border-separate border-spacing-y-2">
                    <thead>
                        <tr class="text-slate-400 text-xs uppercase tracking-wider">
                            <th class="px-4 py-2 font-semibold text-center">Kode</th>
                            <th class="px-4 py-2 font-semibold text-left">Nama Kriteria</th>
                            <th class="px-4 py-2 font-semibold text-center">Bobot</th>
                            <th class="px-4 py-2 font-semibold text-center">Jenis</th>
                            <th class="px-4 py-2 font-semibold text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="kriteria-tbody">
                        @forelse($kriteria as $k)
                        <tr id="row-{{ $k->id }}" class="bg-slate-800/50 rounded-xl">
                            <td class="px-4 py-4 rounded-l-xl text-center font-mono text-indigo-400 font-bold">{{ $k->kode }}</td>
                            <td class="px-4 py-4 text-white font-medium">{{ $k->nama }}</td>
                            <td class="px-4 py-4 text-center">
                                <span class="bobot-value px-3 py-1 rounded-full bg-indigo-500/20 text-indigo-400 font-bold">{{ number_format($k->bobot, 2) }}</span>
                            </td>
                            <td class="px-4 py-4 text-center">
                                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase {{ $k->jenis === 'benefit' ? 'bg-emerald-500/20 text-emerald-400' : 'bg-rose-500/20 text-rose-400' }}">
                                    {{ $k->jenis }}
                                </span>
                            </td>
                            <td class="px-4 py-4 rounded-r-xl text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <button onclick="openEditModal({{ json_encode($k) }})" class="p-2 rounded-lg bg-indigo-500/20 text-indigo-400 hover:bg-indigo-500/40 transition-colors" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </button>
                                    <button class="btn-delete p-2 rounded-lg bg-rose-500/20 text-rose-400 hover:bg-rose-500/40 transition-colors" data-id="{{ $k->id }}" data-kode="{{ $k->kode }}" title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr id="empty-row">
                            <td colspan="5" class="text-center py-8 text-slate-500">Belum ada kriteria. Klik "Tambah Kriteria" untuk memulai.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Add/Edit -->
<div id="modal-kriteria" class="fixed inset-0 z-50 flex items-center justify-center hidden p-4">
    <div class="absolute inset-0 bg-slate-950/80 backdrop-blur-md" onclick="closeModal()"></div>
    <div class="glass-card w-full max-w-md relative z-10 !p-0 shadow-2xl">
        <div class="px-6 py-4 border-b border-slate-700/50 flex items-center justify-between bg-slate-800/50 rounded-t-2xl">
            <h3 id="modal-title" class="font-bold text-white text-lg">Tambah Kriteria</h3>
            <button onclick="closeModal()" class="text-slate-400 hover:text-white transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <form id="form-kriteria" class="p-6 space-y-4">
            <input type="hidden" id="kriteria-id" name="id">
            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Kode Kriteria</label>
                <input type="text" name="kode" id="kriteria-kode" required class="input-field" placeholder="C1, C2, dst">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Nama Kriteria</label>
                <input type="text" name="nama" id="kriteria-nama" required class="input-field" placeholder="Contoh: Penghasilan Orang Tua">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Bobot (0-1)</label>
                    <input type="number" step="0.01" min="0" max="1" name="bobot" id="kriteria-bobot" required class="input-field" placeholder="0.25">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Jenis</label>
                    <select name="jenis" id="kriteria-jenis" required class="input-field">
                        <option value="benefit">Benefit</option>
                        <option value="cost">Cost</option>
                    </select>
                </div>
            </div>
            <div class="pt-4">
                <button type="submit" id="btn-submit" class="w-full btn-primary !py-3 font-bold">Simpan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
const CSRF_TOKEN = '{{ csrf_token() }}';
let isEditMode = false;

// Modal Functions
function openAddModal() {
    isEditMode = false;
    $('#modal-title').text('Tambah Kriteria');
    $('#btn-submit').text('Simpan Kriteria');
    $('#form-kriteria')[0].reset();
    $('#kriteria-id').val('');
    $('#kriteria-kode').prop('readonly', false).removeClass('opacity-50 cursor-not-allowed');
    $('#modal-kriteria').removeClass('hidden').addClass('flex');
}

function openEditModal(kriteria) {
    isEditMode = true;
    $('#modal-title').text('Edit Kriteria');
    $('#btn-submit').text('Update Kriteria');
    $('#kriteria-id').val(kriteria.id);
    $('#kriteria-kode').val(kriteria.kode).prop('readonly', true).addClass('opacity-50 cursor-not-allowed');
    $('#kriteria-nama').val(kriteria.nama);
    $('#kriteria-bobot').val(kriteria.bobot);
    $('#kriteria-jenis').val(kriteria.jenis);
    $('#modal-kriteria').removeClass('hidden').addClass('flex');
}

function closeModal() {
    $('#modal-kriteria').addClass('hidden').removeClass('flex');
}

// Update Total Bobot Display
function updateTotalBobot(totalBobot) {
    const isValid = Math.abs(totalBobot - 1.0) < 0.01;
    $('#total-bobot').text(totalBobot.toFixed(2))
        .toggleClass('text-emerald-400', isValid)
        .toggleClass('text-amber-400', !isValid);
    $('#bobot-icon')
        .toggleClass('bg-gradient-to-br from-emerald-500 to-green-600', isValid)
        .toggleClass('bg-gradient-to-br from-amber-500 to-orange-600', !isValid);
    $('#bobot-warning')
        .toggleClass('text-emerald-400', isValid)
        .toggleClass('text-amber-400', !isValid)
        .html(isValid ? '✓ Total bobot valid (= 1.00)' : '⚠ Total bobot harus = 1.00');
}

function updateCount() {
    $('#kriteria-count').text($('#kriteria-tbody tr:not(#empty-row)').length);
}

// Toast notification
function showToast(icon, title) {
    Swal.fire({
        icon, title, toast: true, position: 'top-end',
        showConfirmButton: false, timer: 3000,
        background: '#1e293b', color: '#fff'
    });
}

// Form Submit (Add/Edit)
$('#form-kriteria').on('submit', function(e) {
    e.preventDefault();
    
    const id = $('#kriteria-id').val();
    const url = isEditMode ? `/kriteria/${id}` : '/kriteria';
    const method = isEditMode ? 'PUT' : 'POST';
    
    $.ajax({
        url, type: 'POST', dataType: 'json',
        headers: { 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' },
        data: { 
            ...Object.fromEntries(new FormData(this)),
            _method: method
        },
        success: function(res) {
            if (res.success) {
                closeModal();
                showToast('success', res.message);
                updateTotalBobot(res.totalBobot);
                location.reload(); // Reload to refresh table
            }
        },
        error: function(xhr) {
            showToast('error', xhr.responseJSON?.message || 'Terjadi kesalahan');
        }
    });
});

// Delete
$(document).on('click', '.btn-delete', function() {
    const id = $(this).data('id');
    const kode = $(this).data('kode');
    
    Swal.fire({
        title: 'Hapus Kriteria?',
        html: `Anda yakin ingin menghapus <strong>${kode}</strong>?<br><small class="text-rose-400">Data akan dihapus permanen.</small>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        background: '#1e293b',
        color: '#fff'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/kriteria/${id}`,
                type: 'DELETE',
                dataType: 'json',
                headers: { 'X-CSRF-TOKEN': CSRF_TOKEN, 'Accept': 'application/json' },
                success: function(res) {
                    if (res.success) {
                        $(`#row-${id}`).fadeOut(300, function() {
                            $(this).remove();
                            updateCount();
                            if ($('#kriteria-tbody tr').length === 0) {
                                $('#kriteria-tbody').html('<tr id="empty-row"><td colspan="5" class="text-center py-8 text-slate-500">Belum ada kriteria.</td></tr>');
                            }
                        });
                        updateTotalBobot(res.totalBobot);
                        showToast('success', res.message);
                    }
                },
                error: function(xhr) {
                    showToast('error', xhr.responseJSON?.message || 'Gagal menghapus');
                }
            });
        }
    });
});
</script>
@endpush
@endsection
