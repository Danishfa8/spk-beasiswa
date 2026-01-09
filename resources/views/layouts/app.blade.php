<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SPK Beasiswa') - SAW Method</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- DataTables & Responsive (Basic - No Tailwind) -->
    <link rel="stylesheet" href="https://cdn.datatables.net/2.0.0/css/dataTables.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.0/css/responsive.dataTables.min.css">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        * { font-family: 'Inter', sans-serif; }
        
        /* ================================================
           DATATABLE DARK THEME - COMPLETE OVERRIDE
           ================================================ */
        
        /* Container */
        .dt-container { 
            color: #94a3b8 !important; 
            font-size: 0.875rem !important;
            background: transparent !important;
        }
        
        /* Info text, Search label, Length label */
        .dt-info, .dt-search label, .dt-length label { 
            color: #94a3b8 !important; 
            font-weight: 500 !important;
        }
        
        /* Search Box */
        .dt-search { margin-bottom: 1.5rem !important; }
        .dt-search input {
            background-color: #1e293b !important;
            border: 1px solid #334155 !important;
            border-radius: 0.75rem !important;
            color: #ffffff !important;
            padding: 0.625rem 1rem !important;
            margin-left: 0.75rem !important;
            outline: none !important;
        }
        .dt-search input:focus {
            border-color: #6366f1 !important;
            box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.2) !important;
        }
        .dt-search input::placeholder { color: #475569 !important; }
        
        /* Length Menu */
        .dt-length { margin-bottom: 1.5rem !important; }
        .dt-length select {
            background-color: #1e293b !important;
            border: 1px solid #334155 !important;
            border-radius: 0.75rem !important;
            color: #ffffff !important;
            padding: 0.5rem 2rem 0.5rem 1rem !important;
            margin-left: 0.5rem !important;
            margin-right: 0.5rem !important;
            outline: none !important;
            cursor: pointer !important;
        }
        .dt-length select:focus {
            border-color: #6366f1 !important;
        }
        
        /* ================================================
           PAGINATION - ULTRA DARK & HIGH CONTRAST
           ================================================ */
        /* ================================================
           CUSTOM DATATABLE PAGINATION - DARK MODE ELITE
           ================================================ */
        .dt-paging, .dataTables_paginate {
            margin-top: 2rem !important;
            display: flex !important;
            justify-content: flex-end !important;
            gap: 4px !important;
        }

        /* Base Button Style */
        .dt-paging .dt-paging-button, 
        .dataTables_paginate .paginate_button {
            padding: 0.6rem 1.1rem !important;
            margin: 0 !important;
            border-radius: 8px !important; /* Consistent 8px radius */
            font-size: 0.875rem !important;
            font-weight: 600 !important;
            transition: all 0.2s ease-in-out !important;
            cursor: pointer !important;
            background-color: #1e293b !important; /* Dark slate background */
            background-image: none !important;
            border: 1px solid #334155 !important;
            color: #e2e8f0 !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            text-decoration: none !important;
        }

        /* Hover State for Inactive Buttons */
        .dt-paging .dt-paging-button:hover:not(.current):not(.disabled),
        .dataTables_paginate .paginate_button:hover:not(.current):not(.disabled) {
            background-color: #2d3748 !important; /* Subtle dark grayish blue */
            border-color: #4a5568 !important;
            color: #ffffff !important;
        }

        /* Active State - PURPLE WITH GLOW */
        .dt-paging .dt-paging-button.current,
        .dataTables_paginate .paginate_button.current {
            background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%) !important;
            border-color: #818cf8 !important;
            color: #ffffff !important;
            font-weight: 700 !important;
            box-shadow: 0 0 15px rgba(99, 102, 241, 0.4), 0 4px 6px -1px rgba(0, 0, 0, 0.1) !important; /* Glow Effect */
            cursor: default !important;
        }

        /* Disabled State - READABLE BUT INACTIVE */
        .dt-paging .dt-paging-button.disabled,
        .dataTables_paginate .paginate_button.disabled,
        .dt-paging .dt-paging-button.disabled:hover,
        .dataTables_paginate .paginate_button.disabled:hover,
        .dt-paging .dt-paging-button.disabled:active,
        .dataTables_paginate .paginate_button.disabled:active {
            background-color: #2d3748 !important; /* Lighter contrast background */
            background-image: none !important;
            border-color: #4a5568 !important;
            color: #6c757d !important; /* Light gray text */
            cursor: not-allowed !important;
            opacity: 1 !important;
            box-shadow: none !important;
            transform: none !important;
            pointer-events: none !important;
        }
        
        /* Force text color for all child elements in disabled buttons */
        .dt-paging .dt-paging-button.disabled *,
        .dataTables_paginate .paginate_button.disabled *,
        .dt-paging .dt-paging-button.disabled span,
        .dataTables_paginate .paginate_button.disabled span,
        .dt-paging .dt-paging-button.disabled a,
        .dataTables_paginate .paginate_button.disabled a {
            color: #6c757d !important;
        }
        
        /* ================================================
           TABLE STRUCTURE
           ================================================ */
        .table-responsive { 
            width: 100%; 
            overflow-x: auto; 
            -webkit-overflow-scrolling: touch; 
        }
        
        table.dataTable { 
            border-collapse: separate !important; 
            border-spacing: 0 8px !important; 
            width: 100% !important;
            background: transparent !important;
        }
        
        table.dataTable thead th { 
            border-bottom: none !important; 
            background: transparent !important;
            color: #64748b !important; 
            text-transform: uppercase; 
            font-size: 0.7rem; 
            letter-spacing: 0.1em; 
            font-weight: 700;
            padding: 12px 16px !important; 
        }
        
        table.dataTable tbody tr {
            background-color: rgba(30, 41, 59, 0.4) !important;
        }
        
        table.dataTable tbody tr:hover {
            background-color: rgba(30, 41, 59, 0.7) !important;
        }
        
        table.dataTable tbody td {
            border: none !important;
            padding: 16px !important;
            color: #e2e8f0 !important;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .dt-container { font-size: 0.75rem !important; }
            .dt-search, .dt-length { margin-bottom: 1rem !important; }
            .dt-search input { width: 100% !important; }
            .dt-paging .dt-paging-button { padding: 0.4rem 0.6rem !important; font-size: 0.75rem !important; }
        }
        
        /* Responsive child rows */
        table.dataTable.dtr-inline.collapsed > tbody > tr > td.dtr-control:before {
            background-color: #6366f1 !important;
            border: none !important;
            box-shadow: 0 0 10px rgba(99, 102, 241, 0.4) !important;
            top: 50% !important;
            margin-top: -10px !important;
        }
        table.dataTable > tbody > tr.child ul.dtr-details {
            width: 100%;
            background: rgba(30, 41, 59, 0.5);
            backdrop-filter: blur(12px);
            border-radius: 1.5rem;
            border: 1px solid rgba(255, 255, 255, 0.05);
            padding: 1.25rem !important;
        }
    </style>
</head>
<body class="bg-slate-950 min-h-screen text-slate-200 antialiased">
    <!-- Mobile Sidebar Overlay -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm z-40 hidden lg:hidden"></div>

    <div class="flex min-h-screen">
        <!-- Sidebar -->
        @include('layouts.sidebar')
        
        <!-- Main Content -->
        <div class="flex-1 lg:ml-64 w-full overflow-x-hidden">
            <!-- Header -->
            <header class="sticky top-0 z-30 bg-slate-900/80 backdrop-blur-xl border-b border-slate-800/50">
                <div class="px-4 lg:px-8 py-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <!-- Mobile Toggle -->
                            <button id="sidebar-toggle" class="p-2 rounded-xl bg-slate-800 text-slate-400 hover:text-white lg:hidden transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/>
                                </svg>
                            </button>
                            <div>
                                <h1 class="text-xl lg:text-2xl font-bold text-white tracking-tight">@yield('page-title', 'Dashboard')</h1>
                                <p class="text-slate-500 text-[10px] lg:text-xs font-bold uppercase tracking-widest mt-0.5">@yield('page-description', 'Sistem Pendukung Keputusan Beasiswa')</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="hidden sm:block text-right">
                                <p class="text-sm font-bold text-white">Admin Beasiswa</p>
                                <p class="text-[10px] text-slate-500 font-bold uppercase tracking-tighter">SMK Teknologi</p>
                            </div>
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-black shadow-lg shadow-indigo-500/20 ring-2 ring-white/10">
                                A
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="p-4 lg:p-8">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- External Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.0.0/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/3.0.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/autonumeric@4.6.0"></script>

    <script>
        $(document).ready(function() {
            // Sidebar Toggle Logic
            const sidebar = $('aside');
            const overlay = $('#sidebar-overlay');
            const toggle = $('#sidebar-toggle');

            toggle.on('click', function() {
                sidebar.toggleClass('-translate-x-full');
                overlay.toggleClass('hidden');
            });

            overlay.on('click', function() {
                sidebar.addClass('-translate-x-full');
                overlay.addClass('hidden');
            });

            // SweetAlert2 Toast Configuration
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                background: '#1e293b',
                color: '#fff',
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });

            // Handle Laravel Session Messages
            @if(session('success'))
                Toast.fire({
                    icon: 'success',
                    title: "{{ session('success') }}"
                });
            @endif

            @if(session('error'))
                Toast.fire({
                    icon: 'error',
                    title: "{{ session('error') }}"
                });
            @endif

            // Global DataTables Initialization
            window.spkDataTable = $('.datatable').DataTable({
                responsive: true,
                autoWidth: false,
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    paginate: {
                        first: "Pertama",
                        last: "Terakhir",
                        next: "Selanjutnya",
                        previous: "Sebelumnya"
                    },
                    emptyTable: "Tidak ada data"
                }
            });

            // Global Currency Mask Initialization
            $('.currency-mask').each(function() {
                new AutoNumeric(this, {
                    currencySymbol: 'Rp. ',
                    digitGroupSeparator: '.',
                    decimalCharacter: ',',
                    decimalPlaces: 0,
                    unformatOnSubmit: true
                });
            });
            
            // SweetAlert2 Global Delete Confirmation (AJAX Version)
            $(document).on('click', '.btn-delete', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                const deleteBtn = $(this);
                const form = deleteBtn.closest('form');
                const row = deleteBtn.closest('tr');
                const url = form.attr('action');
                
                if (!url) return;

                Swal.fire({
                    title: 'Konfirmasi Hapus',
                    text: "Apakah Anda yakin ingin menghapus data ini secara permanen?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Ya, Hapus Sekarang',
                    cancelButtonText: 'Batalkan',
                    background: '#0f172a',
                    color: '#fff',
                    customClass: {
                        popup: 'rounded-3xl border border-slate-800 shadow-2xl',
                        confirmButton: 'rounded-xl px-6 py-3 font-bold mx-2',
                        cancelButton: 'rounded-xl px-6 py-3 font-bold mx-2'
                    },
                    showClass: {
                        popup: 'animate__animated animate__fadeInUp animate__faster'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        // AJAX DELETE
                        $.ajax({
                            url: url,
                            type: 'POST',
                            data: form.serialize(),
                            success: function(response) {
                                // Find which DataTable this row belongs to
                                const table = deleteBtn.closest('table').DataTable();
                                table.row(row).remove().draw(false);
                                
                                Toast.fire({
                                    icon: 'success',
                                    title: 'Data berhasil dihapus'
                                });
                            },
                            error: function(xhr) {
                                Toast.fire({
                                    icon: 'error',
                                    title: 'Gagal menghapus data'
                                });
                            }
                        });
                    }
                });
            });
        });
    </script>
    @stack('scripts')
</body>
</html>

