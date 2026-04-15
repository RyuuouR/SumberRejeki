@extends('layouts.app')

@section('styles')
<style>
    .table thead th {
        position: sticky; top: 0; background-color: #ffffff; z-index: 10;
        vertical-align: middle; text-align: center; border-bottom: 2px solid #dee2e6;
    }
    .table tbody td {
        background-color: #ffffff; vertical-align: middle;
        border-right: 1px solid #dee2e6; cursor: pointer;
    }
    .table tbody td:last-child { border-right: none; }
    .table tbody tr:hover td { background-color: #e9ecef; }
    .table-title-label {
        border: 1px solid #dee2e6; padding: 0.375rem 0.75rem; border-radius: 0.25rem;
        display: inline-block; background-color: #f8f9fa;
    }
    .table-container { border: 1px solid #dee2e6; border-radius: 0.25rem; margin-bottom: 1rem; }
    .date-input-group { width: 150px; }
    input[type=number]::-webkit-inner-spin-button, input[type=number]::-webkit-outer-spin-button { -webkit-appearance: none; margin: 0; }
    input[type=number] { -moz-appearance: textfield; }
</style>
@endsection

@section('content')
    <div class="container-fluid">
        <h4 class="text-center mb-4">
            Laporan Penjualan 
            <span class="badge bg-info text-dark" style="font-size: 0.7rem; vertical-align: middle;">
                Role: {{ Auth::check() ? Auth::user()->role : 'Guest' }}
            </span>
        </h4>
        
        {{-- CARD LAPORAN PENJUALAN --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white d-flex align-items-center flex-wrap">
                <h5 class="mb-0 table-title-label me-3">Tabel Laporan Penjualan</h5>
                <form action="{{ route('laporan.penjualan') }}" method="GET" class="d-flex flex-wrap align-items-center gap-2">
                    {{-- Hidden inputs to preserve retur filter state --}}
                    <input type="hidden" name="search_retur" value="{{ request('search_retur') }}">
                    <input type="hidden" name="start_retur" value="{{ request('start_retur') }}">
                    <input type="hidden" name="end_retur" value="{{ request('end_retur') }}">
                    
                    <div class="input-group w-auto me-3" style="max-width: 250px;">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                        <input type="text" name="search_jual" class="form-control border-start-0" placeholder="search nota/pelanggan..." value="{{ request('search_jual') }}">
                    </div>
                    <div class="input-group date-input-group me-2">
                        <input type="date" name="start_jual" class="form-control" value="{{ request('start_jual') }}">
                    </div>
                    <div class="input-group date-input-group">
                        <input type="date" name="end_jual" class="form-control" value="{{ request('end_jual') }}">
                    </div>
                    <button type="submit" class="btn btn-sm btn-secondary"><i class="bi bi-filter"></i></button>
                </form>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive table-container">
                    <table class="table table-bordered table-striped mb-0">
                        <thead><tr><th>No Nota</th><th>Tanggal</th><th>Pelanggan</th><th>Total</th></tr></thead>
                        <tbody>
                            @forelse($laporanPenjualan as $row)
                            <tr onclick="showDetailPenjualan('{{ $row->no_nota }}')">
                                <td class="text-center fw-bold text-primary">{{ $row->no_nota }}</td>
                                <td class="text-center">{{ \Carbon\Carbon::parse($row->tanggal)->format('d-m-Y') }}</td>
                                <td>{{ $row->nama_pelanggan }}</td>
                                <td class="text-end fw-bold">Rp {{ number_format($row->grand_total, 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center text-muted">Tidak ada data penjualan.</td></tr>
                            @endforelse
                            {{-- Spacer Rows --}}
                            @php $remaining = 6 - $laporanPenjualan->count(); @endphp
                            @if($remaining > 0 && $laporanPenjualan->count() > 0)
                                @for ($i = 0; $i < $remaining; $i++) <tr><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr> @endfor
                            @elseif($laporanPenjualan->count() == 0)
                                @for ($i = 0; $i < 5; $i++) <tr><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr> @endfor
                            @endif
                        </tbody>
                    </table>
                </div>
                <div class="p-3 border-top d-flex justify-content-center align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ $laporanPenjualan->appends(request()->query())->previousPageUrl() }}" class="btn btn-sm btn-outline-secondary p-0 px-2 {{ $laporanPenjualan->onFirstPage() ? 'disabled' : '' }}"><i class="bi bi-chevron-left"></i></a>
                        <div class="input-group input-group-sm">
                            <input type="number" class="form-control text-center px-1" style="width: 50px;" value="{{ $laporanPenjualan->currentPage() }}" min="1" max="{{ $laporanPenjualan->lastPage() }}" onkeydown="handlePageJump(event, 'page_jual')">
                            <span class="input-group-text bg-white text-secondary">of {{ $laporanPenjualan->lastPage() }}</span>
                        </div>
                        <a href="{{ $laporanPenjualan->appends(request()->query())->nextPageUrl() }}" class="btn btn-sm btn-outline-secondary p-0 px-2 {{ $laporanPenjualan->hasMorePages() ? '' : 'disabled' }}"><i class="bi bi-chevron-right"></i></a>
                    </div>
                </div>
            </div>
        </div>

        {{-- CARD LAPORAN RETUR --}}
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex align-items-center flex-wrap">
                <h5 class="mb-0 table-title-label me-3">Tabel Retur Penjualan</h5>
                <form action="{{ route('laporan.penjualan') }}" method="GET" class="d-flex flex-wrap align-items-center gap-2">
                    {{-- Hidden inputs to preserve sales filter state --}}
                    <input type="hidden" name="search_jual" value="{{ request('search_jual') }}">
                    <input type="hidden" name="start_jual" value="{{ request('start_jual') }}">
                    <input type="hidden" name="end_jual" value="{{ request('end_jual') }}">
                    
                    <div class="input-group w-auto me-3" style="max-width: 250px;">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                        <input type="text" name="search_retur" class="form-control border-start-0" placeholder="search retur..." value="{{ request('search_retur') }}">
                    </div>
                    <div class="input-group date-input-group me-2">
                        <input type="date" name="start_retur" class="form-control" value="{{ request('start_retur') }}">
                    </div>
                    <div class="input-group date-input-group">
                        <input type="date" name="end_retur" class="form-control" value="{{ request('end_retur') }}">
                    </div>
                    <button type="submit" class="btn btn-sm btn-secondary"><i class="bi bi-filter"></i></button>
                </form>
            </div>
            
            <div class="card-body p-0">
                <div class="table-responsive table-container">
                    <table class="table table-bordered table-striped mb-0">
                        <thead><tr><th>No Nota</th><th>Tanggal</th><th>Pelanggan</th><th>Total Refund</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse($laporanRetur as $row)
                            <tr onclick="showDetailReturPenjualan('{{ $row->no_retur }}')">
                                <td class="text-center fw-bold text-danger">{{ $row->no_retur }}</td>
                                <td class="text-center">{{ \Carbon\Carbon::parse($row->tanggal)->format('d-m-Y') }}</td>
                                <td>{{ $row->nama_pelanggan }}</td>
                                <td class="text-end fw-bold">Rp {{ number_format($row->grand_total, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    @if($row->status == 'pending') <span class="badge bg-warning text-dark">Diproses</span>
                                    @elseif($row->status == 'diterima') <span class="badge bg-success">Diterima</span>
                                    @elseif($row->status == 'ditolak') <span class="badge bg-danger">Ditolak</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center text-muted">Tidak ada data retur.</td></tr>
                            @endforelse
                            {{-- Spacer Rows --}}
                            @php $remainR = 6 - $laporanRetur->count(); @endphp
                            @if($remainR > 0 && $laporanRetur->count() > 0)
                                @for ($i = 0; $i < $remainR; $i++) <tr><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr> @endfor
                            @elseif($laporanRetur->count() == 0)
                                @for ($i = 0; $i < 5; $i++) <tr><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr> @endfor
                            @endif
                        </tbody>
                    </table>
                </div>
                <div class="p-3 border-top d-flex justify-content-center align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ $laporanRetur->appends(request()->query())->previousPageUrl() }}" class="btn btn-sm btn-outline-secondary p-0 px-2 {{ $laporanRetur->onFirstPage() ? 'disabled' : '' }}"><i class="bi bi-chevron-left"></i></a>
                        <div class="input-group input-group-sm">
                            <input type="number" class="form-control text-center px-1" style="width: 50px;" value="{{ $laporanRetur->currentPage() }}" min="1" max="{{ $laporanRetur->lastPage() }}" onkeydown="handlePageJump(event, 'page_retur')">
                            <span class="input-group-text bg-white text-secondary">of {{ $laporanRetur->lastPage() }}</span>
                        </div>
                        <a href="{{ $laporanRetur->appends(request()->query())->nextPageUrl() }}" class="btn btn-sm btn-outline-secondary p-0 px-2 {{ $laporanRetur->hasMorePages() ? '' : 'disabled' }}"><i class="bi bi-chevron-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL PENJUALAN --}}
    <div class="modal fade" id="detailModalPenjualan" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title" id="modalTitlePenjualan">Detail Penjualan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-6"><strong>No Nota:</strong> <span id="modalRefPenjualan"></span></div>
                        <div class="col-6 text-end"><strong>Tanggal:</strong> <span id="modalDatePenjualan"></span></div>
                    </div>
                    <div class="table-responsive mb-3">
                        <table class="table table-sm table-bordered">
                            <thead class="table-light"><tr><th>Kode Barang</th><th>Barang</th><th class="text-center">Jml</th><th class="text-end">Harga</th><th class="text-end">Subtotal</th></tr></thead>
                            <tbody id="modalTableBodyPenjualan"></tbody>
                        </table>
                    </div>
                    <div class="row justify-content-end">
                        <div class="col-md-6">
                            <table class="table table-sm table-borderless">
                                <tr><td class="text-end"><strong>Subtotal:</strong></td><td class="text-end" width="40%"><span id="modalSubtotalPenjualan">Rp 0</span></td></tr>
                                <tr><td class="text-end"><strong>Diskon:</strong></td><td class="text-end"><span id="modalDiskonPenjualan">Rp 0</span></td></tr>
                                <tr><td class="text-end"><strong>Ongkos Kirim:</strong></td><td class="text-end"><span id="modalOngkirPenjualan">Rp 0</span></td></tr>
                                <tr class="border-top"><td class="text-end"><strong>Total:</strong></td><td class="text-end fw-bold"><span id="modalTotalPenjualan">Rp 0</span></td></tr>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-primary" onclick="printDetailPenjualan()"><i class="bi bi-printer"></i> Print</button>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL RETUR PENJUALAN --}}
    <div class="modal fade" id="detailModalRetur" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title" id="modalTitleRetur">Detail Retur Penjualan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-6"><strong>No Retur:</strong> <span id="modalRefRetur"></span></div>
                        <div class="col-6 text-end"><strong>Tanggal:</strong> <span id="modalDateRetur"></span></div>
                    </div>
                    <div class="table-responsive mb-3">
                        <table class="table table-sm table-bordered">
                            <thead class="table-light"><tr><th>Kode Barang</th><th>Barang</th><th class="text-center">Jml</th><th class="text-end">Nilai Refund</th><th class="text-end">Total Refund</th></tr></thead>
                            <tbody id="modalTableBodyRetur"></tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-3 p-2 bg-light rounded">
                         <div class="d-flex align-items-center">
                            <strong class="me-2">Status:</strong>
                            
                            <!-- Display Badge -->
                            <span id="modalStatusDisplay" class="badge bg-secondary" style="display:none;"></span>

                            <!-- Edit Controls (Only for Owner) -->
                            @if(Auth::check() && Auth::user()->role === 'owner')
                                <div id="modalStatusControls" style="display:none;">
                                    <select id="modalStatusSelect" class="form-select form-select-sm d-inline-block" style="width: auto;">
                                        <option value="pending">Diproses</option>
                                        <option value="diterima">Diterima</option>
                                        <option value="ditolak">Ditolak</option>
                                    </select>
                                    <button id="btnSaveStatus" onclick="saveStatusRetur()" class="btn btn-sm btn-primary ms-2">Simpan</button>
                                </div>
                            @endif
                         </div>
                        <div class="text-end"><strong>Total Refund:</strong> <span id="modalTotalRetur" class="fw-bold">Rp 0</span></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-primary" onclick="printReturPenjualan()"><i class="bi bi-printer"></i> Print</button>
                </div>
            </div>
        </div>
    </div>

    {{-- STATUS CHANGE CONFIRMATION MODAL --}}
    <div class="modal fade" id="statusConfirmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content text-center p-4">
                <div class="mb-3">
                    <i class="bi bi-exclamation-circle text-warning" style="font-size: 3rem;"></i>
                </div>
                <h5 class="fw-bold mb-2">Ubah Status?</h5>
                <p class="text-muted small mb-4">
                    Status akan diubah menjadi <strong id="confStatusName" class="text-dark"></strong>.
                    <br>Stok dan Kas akan disesuaikan otomatis.
                    <br><span class="text-danger fw-bold">PERINGATAN: Status ini tidak dapat diubah lagi!</span>
                </p>
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" onclick="executeStatusUpdate()">Ya, Simpan</button>
                </div>
            </div>
        </div>
    </div>

    {{-- INFO MODAL --}}
    <div class="modal fade" id="infoModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content text-center p-4">
                <div class="mb-3">
                    <i id="infoModalIcon" class="bi" style="font-size: 3rem;"></i>
                </div>
                <h5 id="infoModalTitle" class="fw-bold mb-2"></h5>
                <p id="infoModalMessage" class="text-muted small mb-4"></p>
                <button type="button" class="btn btn-primary w-100" data-bs-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    let currentPenjualanId = null;

    function showDetailPenjualan(noNota) {
        const modal = new bootstrap.Modal(document.getElementById('detailModalPenjualan'));
        const tbody = document.getElementById('modalTableBodyPenjualan');
        tbody.innerHTML = '<tr><td colspan="5" class="text-center">Loading...</td></tr>';
        document.getElementById('modalRefPenjualan').innerText = noNota;
        currentPenjualanId = null;
        
        fetch(`/laporan_penjualan/detail?no_nota=${noNota}`)
            .then(res => {
                if (!res.ok) throw new Error("Gagal mengambil data");
                return res.json();
            })
            .then(data => {
                if (data.error) throw new Error(data.error);

                currentPenjualanId = data.id;
                document.getElementById('modalTitlePenjualan').innerText = data.title;
                document.getElementById('modalDatePenjualan').innerText = data.date;
                document.getElementById('modalTotalPenjualan').innerText = 'Rp ' + data.total;
                
                if (data.additional_info) {
                    document.getElementById('modalSubtotalPenjualan').innerText = 'Rp ' + parseInt(data.additional_info.subtotal).toLocaleString('id-ID');
                    document.getElementById('modalDiskonPenjualan').innerText = 'Rp ' + parseInt(data.additional_info.diskon).toLocaleString('id-ID');
                    document.getElementById('modalOngkirPenjualan').innerText = 'Rp ' + parseInt(data.additional_info.ongkos_kirim).toLocaleString('id-ID');
                }

                let rows = '';
                if (data.items.length > 0) {
                    data.items.forEach(item => {
                        rows += `<tr>
                                <td>${item.kode_barang}</td><td>${item.nama_barang}</td>
                                <td class="text-center">${item.jumlah}</td>
                                <td class="text-end">Rp ${parseInt(item.harga).toLocaleString('id-ID')}</td>
                                <td class="text-end">Rp ${parseInt(item.subtotal).toLocaleString('id-ID')}</td>
                            </tr>`;
                    });
                } else { rows = '<tr><td colspan="5" class="text-center">Tidak ada detail item.</td></tr>'; }
                tbody.innerHTML = rows;
            })
            .catch(err => {
                console.error(err);
                tbody.innerHTML = '<tr><td colspan="5" class="text-center text-danger">Gagal memuat data (Check Console)</td></tr>';
            });
        modal.show();
    }

    function printDetailPenjualan() {
        if (!currentPenjualanId) return;
        window.open(`/penjualan/print/${currentPenjualanId}`, '_blank', 'height=600,width=800,scrollbars=yes');
    }

    function showDetailReturPenjualan(noRetur) {
        const modal = new bootstrap.Modal(document.getElementById('detailModalRetur'));
        const tbody = document.getElementById('modalTableBodyRetur');
        tbody.innerHTML = '<tr><td colspan="5" class="text-center">Loading...</td></tr>';
        
        const refEl = document.getElementById('modalRefRetur');
        if(refEl) refEl.innerText = noRetur;

        fetch(`/laporan_penjualan/detail_retur?no_retur=${noRetur}`)
            .then(res => {
                if (!res.ok) throw new Error("Gagal mengambil data");
                return res.json();
            })
            .then(data => {
                if (data.error) throw new Error(data.error);

                const elTitle = document.getElementById('modalTitleRetur');
                if(elTitle) elTitle.innerText = data.title;
                const elDate = document.getElementById('modalDateRetur');
                if(elDate) elDate.innerText = data.date;
                const elTotal = document.getElementById('modalTotalRetur');
                if(elTotal) elTotal.innerText = 'Rp ' + data.total;
                
                // Status Logic
                const statusSelect = document.getElementById('modalStatusSelect');
                const statusControls = document.getElementById('modalStatusControls');
                const statusDisplay = document.getElementById('modalStatusDisplay');
                const btnSave = document.getElementById('btnSaveStatus');

                let badgeClass = 'bg-secondary';
                let statusText = data.status || '-';
                if(data.status == 'pending') { statusText = 'Diproses'; badgeClass = 'bg-warning text-dark'; }
                else if(data.status == 'diterima') { statusText = 'Diterima'; badgeClass = 'bg-success'; }
                else if(data.status == 'ditolak') { statusText = 'Ditolak'; badgeClass = 'bg-danger'; }

                statusDisplay.innerText = statusText;
                statusDisplay.className = `badge ${badgeClass}`;

                // Logic for Showing Controls (Owner + Pending)
                let isOwner = statusControls !== null;
                let isPending = data.status === 'pending';

                if (isOwner && isPending) {
                    statusControls.style.display = 'block';
                    statusDisplay.style.display = 'none';
                    if(statusSelect) statusSelect.value = data.status;
                    if(btnSave) btnSave.disabled = false;
                } else {
                    if(statusControls) statusControls.style.display = 'none';
                    statusDisplay.style.display = 'inline-block';
                }

                let rows = '';
                if (data.items && data.items.length > 0) {
                    data.items.forEach(item => {
                        rows += `<tr>
                                <td>${item.kode_barang}</td><td>${item.nama_barang}</td>
                                <td class="text-center">${item.jumlah}</td>
                                <td class="text-end">Rp ${parseInt(item.harga).toLocaleString('id-ID')}</td>
                                <td class="text-end">Rp ${parseInt(item.subtotal).toLocaleString('id-ID')}</td>
                            </tr>`;
                    });
                } else { rows = '<tr><td colspan="5" class="text-center">Tidak ada detail item.</td></tr>'; }
                tbody.innerHTML = rows;
            })
            .catch(err => {
                console.error("Error loading retur:", err);
                tbody.innerHTML = '<tr><td colspan="5" class="text-center text-danger">Gagal memuat data (Check Console)</td></tr>';
            });
        modal.show();
    }

    function saveStatusRetur() {
        const selEl = document.getElementById('modalStatusSelect');
        if(!selEl) return;
        
        const newStatus = selEl.value;
        
        document.getElementById('confStatusName').innerText = newStatus.toUpperCase();
        
        const confirmModal = new bootstrap.Modal(document.getElementById('statusConfirmModal'));
        confirmModal.show();
    }

    function showInfoModal(type, title, message) {
        const modalEl = document.getElementById('infoModal');
        const iconEl = document.getElementById('infoModalIcon');
        const titleEl = document.getElementById('infoModalTitle');
        const msgEl = document.getElementById('infoModalMessage');

        if (type === 'success') {
            iconEl.className = 'bi bi-check-circle-fill text-success';
        } else {
            iconEl.className = 'bi bi-x-circle-fill text-danger';
        }

        titleEl.textContent = title;
        msgEl.textContent = message;

        const modal = new bootstrap.Modal(modalEl);
        modal.show();
    }

    function executeStatusUpdate() {
        const confirmModalEl = document.getElementById('statusConfirmModal');
        const confirmModalInstance = bootstrap.Modal.getInstance(confirmModalEl);
        if (confirmModalInstance) confirmModalInstance.hide();

        const refEl = document.getElementById('modalRefRetur');
        const selEl = document.getElementById('modalStatusSelect');
        const btn = document.getElementById('btnSaveStatus');

        if(!refEl || !selEl) return;
        const noRetur = refEl.innerText;
        const newStatus = selEl.value;

        if(btn) btn.disabled = true;

        fetch('/laporan_penjualan/update_status', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ no_retur: noRetur, status: newStatus })
        }).then(res => res.json()).then(data => {
            if(data.error) throw new Error(data.error);
            showInfoModal('success', 'Berhasil', data.message);
            
            // Reload page to reflect changes in stock/status
            setTimeout(() => location.reload(), 1500); 

        }).catch(err => { 
            showInfoModal('error', 'Gagal', err.message || "Terjadi kesalahan");
            console.error(err); 
            if(btn) btn.disabled = false; 
        });
    }

    function printReturPenjualan() {
        const noRetur = document.getElementById('modalRefRetur').innerText;
        if (!noRetur) return;
        window.open(`/penjualan/print_retur/${noRetur}`, '_blank', 'height=600,width=800,scrollbars=yes');
    }

    function handlePageJump(event, paramName) {
        if (event.key === 'Enter') {
            event.preventDefault();
            const url = new URL(window.location.href);
            url.searchParams.set(paramName, event.target.value);
            window.location.href = url.toString();
        }
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        const today = new Date().toISOString().split('T')[0];
        document.querySelectorAll('input[type="date"]').forEach(i => i.setAttribute('max', today));
    });
</script>
@endsection