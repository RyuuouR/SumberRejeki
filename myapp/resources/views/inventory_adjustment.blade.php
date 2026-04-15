@extends('layouts.app')

@section('styles')
<style>
    /* Card Title Styling */
    .card-header-title {
        font-weight: 600;
        color: #343a40;
    }

    .table thead th {
        position: sticky;
        top: 0;
        background-color: #f8f9fa;
        z-index: 10;
        text-align: center;
        vertical-align: middle;
        border-bottom: 2px solid #dee2e6;
    }
    .table tbody td {
        vertical-align: middle;
    }

    /* --- SEARCH BOX STYLING --- */
    .search-box {
        position: relative;
    }
    .search-box i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #6c757d;
    }
    .search-box input {
        padding-left: 40px;
        border-radius: 50px;
        border: 1px solid #ced4da;
        background-color: #f8f9fa;
        transition: all 0.3s;
    }
    .search-box input:focus {
        background-color: #fff;
        box-shadow: 0 0 0 0.2rem rgba(13, 253, 161, 0.15);
        border-color: #198754;
    }

    /* --- TABS STYLING --- */
    .nav-tabs {
        border-bottom: 1px solid #dee2e6;
    }
    .nav-tabs .nav-link {
        border: none;
        color: #6c757d; 
        font-weight: 500;
        padding: 10px 20px;
        background: transparent;
        transition: color 0.2s, border-bottom 0.2s;
        border-bottom: 3px solid transparent;
    }
    .nav-tabs .nav-link:hover {
        color: #212529;
    }
    .nav-tabs .nav-link.active {
        background-color: transparent;
        font-weight: 700;
    }
    
    /* Specific Active Border Colors */
    .nav-tabs .nav-link#input-tab.active {
        color: #198754; /* Green */
        border-bottom: 3px solid #198754;
    }
    .nav-tabs .nav-link#transfer-tab.active {
        color: #fd7e14; /* Orange */
        border-bottom: 3px solid #fd7e14;
    }
    .nav-tabs .nav-link#history-tab.active {
        color: #dc3545; /* Red */
        border-bottom-color: #dc3545;
    }

    /* Pagination Styling */
    .pagination { margin-top: 1rem; justify-content: center; }

    /* --- AUTOCOMPLETE STYLING (NEW) --- */
    .autocomplete-wrapper { position: relative; width: 100%; }
    .autocomplete-list {
        position: absolute; top: 100%; left: 0; width: 100%; z-index: 1055;
        background: white; border: 1px solid #ced4da; border-top: none;
        max-height: 300px; overflow-y: auto; display: none;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        border-radius: 0 0 0.25rem 0.25rem;
    }
    .autocomplete-item { padding: 0.5rem 0.75rem; cursor: pointer; border-bottom: 1px solid #f0f0f0; font-size: 0.9rem; }
    .autocomplete-item:hover { background-color: #e9ecef; }
    .deleted-item { background-color: #fff0f0; }
    .deleted-item span.text-dark { color: #dc3545 !important; }
</style>
@endsection

@section('content')
    <div class="container-fluid">
        {{-- DATA UNTUK AUTOCOMPLETE --}}
        <div id="page-data" data-barangs-rusak="{{ json_encode($barangsRusak) }}"></div>

        {{-- LOGIKA PHP TAB AKTIF --}}
        @php
            $activeTab = 'input-panel'; 
            
            if (request()->has('lapor_page') || request('target_tab') == 'transfer-panel') {
                $activeTab = 'transfer-panel';
            } elseif (request()->has('musnah_page') || request('target_tab') == 'history-panel') {
                $activeTab = 'history-panel';
            } elseif (request()->has('stok_page') || request()->has('search')) {
                $activeTab = 'input-panel';
            }
        @endphp

        <h4 class="text-center mb-4 fw-bold text-dark">
            Manajemen Barang Rusak
            <span class="badge bg-danger text-white ms-2 shadow-sm" style="font-size: 0.7rem; vertical-align: middle; border-radius: 6px;">Owner</span>
        </h4>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }} 
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }} 
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row">
            {{-- KIRI: FORM EKSEKUSI PEMUSNAHAN --}}
            <div class="col-md-4">
                <div class="card shadow-sm mb-4 border-0">
                    <div class="card-header bg-danger text-white py-3">
                        <h6 class="mb-0 fw-bold"><i class="bi bi-trash3-fill me-2"></i>Musnahkan Barang</h6>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-light border-danger border text-danger small mb-3">
                            <i class="bi bi-info-circle me-1"></i> Gunakan form ini untuk <b>membuang fisik barang</b> dari gudang stok rusak.
                        </div>
                        
                        <form action="{{ route('adjustment.storePemusnahan') }}" method="POST" id="formPemusnahan" autocomplete="off">
                            @csrf
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold small text-secondary">Pilih Barang (Stok Rusak)</label>
                                
                                {{-- GANTI SELECT DENGAN AUTOCOMPLETE --}}
                                <div class="autocomplete-wrapper">
                                    <input type="hidden" name="id_barang" id="id_barang">
                                    <input type="text" id="barang_rusak_search" class="form-control form-control-sm" 
                                           placeholder="Ketik nama/kode barang..." required>
                                    <div id="rusak_list" class="autocomplete-list"></div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small text-secondary">Jml Dimusnahkan</label>
                                <div class="input-group input-group-sm">
                                    <input type="number" name="qty" id="qty" 
                                           class="form-control" 
                                           placeholder="0" min="1" max="999" 
                                           onkeypress="return event.charCode >= 48 && event.charCode <= 57"
                                           oninput="this.value = this.value.replace(/[^0-9]/g, ''); if(this.value > 999) this.value = 999;"
                                           required disabled>
                                    <span class="input-group-text bg-white text-muted">Max: <span id="maxRusak" class="ms-1 fw-bold">0</span></span>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small text-secondary">Alasan Pemusnahan</label>
                                <textarea name="alasan" id="alasan_musnah" class="form-control form-control-sm" rows="3" 
                                          placeholder="Cth: Pecah belah, Kadaluarsa..." 
                                          style="resize: none;" maxlength="100" required></textarea>
                            </div>

                            {{-- Ubah type menjadi button agar tidak langsung submit --}}
                            <button type="button" class="btn btn-danger w-100 fw-bold py-2 shadow-sm" onclick="confirmPemusnahan()">
                                <i class="bi bi-fire me-1"></i> Eksekusi Pemusnahan
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- KANAN: TABS MANAJEMEN --}}
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white pt-3 px-3 pb-0 border-bottom-0">
                        <ul class="nav nav-tabs card-header-tabs" id="mainTab" role="tablist">
                            <li class="nav-item">
                                <button class="nav-link {{ $activeTab == 'input-panel' ? 'active' : '' }}" id="input-tab" data-bs-toggle="tab" data-bs-target="#input-panel" type="button">
                                    <i class="bi bi-box-seam me-1"></i> Stok Toko
                                </button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link {{ $activeTab == 'transfer-panel' ? 'active' : '' }}" id="transfer-tab" data-bs-toggle="tab" data-bs-target="#transfer-panel" type="button">
                                    <i class="bi bi-clipboard-x me-1"></i> Riwayat Lapor
                                </button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link {{ $activeTab == 'history-panel' ? 'active' : '' }}" id="history-tab" data-bs-toggle="tab" data-bs-target="#history-panel" type="button">
                                    <i class="bi bi-trash3 me-1"></i> Riwayat Musnah
                                </button>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="card-body p-0">
                        <div class="tab-content">
                            
                            {{-- TAB 1: STOK TOKO --}}
                            <div class="tab-pane fade {{ $activeTab == 'input-panel' ? 'show active' : '' }}" id="input-panel">
                                <div class="p-3 bg-light border-bottom">
                                    <form action="{{ route('adjustment.index') }}" method="GET" class="search-box w-100">
                                        <input type="hidden" name="target_tab" value="input-panel">
                                        <i class="bi bi-search"></i>
                                        <input type="text" name="search" class="form-control" placeholder="Cari Kode atau Nama Barang... (Tekan Enter)" value="{{ request('search') }}">
                                    </form>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0" id="tableBarangBagus">
                                        <thead class="bg-light">
                                            <tr>
                                                <th width="20%">Kode</th>
                                                <th width="45%" class="text-start">Nama Barang</th>
                                                <th width="15%">Stok</th>
                                                <th width="20%">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($barangsBagus as $b)
                                                <tr>
                                                    <td class="text-center font-monospace small">{{ $b->kode_barang }}</td>
                                                    <td class="fw-bold text-dark">{{ $b->nama_barang }}</td>
                                                    <td class="text-center fw-bold text-success">{{ $b->stok }}</td>
                                                    <td class="text-center">
                                                        <button class="btn btn-warning btn-sm py-1 px-3 text-dark fw-bold shadow-sm btn-lapor" 
                                                                title="Lapor Rusak"
                                                                data-id="{{ $b->id }}" 
                                                                data-nama="{{ $b->nama_barang }}" 
                                                                data-stok="{{ $b->stok }}">
                                                            Lapor
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    @if($barangsBagus->isEmpty())
                                        <div class="text-center py-5 text-muted">
                                            <i class="bi bi-search display-6 d-block mb-2"></i> Barang tidak ditemukan.
                                        </div>
                                    @endif
                                    <div class="p-3 border-top d-flex justify-content-center align-items-center">
                                        <div class="d-flex align-items-center gap-2">
                                            <a href="{{ $barangsBagus->appends(request()->query())->previousPageUrl() }}" 
                                            class="btn btn-sm btn-outline-secondary p-0 px-2 {{ $barangsBagus->onFirstPage() ? 'disabled' : '' }}" 
                                            style="display: flex; align-items: center; justify-content: center; height: 31px;">
                                                <i class="bi bi-chevron-left"></i>
                                            </a>
                                            <div class="input-group input-group-sm">
                                                <span class="input-group-text bg-white text-secondary border-end-0">Page</span>
                                                <input type="number" class="form-control text-center px-1" style="width: 50px;" 
                                                    value="{{ $barangsBagus->currentPage() }}" 
                                                    min="1" max="{{ $barangsBagus->lastPage() }}" 
                                                    onkeydown="handlePageJump(event, 'page')">
                                                <span class="input-group-text bg-white text-secondary border-start-0">of {{ $barangsBagus->lastPage() }}</span>
                                            </div>
                                            <a href="{{ $barangsBagus->appends(request()->query())->nextPageUrl() }}" 
                                            class="btn btn-sm btn-outline-secondary p-0 px-2 {{ $barangsBagus->hasMorePages() ? '' : 'disabled' }}" 
                                            style="display: flex; align-items: center; justify-content: center; height: 31px;">
                                                <i class="bi bi-chevron-right"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- TAB 2: RIWAYAT LAPOR --}}
                            <div class="tab-pane fade {{ $activeTab == 'transfer-panel' ? 'show active' : '' }}" id="transfer-panel">
                                <div class="table-responsive">
                                    <table class="table table-striped mb-0" style="font-size: 0.9rem;">
                                        <thead>
                                            <tr>
                                                <th>Tanggal</th>
                                                <th>No. Ref</th>
                                                <th class="text-start">Barang</th>
                                                <th>Jml</th>
                                                <th>Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($riwayatTransfer as $row)
                                                @php
                                                    $parts = explode(' (', $row->no_referensi);
                                                    $kode = $parts[0];
                                                    $ket = isset($parts[1]) ? rtrim($parts[1], ')') : '-';
                                                @endphp
                                                <tr>
                                                    <td class="text-center small">{{ \Carbon\Carbon::parse($row->tanggal)->format('d/m/Y') }}</td>
                                                    <td class="text-center small fw-bold text-primary">{{ $kode }}</td>
                                                    <td>
                                                        <div class="fw-bold">{{ $row->nama_barang }}</div>
                                                        <small class="text-muted font-monospace">{{ $row->kode_barang }}</small>
                                                    </td>
                                                    <td class="text-center fw-bold text-warning text-dark">{{ $row->keluar }}</td>
                                                    <td class="small text-secondary">{{ $ket }}</td>
                                                </tr>
                                            @empty
                                                <tr><td colspan="5" class="text-center text-muted py-5">Belum ada riwayat lapor rusak.</td></tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                <div class="p-3 border-top d-flex justify-content-center align-items-center">
                                    <div class="d-flex align-items-center gap-2">
                                        <a href="{{ $riwayatTransfer->appends(request()->query())->previousPageUrl() }}" 
                                        class="btn btn-sm btn-outline-secondary p-0 px-2 {{ $riwayatTransfer->onFirstPage() ? 'disabled' : '' }}" 
                                        style="display: flex; align-items: center; justify-content: center; height: 31px;">
                                            <i class="bi bi-chevron-left"></i>
                                        </a>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text bg-white text-secondary border-end-0">Page</span>
                                            <input type="number" class="form-control text-center px-1" style="width: 50px;" 
                                                value="{{ $riwayatTransfer->currentPage() }}" 
                                                min="1" max="{{ $riwayatTransfer->lastPage() }}" 
                                                onkeydown="handlePageJump(event, 'lapor_page')">
                                            <span class="input-group-text bg-white text-secondary border-start-0">of {{ $riwayatTransfer->lastPage() }}</span>
                                        </div>
                                        <a href="{{ $riwayatTransfer->appends(request()->query())->nextPageUrl() }}" 
                                        class="btn btn-sm btn-outline-secondary p-0 px-2 {{ $riwayatTransfer->hasMorePages() ? '' : 'disabled' }}" 
                                        style="display: flex; align-items: center; justify-content: center; height: 31px;">
                                            <i class="bi bi-chevron-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            {{-- TAB 3: RIWAYAT MUSNAH --}}
                            <div class="tab-pane fade {{ $activeTab == 'history-panel' ? 'show active' : '' }}" id="history-panel">
                                <div class="table-responsive">
                                    <table class="table table-striped mb-0" style="font-size: 0.9rem;">
                                        <thead>
                                            <tr>
                                                <th>Tanggal</th>
                                                <th>No. Ref</th>
                                                <th class="text-start">Barang</th>
                                                <th>Jml</th>
                                                <th>Alasan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($riwayatPemusnahan as $row)
                                                @php
                                                    $parts = explode(' (', $row->no_referensi);
                                                    $kode = $parts[0];
                                                    $ket = isset($parts[1]) ? rtrim($parts[1], ')') : '-';
                                                @endphp
                                                <tr>
                                                    <td class="text-center small">{{ \Carbon\Carbon::parse($row->tanggal)->format('d/m/Y') }}</td>
                                                    <td class="text-center small fw-bold text-danger">{{ $kode }}</td>
                                                    <td>
                                                        <div class="fw-bold">{{ $row->nama_barang }}</div>
                                                        <small class="text-muted font-monospace">{{ $row->kode_barang }}</small>
                                                    </td>
                                                    <td class="text-center fw-bold text-danger">- {{ $row->keluar }}</td>
                                                    <td class="small text-secondary">{{ $ket }}</td>
                                                </tr>
                                            @empty
                                                <tr><td colspan="5" class="text-center text-muted py-5">Belum ada data pemusnahan.</td></tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                <div class="p-3 border-top d-flex justify-content-center align-items-center">
                                    <div class="d-flex align-items-center gap-2">
                                        <a href="{{ $riwayatPemusnahan->appends(request()->query())->previousPageUrl() }}" 
                                        class="btn btn-sm btn-outline-secondary p-0 px-2 {{ $riwayatPemusnahan->onFirstPage() ? 'disabled' : '' }}" 
                                        style="display: flex; align-items: center; justify-content: center; height: 31px;">
                                            <i class="bi bi-chevron-left"></i>
                                        </a>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text bg-white text-secondary border-end-0">Page</span>
                                            <input type="number" class="form-control text-center px-1" style="width: 50px;" 
                                                value="{{ $riwayatPemusnahan->currentPage() }}" 
                                                min="1" max="{{ $riwayatPemusnahan->lastPage() }}" 
                                                onkeydown="handlePageJump(event, 'musnah_page')">
                                            <span class="input-group-text bg-white text-secondary border-start-0">of {{ $riwayatPemusnahan->lastPage() }}</span>
                                        </div>
                                        <a href="{{ $riwayatPemusnahan->appends(request()->query())->nextPageUrl() }}" 
                                        class="btn btn-sm btn-outline-secondary p-0 px-2 {{ $riwayatPemusnahan->hasMorePages() ? '' : 'disabled' }}" 
                                        style="display: flex; align-items: center; justify-content: center; height: 31px;">
                                            <i class="bi bi-chevron-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL POPUP: FORM LAPOR BARANG RUSAK --}}
    <div class="modal fade" id="modalTransferRusak" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-warning border-bottom-0">
                    <h5 class="modal-title fw-bold text-dark"><i class="bi bi-exclamation-triangle-fill me-2"></i>Lapor Barang Rusak</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('adjustment.storeTransfer') }}" method="POST" id="formTransfer">
                    @csrf
                    <div class="modal-body p-4">
                        <input type="hidden" name="id_barang_bagus" id="modal_id_barang">
                        
                        <div class="text-center mb-4">
                            <h5 id="modal_nama_barang" class="fw-bold text-dark mb-1">Nama Barang</h5>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary small">Jumlah Rusak</label>
                            <input type="number" name="qty_transfer" id="qty_transfer" 
                                   class="form-control" 
                                   placeholder="0" min="1" max="999" 
                                   onkeypress="return event.charCode >= 48 && event.charCode <= 57"
                                   oninput="this.value = this.value.replace(/[^0-9]/g, ''); if(this.value > 999) this.value = 999;"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary small">Penyebab Kerusakan</label>
                            <textarea name="alasan_transfer" class="form-control" rows="3" 
                                      placeholder="Contoh: Jatuh saat display, Kemasan robek..." 
                                      style="resize: none;" maxlength="100" required></textarea>
                        </div>
                        
                        <div class="alert alert-warning d-flex align-items-center small mb-0" role="alert">
                            <i class="bi bi-info-circle-fill me-2 fs-5"></i>
                            <div>
                                Stok akan dipindahkan dari <b>Toko</b> ke <b>Gudang Rusak</b>.
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 pt-0">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="button" class="btn btn-warning fw-bold px-4 text-dark" onclick="submitTransfer()">Simpan Laporan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- MODAL KONFIRMASI TRANSFER (WARNING) --}}
    <div class="modal fade" id="confirmTransferModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content text-center p-4">
                <div class="mb-3">
                    <i class="bi bi-exclamation-circle text-warning" style="font-size: 3rem;"></i>
                </div>
                <h5 class="fw-bold mb-2">Konfirmasi Lapor?</h5>
                <p class="text-muted small mb-4">Yakin ingin memindahkan barang ini ke Stok Rusak?</p>
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-warning" id="btnYesTransfer">Ya, Pindahkan</button>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL KONFIRMASI PEMUSNAHAN (DANGER) --}}
    <div class="modal fade" id="confirmMusnahModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content text-center p-4">
                <div class="mb-3">
                    <i class="bi bi-exclamation-triangle text-danger" style="font-size: 3rem;"></i>
                </div>
                <h5 class="fw-bold mb-2 text-danger">Yakin Musnahkan?</h5>
                <p class="text-muted small mb-4">Barang akan dihapus permanen dari stok rusak. Tindakan ini tidak bisa dibatalkan.</p>
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger" id="btnYesMusnah">Ya, Musnahkan</button>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // --- LOAD DATA BARANG RUSAK ---
        const dataEl = document.getElementById('page-data');
        const barangsRusak = dataEl ? JSON.parse(dataEl.getAttribute('data-barangs-rusak')) : [];

        // --- KLIK TOMBOL "LAPOR" (TAB STOK TOKO) ---
        const buttons = document.querySelectorAll('.btn-lapor');
        const modalIdInput = document.getElementById('modal_id_barang');
        const modalNamaText = document.getElementById('modal_nama_barang');
        const inputQty = document.getElementById('qty_transfer');
        const modalElement = new bootstrap.Modal(document.getElementById('modalTransferRusak'));

        buttons.forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const nama = this.getAttribute('data-nama');
                const stok = this.getAttribute('data-stok');
                modalIdInput.value = id;
                modalNamaText.textContent = nama;
                inputQty.setAttribute('max', stok);
                inputQty.value = '';
                modalElement.show();
            });
        });

        // --- SUBMIT HANDLER TRANSFER (LAPOR) ---
        window.submitTransfer = function() {
            const form = document.getElementById('formTransfer');
            if(form.checkValidity()) {
                const confirmModal = new bootstrap.Modal(document.getElementById('confirmTransferModal'));
                confirmModal.show();
            } else {
                form.reportValidity();
            }
        }

        document.getElementById('btnYesTransfer').addEventListener('click', function() {
            document.getElementById('formTransfer').submit();
        });

        // --- LOGIKA AUTOCOMPLETE FORM PEMUSNAHAN (KIRI) ---
        const searchInput = document.getElementById('barang_rusak_search');
        const hiddenInput = document.getElementById('id_barang');
        const listContainer = document.getElementById('rusak_list');
        const inputQtyMusnah = document.getElementById('qty');
        const maxRusakDisplay = document.getElementById('maxRusak');

        function renderList(query = '') {
            listContainer.innerHTML = '';
            
            // Filter by Name or Code
            const filtered = barangsRusak.filter(item => {
                const term = query.toLowerCase();
                return item.nama_barang.toLowerCase().includes(term) || 
                       item.kode_barang.toLowerCase().includes(term);
            });

            // Limit results to keep UI snappy
            const limited = filtered.slice(0, 30); 

            if (limited.length === 0) {
                listContainer.style.display = 'none';
                return;
            }

            limited.forEach(item => {
                const div = document.createElement('div');
                div.classList.add('autocomplete-item');
                
                let nameHtml = item.nama_barang;
                let badgeHtml = `<span class="badge bg-light text-dark border me-2">${item.kode_barang}</span>`;
                let stockBadge = `<span class="badge bg-danger float-end">Stok: ${item.stok_rusak}</span>`;
                
                if (item.deleted_at) {
                    div.classList.add('deleted-item');
                    nameHtml += ' <span class="badge bg-danger ms-1" style="font-size: 0.65rem;">Terhapus</span>';
                }

                div.innerHTML = `
                    <div class="clearfix">
                        ${badgeHtml} <span class="text-dark fw-bold">${nameHtml}</span>
                        ${stockBadge}
                    </div>
                `;

                div.addEventListener('click', function() {
                    // Set Values
                    searchInput.value = item.nama_barang;
                    hiddenInput.value = item.id;
                    listContainer.style.display = 'none';
                    
                    // Update Max Stock Logic
                    const max = item.stok_rusak || 0;
                    maxRusakDisplay.textContent = max;
                    inputQtyMusnah.setAttribute('max', max);
                    inputQtyMusnah.disabled = false;
                    inputQtyMusnah.value = '';
                    inputQtyMusnah.focus();
                });

                listContainer.appendChild(div);
            });

            listContainer.style.display = 'block';
        }

        // Event Listeners for Autocomplete
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                // Jika input kosong, reset hidden id dan disable qty
                if(this.value === '') {
                    hiddenInput.value = '';
                    inputQtyMusnah.disabled = true;
                    inputQtyMusnah.value = '';
                    maxRusakDisplay.textContent = '0';
                }
                renderList(this.value);
            });

            searchInput.addEventListener('focus', function() {
                renderList(this.value); 
            });
            
            // Close list when clicking outside
            document.addEventListener('click', function(e) {
                if (!searchInput.contains(e.target) && !listContainer.contains(e.target)) {
                    listContainer.style.display = 'none';
                }
            });
        }

        // --- SUBMIT HANDLER PEMUSNAHAN ---
        window.confirmPemusnahan = function() {
            const form = document.getElementById('formPemusnahan');
            const idBarang = document.getElementById('id_barang');
            const qty = document.getElementById('qty');
            const alasan = document.getElementById('alasan_musnah');

            if (idBarang.value === "" || qty.value === "" || parseInt(qty.value) <= 0 || alasan.value.trim() === "") {
                if(idBarang.value === "") searchInput.focus();
                else if(qty.value === "") qty.focus();
                else alasan.focus();
                
                form.reportValidity();
                return;
            }

            const confirmModal = new bootstrap.Modal(document.getElementById('confirmMusnahModal'));
            confirmModal.show();
        }

        document.getElementById('btnYesMusnah').addEventListener('click', function() {
            document.getElementById('formPemusnahan').submit();
        });

        function handlePageJump(event, pageParam) {
            if (event.key === 'Enter') {
                event.preventDefault();
                const url = new URL(window.location.href);
                url.searchParams.set(pageParam, event.target.value);
                window.location.href = url.toString();
            }
        }
    });
</script>
@endsection