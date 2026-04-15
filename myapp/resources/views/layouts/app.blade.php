<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Master Barang - Sumber Rejeki')</title>

    @php
        // Get the current URL path
        $currentPath = request()->path();

        // Check which top-level menu is active
        $isMasterActive = in_array($currentPath, ['master_barang', 'master_supplier', 'master_pelanggan']);
        $isNotaActive = in_array($currentPath, ['nota_pembelian', 'nota_penjualan']);
        $isReturActive = in_array($currentPath, ['retur_pembelian', 'retur_penjualan']);
        $isKasActive = in_array($currentPath, ['kas_pemasukan', 'kas_pengeluaran']);
        $isLaporanActive = in_array($currentPath, ['laporan_pembelian', 'laporan_penjualan', 'laporan_kas']);
        $isAdjustmentActive = ($currentPath == 'adjustment'); 
        $isProfileActive = ($currentPath == 'profile');
    @endphp

    {{-- CDN for Bootstrap 5 CSS and Icons (Vite Removed) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    {{-- Custom Styles Section --}}
    <style>
    /* --- Sidebar & Layout Fixes --- */
    :root { --sidebar-width: 250px; }
    .wrapper { display: flex; min-height: 100vh; }
    
    #sidebar {
        width: var(--sidebar-width);
        min-width: var(--sidebar-width);
        background-color: #f8f9fa;
        transition: all 0.3s;
        border-right: 1px solid #dee2e6;
    }

    /* === COLLAPSED SIDEBAR === */
    .wrapper.collapsed #sidebar {
        width: 70px;
        min-width: 70px;
        margin-left: 0;
    }
    .wrapper.collapsed #sidebar .sidebar-text {
        display: none;
    }
    
    /* === ICON ALIGNMENT FIX (ALL LINKS) === */
    .wrapper.collapsed #sidebar .components a {
        justify-content: center !important; /* Center the icon */
        padding-left: 0 !important;
        padding-right: 0 !important;
    }
    .wrapper.collapsed #sidebar .components a i {
        margin-right: 0 !important; /* Remove margin from icon */
    }
    /* === END FIX === */

    /* Highlighting active menu item */
    .components .active-menu {
        background-color: #e9ecef; 
    }

    /* Indentation for sub-menu items */
    #masterSubmenu .nav-link,
    #notaSubmenu .nav-link,
    #returSubmenu .nav-link,
    #kasSubmenu .nav-link,
    #laporanSubmenu .nav-link {
        padding-left: 2.5rem !important; /* Indent all submenus */
    }
    /* End Sidebar Fix */

    #content { 
        flex-grow: 1; 
        padding: 20px; 
        transition: margin-left 0.3s; 
    }
    
    /* Card Colors */
    .card-green { background-color: #28a745; color: white; }
    .card-blue { background-color: #007bff; color: white; }
    .card-purple { background-color: #6f42c1; color: white; }
    .card-red { background-color: #dc3545; color: white; }
    .card-orange { background-color: #fd7e14; color: white; }
    .card-yellow { background-color: #ffc107; color: white; }
    .card-title { font-size: 2.5rem; font-weight: bold; }
</style>

    @yield('styles')
</head>
<body>
    <div class="wrapper" id="wrapper">
        <nav id="sidebar" class="d-flex flex-column pt-3">
            <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                <a href="/dashboard" class="text-decoration-none text-dark">
                    <strong class="sidebar-text">Sumber Rejeki</strong>
                </a>
                <button id="sidebarToggle" class="btn btn-sm btn-light border p-0" aria-label="Toggle Sidebar">
                    <i class="bi bi-list fs-5"></i>
                </button>
            </div>
            
            <ul class="list-unstyled components mt-3 flex-grow-1">
                
                {{-- 1. MASTER MENU --}}
                <li class="p-2 ps-3">
                    <a href="#masterSubmenu" data-bs-toggle="collapse" 
                       aria-expanded="{{ $isMasterActive ? 'true' : 'false' }}" 
                       class="text-decoration-none text-dark d-flex align-items-center justify-content-between">
                        <span>
                            <i class="bi bi-gear-fill me-2"></i>
                            <span class="sidebar-text">Master</span>
                        </span>
                        <span class="sidebar-text"><i class="bi bi-chevron-down"></i></span>
                    </a>
                    <ul class="collapse list-unstyled {{ $isMasterActive ? 'show' : '' }}" id="masterSubmenu">
                        <li class="{{ $currentPath == 'master_barang' ? 'active-menu' : '' }}"> 
                            <a href="/master_barang" class="nav-link text-dark text-decoration-none p-2">Master Barang</a>
                        </li>
                        {{-- HIDE Master Supplier from Staff --}}
                        @can('is-owner')
                            <li class="{{ $currentPath == 'master_supplier' ? 'active-menu' : '' }}"> 
                                <a href="/master_supplier" class="nav-link text-dark text-decoration-none p-2 ps-3">Master Supplier</a>
                            </li>
                        @endcan
                        <li class="{{ $currentPath == 'master_pelanggan' ? 'active-menu' : '' }}"> 
                            <a href="/master_pelanggan" class="nav-link text-dark text-decoration-none p-2">Master Pelanggan</a>
                        </li>
                    </ul>
                </li>
                
                {{-- 2. NOTA MENU --}}
                <li class="p-2 ps-3">
                    <a href="#notaSubmenu" data-bs-toggle="collapse" 
                       aria-expanded="{{ $isNotaActive ? 'true' : 'false' }}" 
                       class="text-decoration-none text-dark d-flex align-items-center justify-content-between">
                        <span>
                            <i class="bi bi-file-text-fill me-2"></i><span class="sidebar-text">Nota</span>
                        </span>
                        <span class="sidebar-text"><i class="bi bi-chevron-down"></i></span>
                    </a>
                    <ul class="collapse list-unstyled {{ $isNotaActive ? 'show' : '' }}" id="notaSubmenu">
                        @can('is-owner')
                        <li class="{{ $currentPath == 'nota_pembelian' ? 'active-menu' : '' }}"> 
                            <a href="/nota_pembelian" class="nav-link text-dark text-decoration-none p-2 ps-3">Nota Pembelian</a>
                        </li>
                        @endcan
                        <li class="{{ $currentPath == 'nota_penjualan' ? 'active-menu' : '' }}">
                            <a href="/nota_penjualan" class="nav-link text-dark text-decoration-none p-2">Nota Penjualan</a>
                        </li>
                    </ul>
                </li>

                {{-- 3. RETUR MENU --}}
                <li class="p-2 ps-3">
                    <a href="#returSubmenu" data-bs-toggle="collapse" 
                       aria-expanded="{{ $isReturActive ? 'true' : 'false' }}" 
                       class="text-decoration-none text-dark d-flex align-items-center justify-content-between">
                        <span>
                            <i class="bi bi-arrow-return-left me-2"></i><span class="sidebar-text">Retur</span>
                        </span>
                        <span class="sidebar-text"><i class="bi bi-chevron-down"></i></span>
                    </a>
                    <ul class="collapse list-unstyled {{ $isReturActive ? 'show' : '' }}" id="returSubmenu">
                        @can('is-owner')
                            <li class="{{ $currentPath == 'retur_pembelian' ? 'active-menu' : '' }}"> 
                                <a href="/retur_pembelian" class="nav-link text-dark text-decoration-none p-2 ps-3">Retur Pembelian</a>
                            </li>
                        @endcan
                        <li class="{{ $currentPath == 'retur_penjualan' ? 'active-menu' : '' }}">
                            <a href="/retur_penjualan" class="nav-link text-dark text-decoration-none p-2">Retur Penjualan</a>
                        </li>
                    </ul>
                </li>
                
                {{-- 4. KAS MENU --}}
                @can('is-owner')
                <li class="p-2 ps-3">
                    <a href="#kasSubmenu" data-bs-toggle="collapse" 
                       aria-expanded="{{ $isKasActive ? 'true' : 'false' }}" 
                       class="text-decoration-none text-dark d-flex align-items-center justify-content-between">
                        <span>
                            <i class="bi bi-wallet-fill me-2"></i><span class="sidebar-text">Kas</span>
                        </span>
                        <span class="sidebar-text"><i class="bi bi-chevron-down"></i></span>
                    </a>
                    <ul class="collapse list-unstyled {{ $isKasActive ? 'show' : '' }}" id="kasSubmenu">
                        <li class="{{ $currentPath == 'kas_pemasukan' ? 'active-menu' : '' }}"> 
                            <a href="/kas_pemasukan" class="nav-link text-dark text-decoration-none p-2">Kas Pemasukan</a>
                        </li>
                        <li class="{{ $currentPath == 'kas_pengeluaran' ? 'active-menu' : '' }}">
                            <a href="/kas_pengeluaran" class="nav-link text-dark text-decoration-none p-2">Kas Pengeluaran</a>
                        </li>
                    </ul>
                </li>
                @endcan

                {{-- 5. LAPORAN MENU --}}
                <li class="p-2 ps-3">
                    <a href="#laporanSubmenu" data-bs-toggle="collapse" 
                       aria-expanded="{{ $isLaporanActive ? 'true' : 'false' }}" 
                       class="text-decoration-none text-dark d-flex align-items-center justify-content-between">
                        <span>
                            <i class="bi bi-bar-chart-fill me-2"></i><span class="sidebar-text">Laporan</span>
                        </span>
                        <span class="sidebar-text"><i class="bi bi-chevron-down"></i></span>
                    </a>
                    <ul class="collapse list-unstyled {{ $isLaporanActive ? 'show' : '' }}" id="laporanSubmenu">
                        @can('is-owner')
                        <li class="{{ $currentPath == 'laporan_pembelian' ? 'active-menu' : '' }}"> 
                            <a href="/laporan_pembelian" class="nav-link text-dark text-decoration-none p-2 ps-3">Laporan Pembelian</a>
                        </li>
                        @endcan
                        <li class="{{ $currentPath == 'laporan_penjualan' ? 'active-menu' : '' }}">
                            <a href="/laporan_penjualan" class="nav-link text-dark text-decoration-none p-2">Laporan Penjualan</a>
                        </li>
                        {{-- ⭐ HIDE LAPORAN KAS FROM STAFF --}}
                        @can('is-owner')
                        <li class="{{ $currentPath == 'laporan_kas' ? 'active-menu' : '' }}">
                            <a href="/laporan_kas" class="nav-link text-dark text-decoration-none p-2 ps-3">Laporan Kas</a>
                        </li>
                        @endcan
                    </ul>
                </li>

                {{-- 6. KARTU STOCK --}}
                <li class="p-2 ps-3 {{ $currentPath == 'kartu_stock' ? 'active-menu' : '' }}">
                    <a href="/kartu_stock" class="text-decoration-none text-dark d-flex align-items-center">
                        <i class="bi bi-box-seam-fill me-2"></i>
                        <span class="sidebar-text">Kartu Stock</span>
                    </a>
                </li>
                
                {{-- 7. PISAHKAN AREA OWNER DARI SINI --}}
                @can('is-owner')
                
                {{-- ⭐ 7a. MANAJEMEN STOK RUSAK (NEW MENU) ⭐ --}}
                <li class="p-2 ps-3 {{ $isAdjustmentActive ? 'active-menu' : '' }}">
                    <a href="{{ route('adjustment.index') }}" class="text-decoration-none text-dark d-flex align-items-center">
                        <i class="bi bi-box-fill me-2 text-danger"></i>
                        <span class="sidebar-text">Manajemen Stok Rusak</span>
                    </a>
                </li>
                {{-- ----------------------------------------------------- --}}


                {{-- 7b. MUTASI KEUANGAN --}}
                <li class="p-2 ps-3 {{ $currentPath == 'mutasi_keuangan' ? 'active-menu' : '' }}">
                    <a href="/mutasi_keuangan" class="text-decoration-none text-dark d-flex align-items-center">
                        <i class="bi bi-currency-exchange me-2"></i>
                        <span class="sidebar-text">Mutasi Keuangan</span>
                    </a>
                </li>
                

                {{-- 8. DOMPET --}}
                <li class="p-2 ps-3 {{ $currentPath == 'dompet' ? 'active-menu' : '' }}">
                    <a href="/dompet" class="text-decoration-none text-dark d-flex align-items-center">
                        <i class="bi bi-credit-card-fill me-2"></i>
                        <span class="sidebar-text">Dompet</span>
                    </a>
                </li>
                @endcan
            </ul>

            {{-- 9. USER PROFILE & LOGOUT SECTION --}}
            <hr class="mx-3 text-secondary">
            <ul class="list-unstyled components mb-4">
                <li class="p-2 ps-3 {{ $isProfileActive ? 'active-menu' : '' }}">
                    <a href="{{ route('profile') }}" class="text-decoration-none text-dark d-flex align-items-center">
                        <i class="bi bi-person-circle me-2 text-primary"></i>
                        <span class="sidebar-text">Profil Saya</span>
                    </a>
                </li>
                
                <li class="p-2 ps-3">
                    <form action="{{ route('logout') }}" method="POST" id="logout-form">
                        @csrf
                        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="text-decoration-none text-danger d-flex align-items-center">
                            <i class="bi bi-box-arrow-left me-2"></i>
                            <span class="sidebar-text">Logout</span>
                        </a>
                    </form>
                </li>
            </ul>

        </nav>
        <div id="content" class="flex-grow-1">
            @yield('content')
        </div>
        </div>

    {{-- CDN for Bootstrap 5 JavaScript Bundle (required for collapse functionality) --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @yield('scripts')
    
    {{-- Simple JavaScript for Collapsible Sidebar --}}
    <script>
        const sidebarToggle = document.getElementById('sidebarToggle');
        const wrapper = document.getElementById('wrapper');
        
        // Target all collapsible submenus
        const submenus = {
            'master': document.getElementById('masterSubmenu'),
            'nota': document.getElementById('notaSubmenu'),
            'retur': document.getElementById('returSubmenu'),
            'kas': document.getElementById('kasSubmenu'),
            'laporan': document.getElementById('laporanSubmenu') 
        };
        
        // Function to handle the main sidebar toggle
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', function() {
                // Toggle the main 'collapsed' class
                wrapper.classList.toggle('collapsed');
                
                // If the sidebar is now collapsed, check all visible submenus and hide them
                if (wrapper.classList.contains('collapsed')) {
                    for (const key in submenus) {
                        const submenu = submenus[key];
                        // Check if the submenu is currently visible (has the 'show' class)
                        if (submenu && submenu.classList.contains('show')) {
                            const bsCollapse = new bootstrap.Collapse(submenu, { toggle: false });
                            bsCollapse.hide();
                        }
                    }
                }
            });
        }

        const masterLink = document.querySelector('a[href="#masterSubmenu"]'); 
        if (masterLink) {
            masterLink.addEventListener('click', function(e) {
                if (wrapper.classList.contains('collapsed')) {
                    e.preventDefault(); 
                    wrapper.classList.remove('collapsed');
                    
                    if (submenus.master) {
                        const bsCollapse = new bootstrap.Collapse(submenus.master, { toggle: false });
                        bsCollapse.show();
                    }
                }
            });
        }
        
        const notaLink = document.querySelector('a[href="#notaSubmenu"]'); 
        if (notaLink) {
            notaLink.addEventListener('click', function(e) {
                if (wrapper.classList.contains('collapsed')) {
                    e.preventDefault(); 
                    wrapper.classList.remove('collapsed');
                    
                    if (submenus.nota) {
                        const bsCollapse = new bootstrap.Collapse(submenus.nota, { toggle: false });
                        bsCollapse.show();
                    }
                }
            });
        }

        const returLink = document.querySelector('a[href="#returSubmenu"]'); 
        if (returLink) {
            returLink.addEventListener('click', function(e) {
                if (wrapper.classList.contains('collapsed')) {
                    e.preventDefault(); 
                    wrapper.classList.remove('collapsed');
                    
                    if (submenus.retur) {
                        const bsCollapse = new bootstrap.Collapse(submenus.retur, { toggle: false });
                        bsCollapse.show();
                    }
                }
            });
        }

        const kasLink = document.querySelector('a[href="#kasSubmenu"]'); 
        if (kasLink) {
            kasLink.addEventListener('click', function(e) {
                if (wrapper.classList.contains('collapsed')) {
                    e.preventDefault(); 
                    wrapper.classList.remove('collapsed');
                    
                    if (submenus.kas) {
                        const bsCollapse = new bootstrap.Collapse(submenus.kas, { toggle: false });
                        bsCollapse.show();
                    }
                }
            });
        }

        const laporanLink = document.querySelector('a[href="#laporanSubmenu"]'); 
        if (laporanLink) {
            laporanLink.addEventListener('click', function(e) {
                if (wrapper.classList.contains('collapsed')) {
                    e.preventDefault(); 
                    wrapper.classList.remove('collapsed');
                    
                    if (submenus.laporan) {
                        const bsCollapse = new bootstrap.Collapse(submenus.laporan, { toggle: false });
                        bsCollapse.show();
                    }
                }
            });
        }
    </script>
</body>
</html>