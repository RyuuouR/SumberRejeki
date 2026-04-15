@extends('layouts.app')

@section('styles')
<style>
    /* Sticky Header */
    .table thead th {
        position: sticky; top: 0; background-color: #ffffff; z-index: 10; 
        vertical-align: middle; text-align: center;
        border-bottom: 2px solid #dee2e6;
    }
    .table tbody td {
        background-color: #ffffff; vertical-align: middle; text-align: center;
        cursor: pointer; 
    }
    
    .table tbody tr:hover td {
        background-color: #e9ecef; 
    }

    .table-container {
        max-height: 500px; overflow-y: auto;
        border: 1px solid #dee2e6; border-radius: 0.25rem;
    }

    .filter-bar {
        padding: 1rem;
        background-color: #f8f9fa; 
        border: 1px solid #dee2e6;
        border-radius: 0.25rem;
    }
    
    .form-select, .form-control { border: 1px solid #ced4da; }

    input[type=number]::-webkit-inner-spin-button, 
    input[type=number]::-webkit-outer-spin-button { 
        -webkit-appearance: none; margin: 0; 
    }
    input[type=number] { -moz-appearance: textfield; }

    /* Autocomplete Styling */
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
    .autocomplete-item:last-child { border-bottom: none; }
    
    /* Deleted item styling */
    .deleted-item { background-color: #fff0f0; }
    .deleted-item span { color: #dc3545; }
</style>
@endsection

@section('content')
    <div class="container-fluid">
        {{-- Store Barang Data for JS --}}
        <div id="page-data" data-barangs="{{ json_encode($barangs) }}"></div>

        <h4 class="text-center mb-4">Kartu Stock</h4>
        
        {{-- INFO STOK MASTER (SOLUSI STOK REALTIME UNTUK STAFF) --}}
        @if(isset($currentBarang) && $currentBarang)
        <div class="row mb-3">
            <div class="col-md-12">
                <div class="card {{ $currentBarang->deleted_at ? 'bg-secondary' : 'bg-primary' }} text-white shadow-sm">
                    <div class="card-body d-flex justify-content-between align-items-center p-3">
                        <div>
                            <h6 class="mb-1 text-white-50">Stok Master (Real-time)</h6>
                            <span class="fs-5 fw-bold">
                                {{ $currentBarang->nama_barang }}
                                @if($currentBarang->deleted_at)
                                    <small class="badge bg-danger ms-1">Terhapus</small>
                                @endif
                            </span>
                            <span class="badge bg-light text-primary ms-2">{{ $currentBarang->kode_barang }}</span>
                        </div>
                        <div class="text-end">
                            <h1 class="mb-0 fw-bold">{{ number_format($currentBarang->stok, 0, ',', '.') }}</h1>
                            <small class="text-white-50">Unit Tersedia</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
        
        {{-- FILTER BAR --}}
        <form action="{{ route('kartu.stock') }}" method="GET" id="filterForm" class="filter-bar d-flex align-items-center flex-wrap mb-3 gap-2">
            
            <div class="input-group w-auto" style="max-width: 250px;">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control border-start-0" placeholder="search ref..." value="{{ request('search') }}">
            </div>

            <div class="input-group w-auto" style="width: 160px;">
                <input type="date" 
                       class="form-control text-center" 
                       name="start_date" 
                       value="{{ request('start_date') }}" 
                       max="{{ date('Y-m-d') }}" 
                       title="Mulai Tanggal">
            </div>
            <div class="input-group w-auto" style="width: 160px;">
                <input type="date" 
                       class="form-control text-center" 
                       name="end_date" 
                       value="{{ request('end_date') }}" 
                       max="{{ date('Y-m-d') }}" 
                       title="Sampai Tanggal">
            </div>

            {{-- SEARCHABLE DROPDOWN (AUTOCOMPLETE) --}}
            <div class="w-auto flex-grow-1" style="min-width: 250px; max-width: 500px;">
                <div class="autocomplete-wrapper">
                    <!-- Stores actual ID -->
                    <input type="hidden" name="barang_id" id="barang_id_input" value="{{ $selectedId }}">
                    
                    <!-- Visible Search Input -->
                    <input type="text" id="barang_search_input" class="form-control" 
                           placeholder="Ketik Nama atau Kode Barang..." autocomplete="off"
                           value="{{ $currentBarang ? $currentBarang->nama_barang : '' }}">
                    
                    <!-- Dropdown Container -->
                    <div id="barang_list" class="autocomplete-list"></div>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary">Filter</button>
            
            {{-- TOMBOL CETAK --}}
            <a href="{{ route('kartu.stock.print', array_merge(request()->all(), ['barang_id' => $selectedId])) }}" 
               target="_blank"
               class="btn btn-success text-white">
                <i class="bi bi-printer"></i> Cetak Laporan
            </a>
        </form>

        {{-- TABLE --}}
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive table-container">
                    <table class="table table-bordered table-striped mb-0">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Dibuat oleh / Ket</th>
                                <th>No Nota</th>
                                <th class="text-success">In</th>
                                <th class="text-danger">Out</th>
                                <th>Stok Akhir (Snapshot)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kartuStok as $row)
                                <tr onclick="showDetail('{{ $row->no_referensi }}', '{{ $row->jenis_transaksi }}')">
                                    <td>{{ \Carbon\Carbon::parse($row->tanggal)->format('d-m-Y') }}</td>
                                    <td>
                                        @if($row->user)
                                            <div class="fw-bold text-dark">{{ $row->user->name }}</div>
                                        @else
                                            <div class="text-muted">-</div>
                                        @endif
                                        
                                        <small class="text-muted">
                                            @if($row->jenis_transaksi == 'masuk' || $row->jenis_transaksi == 'pembelian') 
                                                Pembelian
                                            @elseif($row->jenis_transaksi == 'keluar' || $row->jenis_transaksi == 'penjualan') 
                                                Penjualan
                                            @elseif($row->jenis_transaksi == 'retur_beli') 
                                                Retur Pembelian
                                            @elseif($row->jenis_transaksi == 'retur_jual') 
                                                Retur Penjualan
                                            @elseif($row->jenis_transaksi == 'pemusnahan') 
                                                Pemusnahan Barang
                                            @elseif($row->jenis_transaksi == 'manual') 
                                                Penyesuaian Stok (Manual)
                                            @elseif($row->jenis_transaksi == 'adjustment') 
                                                Stock Opname
                                            @elseif(empty($row->jenis_transaksi) || $row->jenis_transaksi == '')
                                                @if($row->masuk > 0) Pembelian
                                                @elseif($row->keluar > 0) Penjualan
                                                @else - 
                                                @endif
                                            @else 
                                                {{ ucfirst(str_replace('_', ' ', $row->jenis_transaksi)) }}
                                            @endif
                                        </small>
                                    </td>
                                    <td class="fw-bold text-primary">{{ $row->no_referensi }}</td>
                                    <td class="text-success fw-bold">{{ $row->masuk > 0 ? $row->masuk : '-' }}</td>
                                    <td class="text-danger fw-bold">{{ $row->keluar > 0 ? $row->keluar : '-' }}</td>
                                    <td class="fw-bold">{{ $row->stok_akhir }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center py-5 text-muted">Tidak ada data untuk barang ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- PAGINATION --}}
                <div class="p-3 border-top d-flex justify-content-center align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ $kartuStok->appends(request()->query())->previousPageUrl() }}" 
                           class="btn btn-sm btn-outline-secondary p-0 px-2 {{ $kartuStok->onFirstPage() ? 'disabled' : '' }}"
                           style="display: flex; align-items: center; justify-content: center; height: 31px;">
                           <i class="bi bi-chevron-left"></i>
                        </a>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white text-secondary border-end-0">Page</span>
                            <input type="number" class="form-control text-center px-1" style="width: 50px;" 
                                   value="{{ $kartuStok->currentPage() }}" min="1" max="{{ $kartuStok->lastPage() }}"
                                   onkeydown="handlePageJump(event, 'page')">
                            <span class="input-group-text bg-white text-secondary border-start-0">of {{ $kartuStok->lastPage() }}</span>
                        </div>
                        <a href="{{ $kartuStok->appends(request()->query())->nextPageUrl() }}" 
                           class="btn btn-sm btn-outline-secondary p-0 px-2 {{ $kartuStok->hasMorePages() ? '' : 'disabled' }}"
                           style="display: flex; align-items: center; justify-content: center; height: 31px;">
                           <i class="bi bi-chevron-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- DETAIL MODAL --}}
    <div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title" id="modalTitle">Detail Transaksi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="mb-2"><strong>No Nota:</strong> <span id="modalRef" class="fw-bold text-primary"></span></div>
                            <div class="mb-2"><strong>Tanggal:</strong> <span id="modalDate"></span></div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-2"><strong>Terkait:</strong> <span id="modalRelatedName"></span></div>
                            <div class="mb-2"><strong>Pembayaran:</strong> <span id="modalPaymentType"></span></div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-sm mb-4" id="modalDetailTable">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-center" style="width: 5%">No</th>
                                    <th style="width: 15%">Kode</th>
                                    <th style="width: 35%">Nama Barang</th>
                                    <th class="text-center" style="width: 10%">Jml</th>
                                    <th class="text-end col-money" style="width: 15%">Harga</th>
                                    <th class="text-end col-money" style="width: 20%">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody id="modalTableBody"></tbody>
                        </table>
                    </div>

                    <div class="row justify-content-end" id="modalFooterSummary">
                        <div class="col-md-6">
                            <table class="table table-borderless table-sm">
                                <tbody>
                                    <tr>
                                        <td class="text-end fw-bold">Subtotal:</td>
                                        <td class="text-end fw-bold" id="modalSubtotal">Rp 0</td>
                                    </tr>
                                    <tr id="modalDiskonRow" style="display: none;">
                                        <td class="text-end fw-bold">Diskon:</td>
                                        <td class="text-end fw-bold" id="modalDiskon">- Rp 0</td>
                                    </tr>
                                    <tr id="modalOngkirRow" style="display: none;">
                                        <td class="text-end fw-bold">Ongkir:</td>
                                        <td class="text-end fw-bold" id="modalOngkir">+ Rp 0</td>
                                    </tr>
                                    <tr class="border-top">
                                        <td class="text-end fw-bold fs-6">Grand Total:</td>
                                        <td class="text-end fw-bold fs-6 text-primary" id="modalTotal">Rp 0</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    {{-- Pesan Khusus Staff --}}
                    <div id="staffMessage" class="alert alert-secondary text-center small" style="display: none;">
                        <i class="bi bi-lock-fill me-1"></i> Detail keuangan disembunyikan untuk akun Staff.
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <a href="#" id="btnPrintModal" target="_blank" class="btn btn-primary disabled">
                        <i class="bi bi-printer"></i> Print
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    // --- LOAD DATA BARANG ---
    const dataEl = document.getElementById('page-data');
    const barangs = dataEl ? JSON.parse(dataEl.getAttribute('data-barangs')) : [];

    // --- AUTOCOMPLETE LOGIC ---
    const searchInput = document.getElementById('barang_search_input');
    const hiddenInput = document.getElementById('barang_id_input');
    const listContainer = document.getElementById('barang_list');
    const form = document.getElementById('filterForm');

    function renderList(query = '') {
        listContainer.innerHTML = '';
        
        // Filter logic: Check Name or Code
        const filtered = barangs.filter(item => {
            const term = query.toLowerCase();
            const nameMatch = item.nama_barang.toLowerCase().includes(term);
            const codeMatch = item.kode_barang.toLowerCase().includes(term);
            return nameMatch || codeMatch;
        });

        // Limit results to keep UI snappy
        const limited = filtered.slice(0, 50); 

        if (limited.length === 0) {
            listContainer.style.display = 'none';
            return;
        }

        limited.forEach(item => {
            const div = document.createElement('div');
            div.classList.add('autocomplete-item');
            
            // Visual styling based on status
            let nameHtml = item.nama_barang;
            let badgeHtml = `<span class="badge bg-light text-dark border me-2">${item.kode_barang}</span>`;
            
            // Check for deleted_at (needs to be parsed or checked as string depending on JSON)
            if (item.deleted_at) {
                div.classList.add('deleted-item');
                nameHtml += ' <span class="badge bg-danger ms-1" style="font-size: 0.65rem;">Terhapus</span>';
            }

            div.innerHTML = `
                <div class="d-flex align-items-center">
                    ${badgeHtml} <span class="text-dark">${nameHtml}</span>
                </div>
            `;

            div.addEventListener('click', function() {
                // Set Values
                searchInput.value = item.nama_barang;
                hiddenInput.value = item.id;
                listContainer.style.display = 'none';
                
                // Submit Form Immediately
                form.submit();
            });

            listContainer.appendChild(div);
        });

        listContainer.style.display = 'block';
    }

    // Event Listeners for Autocomplete
    searchInput.addEventListener('input', function() {
        renderList(this.value);
    });

    searchInput.addEventListener('focus', function() {
        // Show all or filtered list on focus
        renderList(this.value); 
    });

    // Close list when clicking outside
    document.addEventListener('click', function(e) {
        if (!searchInput.contains(e.target) && !listContainer.contains(e.target)) {
            listContainer.style.display = 'none';
        }
    });

    // Prevent form submit on Enter key in search input (improves UX)
    searchInput.addEventListener('keydown', function(e) {
        if(e.key === 'Enter') {
            e.preventDefault(); 
        }
    });

    // --- EXISTING MODAL LOGIC ---
    function formatMoney(value) {
        if (value === null || value === undefined || isNaN(value)) {
            return 'Rp 0';
        }
        return 'Rp ' + parseFloat(value).toLocaleString('id-ID');
    }

    function showDetail(ref, type) {
        const modal = new bootstrap.Modal(document.getElementById('detailModal'));
        const tbody = document.getElementById('modalTableBody');
        const btnPrint = document.getElementById('btnPrintModal');
        const title = document.getElementById('modalTitle');
        
        // Reset UI before fetching
        tbody.innerHTML = '<tr><td colspan="6" class="text-center">Loading...</td></tr>';
        document.getElementById('modalRef').innerText = ref;
        document.getElementById('modalDiskonRow').style.display = 'none';
        document.getElementById('modalOngkirRow').style.display = 'none';
        
        // Default View State
        document.getElementById('modalFooterSummary').style.display = 'flex';
        document.getElementById('staffMessage').style.display = 'none';
        document.querySelectorAll('.col-money').forEach(el => el.style.display = '');

        btnPrint.classList.add('disabled');
        btnPrint.removeAttribute('href');

        let queryType = type;
        if(!queryType) queryType = 'pembelian'; 

        // Fetch Data
        fetch(`/kartu_stock/detail?no_nota=${ref}&type=${queryType}`)
            .then(response => {
                if (!response.ok) throw new Error("Gagal mengambil data");
                return response.json();
            })
            .then(data => {
                title.innerText = data.title;
                document.getElementById('modalDate').innerText = data.date;
                document.getElementById('modalRelatedName').innerText = data.related_name || '-';
                document.getElementById('modalPaymentType').innerText = data.payment_type || '-';
                
                // --- LOGIKA HAK AKSES STAFF ---
                if (data.is_staff) {
                    // Sembunyikan Header Kolom Uang
                    document.querySelectorAll('.col-money').forEach(el => el.style.display = 'none');
                    // Sembunyikan Footer Total
                    document.getElementById('modalFooterSummary').style.display = 'none';
                    // Tampilkan Pesan Terkunci
                    document.getElementById('staffMessage').style.display = 'block';
                } else {
                    // Hanya populate data keuangan jika BUKAN staff
                    const info = data.additional_info || {};
                    document.getElementById('modalSubtotal').innerText = formatMoney(info.subtotal);
                    document.getElementById('modalTotal').innerText = formatMoney(info.grand_total);

                    if (info.diskon > 0) {
                        document.getElementById('modalDiskon').innerText = '- ' + formatMoney(info.diskon);
                        document.getElementById('modalDiskonRow').style.display = '';
                    }
                    if (info.ongkos_kirim > 0) {
                        document.getElementById('modalOngkir').innerText = '+ ' + formatMoney(info.ongkos_kirim);
                        document.getElementById('modalOngkirRow').style.display = '';
                    }
                }

                if(data.print_url && data.print_url !== '#') {
                    btnPrint.href = data.print_url;
                    btnPrint.classList.remove('disabled');
                }

                let rows = '';
                if (data.items && data.items.length > 0) {
                    data.items.forEach((item, index) => {
                        // Render sel harga/subtotal hanya jika bukan staff, atau render kosong/hidden
                        const moneyCells = data.is_staff ? '' : `
                            <td class="text-end">${formatMoney(item.harga)}</td>
                            <td class="text-end">${formatMoney(item.subtotal)}</td>
                        `;
                        
                        rows += `
                            <tr>
                                <td class="text-center">${index + 1}</td>
                                <td>${item.kode_barang || '-'}</td>
                                <td>${item.nama_barang}</td>
                                <td class="text-center">${item.jumlah}</td>
                                ${moneyCells}
                            </tr>
                        `;
                    });
                } else {
                    const colspan = data.is_staff ? 4 : 6;
                    rows = `<tr><td colspan="${colspan}" class="text-center">Tidak ada detail item.</td></tr>`;
                }
                tbody.innerHTML = rows;
            })
            .catch(err => {
                // Default colspan if error occurs (assume standard view for safety)
                tbody.innerHTML = `<tr><td colspan="6" class="text-center text-danger">Detail tidak tersedia atau akses dibatasi.</td></tr>`;
                console.error(err);
            });

        modal.show();
    }

    function handlePageJump(event, paramName) {
        if (event.key === 'Enter') {
            event.preventDefault();
            const page = event.target.value;
            const url = new URL(window.location.href);
            url.searchParams.set(paramName, page);
            window.location.href = url.toString();
        }
    }
</script>
@endsection