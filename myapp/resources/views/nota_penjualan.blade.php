@extends('layouts.app')

@section('styles')
<style>
    /* --- Table Layout & Borders --- */
    .purchase-table-container {
        overflow: visible; 
        border: none; 
    }
    
    .table-title-row * {
        border: none !important;
        outline: none !important;
        box-shadow: none !important;
    }

    .summary-table, .summary-table tr, .summary-table td {
        border: none !important;
        box-shadow: none !important;
        background: transparent !important;
    }

    .summary-table input, .summary-table .form-control, .summary-table .form-control-plaintext {
        border: none !important;
        outline: none !important;
        box-shadow: none !important;
        background: transparent !important;
    }

    .table-bordered { border: 1px solid #dee2e6; }
    .table > thead { border-bottom: 1px solid #dee2e6; }
    
    .table thead th {
        position: sticky; top: 0; background-color: #ffffff; z-index: 10; 
        border-bottom: none; text-align: center; vertical-align: middle;
        box-shadow: 0 2px 2px -1px rgba(0, 0, 0, 0.1); 
        border-right: 1px solid #dee2e6;
    }
    .table thead th:last-child { border-right: none; }

    .table tbody tr { height: 45px; }
    .table tbody td { 
        border-right: 1px solid #dee2e6; 
        vertical-align: middle !important;
    }
    .table tbody td:last-child { border-right: none; }

    .summary-table td, .main-table-summary-row td, .table tbody td {
        vertical-align: middle !important; 
        white-space: nowrap; line-height: 1.2;
    }

    .table-input-row td, .main-table-summary-row td:last-child { padding: 0 !important; }

    .table-input-row input, .main-table-summary-row select, .table-input-row .bg-light span { 
        height: 100%; width: 100%; border: none !important; background: transparent !important; 
        box-shadow: none !important; border-radius: 0; padding: 0 10px; font-size: 0.9rem;               
        color: #212529; display: block; line-height: 45px; 
    }

    .table-input-row .bg-light span:first-child { text-align: center; }
    .table-input-row td:nth-child(4) span, .table-input-row td:nth-child(5) span { text-align: right; font-weight: bold; }

    .table-input-row input:focus, .main-table-summary-row select:focus { 
        outline: none; background-color: #f8fafd !important; 
    }

    /* --- HIGH VISIBILITY INPUTS (Barang, Jml, Ongkir) --- */
    #in_barang, #in_jml, #in_ongkir {
        height: 34px !important;       
        width: 95% !important;         
        margin: 0 auto !important;    
        display: block;
        border: 1px solid #ced4da !important; 
        background-color: #ffffff !important; 
        border-radius: 4px !important;
        padding: 0 10px;
        line-height: normal !important; 
        box-shadow: inset 0 1px 2px rgba(0,0,0,0.075) !important;
    }

    /* Editable Jml cells in data rows */
    .data-row .editable-jml {
        height: 32px !important;
        width: 80% !important;
        margin: 0 auto !important;
        display: block;
        border: 1px solid #ced4da !important;
        background-color: #ffffff !important;
        border-radius: 4px !important;
        padding: 0 8px;
        text-align: center;
        font-size: 0.9rem;
        line-height: normal !important;
    }

    .data-row .editable-jml:focus {
        border-color: #86b7fe !important;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25) !important;
        outline: none;
    }

    #in_barang:focus, #in_jml:focus, #in_ongkir:focus {
        background-color: #ffffff !important;
        border-color: #86b7fe !important;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25) !important;
        outline: none;
    }

    /* --- DISABLED STATE --- */
    #in_barang:disabled, #in_jml:disabled {
        background-color: #e9ecef !important;
        cursor: not-allowed;
        color: #6c757d;
        border-color: #dee2e6 !important;
        box-shadow: none !important;
    }

     /* Ensure Autocomplete Wrapper respects the centering */
    .autocomplete-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 100%;
    }

    .main-table-summary-row select {
        height: 32px !important; width: 90% !important; margin: 0 auto; display: block;
        font-size: 0.9rem; border: 1px solid #ced4da !important; border-radius: 0.2rem;
        padding: 0 0.5rem; background-color: #fff !important; cursor: pointer;
    }

    .main-table-summary-row td.text-end { padding-right: 1rem !important; }
    
    .summary-table input.form-control, .summary-table .form-control-plaintext {
        border: 1px solid #dee2e6; border-radius: 0.2rem; height: 35px; padding: 0.2rem 0.5rem; font-size: 1rem;
    }
    .summary-table .form-control-plaintext { border: none; padding-left: 0; }

    /* Autocomplete */
    .autocomplete-wrapper { position: relative; width: 100%; height: 100%; }
    .autocomplete-list {
        position: absolute; top: 100%; left: 0; width: 100%; z-index: 1055;
        background: white; border: 1px solid #ced4da; border-top: none;
        max-height: 200px; overflow-y: auto; display: none;
    }
    .autocomplete-item { padding: 0.5rem 0.75rem; cursor: pointer; border-bottom: 1px solid #f0f0f0; font-size: 0.9rem; }
    .autocomplete-item:hover { background-color: #e9ecef; }

    input[readonly].form-control-plaintext { background-color: transparent; padding-left: 0; }
    .bg-light { background-color: #f8f9fa !important; }
    .placeholder-row td { color: #f0f0f0; }

    input[type=number]::-webkit-inner-spin-button, input[type=number]::-webkit-outer-spin-button { -webkit-appearance: none; margin: 0; }
    
    .table-title-label {
        border: 1px solid #dee2e6; padding: 0.375rem 0.75rem;
        border-radius: 0.25rem; display: inline-block; background-color: #f8f9fa;
    }
    
    .temp-alert {
        position: fixed; top: 20px; right: 20px; z-index: 9999;
        min-width: 300px; animation: slideInRight 0.3s ease-out;
    }

    @keyframes slideInRight {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }

    .summary-table #in_pelanggan {
        background-color: #f8f9fa !important; border: 1px solid #ced4da !important;
        border-radius: 0.25rem !important; height: 35px !important;
        padding: 0.2rem 0.5rem !important; font-size: 1rem !important;
    }
    .summary-table #in_pelanggan:focus {
        background-color: #ffffff !important; border-color: #86b7fe !important;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25) !important;
    }

    .summary-label {
        display: block; padding: 0.375rem 0.75rem; font-size: 0.9rem; color: #212529;
        line-height: 1.5; min-height: 38px; display: flex; align-items: center; justify-content: flex-end;
    }

    .main-table-summary-row td:last-child { padding: 0 !important; vertical-align: middle; }
</style>
@endsection

@section('content')
    <div class="container-fluid">
        <div id="page-data" 
             data-barangs="{{ $barangs }}" 
             data-pelanggans="{{ $pelanggan->pluck('nama_pelanggan') }}" 
             style="display: none;">
        </div>

        <h4 class="text-center mb-4">Nota Penjualan</h4>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        
        <form action="{{ route('nota.penjualan.store') }}" method="POST" id="notaForm" autocomplete="off">
            @csrf
            
            <div class="row table-title-row align-items-center justify-content-between mb-3">
                <div class="col-auto"><h5 class="mb-0 table-title-label">Tabel Nota Penjualan</h5></div>
                <div class="col-auto">
                    <table class="table table-borderless summary-table w-auto mb-0">
                        <tr>
                            <td class="text-end pe-3 align-middle">Tanggal:</td>
                            <td class="align-middle">
                                <input type="text" name="tanggal" class="form-control-plaintext" value="{{ date('Y-m-d') }}" readonly style="min-width: 120px;">
                            </td>
                        </tr>
                        <tr>
                        <td class="text-end pe-3">Pelanggan:</td>
                            <td>
                                <div class="autocomplete-wrapper" style="width: 200px;">
                                    <input type="text" id="in_pelanggan" name="pelanggan" class="form-control" placeholder="Pilih Pelanggan" required>
                                    <div id="pelanggan_list" class="autocomplete-list"></div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-end pe-3 align-middle">No Nota:</td>
                            <td class="align-middle">
                                <input type="text" name="no_nota" class="form-control-plaintext" value="{{ $autoNoNota }}" readonly style="min-width: 150px;">
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
            
            {{-- MAIN TABLE --}}
            <div class="row">
                <div class="col-md-12">
                    <div class="card shadow-sm">
                        <div class="card-body p-0">
                            <div class="table-responsive purchase-table-container">
                                <table class="table table-bordered table-striped mb-0" id="notaTable">
                                    <thead>
                                        <tr>
                                            <th style="width: 15%;">Kode Barang</th>     
                                            <th style="width: 35%;">Barang</th> <!-- Reduced for Aksi -->        
                                            <th class="text-center" style="width: 10%;">Jml</th>
                                            <th style="width: 15%;">Harga</th>
                                            <th style="width: 20%;">Total</th>
                                            <th style="width: 5%;">Aksi</th> <!-- NEW -->
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {{-- INPUT ROW --}}
                                        <tr class="table-input-row">
                                            <td class="bg-light text-center">
                                                <span id="in_kode_display">Auto</span>
                                                <input type="hidden" id="in_kode">
                                            </td>
                                            <td>
                                                <div class="autocomplete-wrapper">
                                                    {{-- DISABLED INITIALLY --}}
                                                    <input type="text" id="in_barang" placeholder="Cari Barang (Enter)" maxlength="100" disabled
                                                        oninput="validateInputLength(this, 100)">
                                                    <div id="barang_list" class="autocomplete-list"></div>
                                                </div>
                                            </td>
                                            <td>
                                                {{-- DISABLED INITIALLY --}}
                                                <input type="number" id="in_jml" placeholder="0" class="text-center" min="1" max="999" disabled
                                                    onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))"
                                                    oninput="validateQuantityPenjualan(this)">
                                            </td>
                                            <td class="text-end bg-light">
                                                <span id="in_harga_display">Rp. 0</span>
                                            </td>
                                            <td class="text-end bg-light fw-bold">
                                                <span id="in_total_display">Rp. 0</span>
                                            </td>
                                            <td></td> <!-- Empty for Input Row -->
                                            <input type="hidden" id="in_harga_raw" value="0">
                                            <input type="hidden" id="in_stok_raw" value="0">
                                        </tr>
                                        
                                        @for ($i = 0; $i < 5; $i++)
                                            <tr class="placeholder-row">
                                                <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
                                            </tr>
                                        @endfor

                                        <input type="hidden" name="subtotal_raw" id="subtotal_raw" value="0">
                                        <input type="hidden" name="ongkir_raw" id="ongkir_raw" value="0">
                                        <input type="hidden" name="total_raw" id="total_raw" value="0">

                                        {{-- SUMMARY ROWS --}}
                                        <tr class="main-table-summary-row border-top">
                                            <td colspan="3" class="border-0"></td> 
                                            <td class="text-end text-label">Ongkos Kirim</td>
                                            <td colspan="2">
                                                <input type="text" id="in_ongkir" name="ongkir" class="text-end" value="" placeholder="Rp. 0" 
                                                    onkeypress="return event.charCode >= 48 && event.charCode <= 57"
                                                    oninput="validateOngkirPenjualan(this)">
                                            </td>
                                        </tr>
                                        <tr class="main-table-summary-row">
                                            <td colspan="3" class="border-0"></td>
                                            <td class="fw-bold text-end text-label">Total</td>
                                            <td colspan="2" class="text-end"><span id="disp_grand_total" class="summary-label fw-bold">Rp. 0</span></td>
                                        </tr>
                                        <tr class="main-table-summary-row">
                                            <td colspan="3" class="border-0"></td>
                                            <td class="text-end text-label">Pembayaran</td>
                                            <td colspan="2">
                                                <select name="pembayaran">
                                                    <option value="cash">Cash</option>
                                                    <option value="transfer">Transfer</option>
                                                </select>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="d-flex justify-content-end mt-2">
                <button type="button" class="btn btn-danger me-2" id="batalPenjualan">Batal</button>
                <button type="submit" class="btn btn-success"><i class="bi bi-save me-1"></i> Simpan</button>
            </div>
        </form>

        {{-- Stock Warning Modal --}}
        <div class="modal fade" id="stockWarningModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h5 class="modal-title">Stok Tidak Cukup</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <p class="mb-3">Stok barang tidak mencukupi untuk permintaan ini.</p>
                        <div class="bg-light rounded p-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Stok Tersedia:</span>
                                <span class="fw-bold" id="modalCurrentStock">0</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Jumlah Input:</span>
                                <span class="fw-bold" id="modalNewQty">0</span>
                            </div>
                            <div class="d-flex justify-content-between border-top pt-2 mt-2">
                                <span>Selisih:</span>
                                <span class="fw-bold text-danger" id="modalRemainingStock">0</span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Success Modal --}}
        <div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
                <div class="modal-content">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title">Berhasil!</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4 text-center">
                        <i class="bi bi-check-circle-fill text-success fs-1 mb-3 d-block"></i>
                        <h5 class="mb-3">Data berhasil tersimpan!</h5>
                        <p class="text-muted">Nota penjualan telah berhasil disimpan ke database.</p>
                    </div>
                    <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Tutup</button>
                        <button type="button" class="btn btn-primary" onclick="printNota()">
                            <i class="bi bi-printer me-1"></i> Print Nota
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- CANCEL CONFIRMATION MODAL --}}
        <div class="modal fade" id="cancelModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-sm">
                <div class="modal-content text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-exclamation-circle text-danger" style="font-size: 3rem;"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Batalkan Transaksi?</h5>
                    <p class="text-muted small mb-4">Semua data yang telah diinput akan dihapus dan formulir akan direset.</p>
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tidak</button>
                        <button type="button" class="btn btn-danger" id="confirmCancelBtn">Ya, Batalkan</button>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection

@section('scripts')
<script>
    let lastSavedId = null;
    var dataElement = document.getElementById('page-data');
    var barangDb = [];
    var pelangganDb = [];
    var barangNames = [];

    if (dataElement) {
        if(dataElement.getAttribute('data-barangs')) {
            barangDb = JSON.parse(dataElement.getAttribute('data-barangs'));
            barangNames = barangDb.map(item => item.nama_barang);
        }
        if(dataElement.getAttribute('data-pelanggans')) {
            pelangganDb = JSON.parse(dataElement.getAttribute('data-pelanggans'));
        }
    }

    // --- CUSTOM AUTOCOMPLETE LOGIC ---
    function setupAutocomplete(inputId, listId, dataList, onSelect, showOnClick = false) {
        const input = document.getElementById(inputId);
        const list = document.getElementById(listId);

        function renderList(filterText = '') {
            list.innerHTML = '';
            const filtered = dataList.filter(item => 
                item.toLowerCase().includes(filterText.toLowerCase())
            );
            const limited = filtered.slice(0, 5); 

            if (limited.length === 0) {
                list.style.display = 'none';
                return;
            }

            limited.forEach(itemVal => {
                const item = document.createElement('div');
                item.classList.add('autocomplete-item');
                item.textContent = itemVal;
                item.addEventListener('click', function() {
                    input.value = itemVal;
                    list.style.display = 'none';
                    input.dispatchEvent(new Event('input'));
                    input.dispatchEvent(new Event('change'));
                    if (onSelect) onSelect(itemVal);
                });
                list.appendChild(item);
            });

            list.style.display = 'block';
        }

        // Only show on click if showOnClick is true
        if (showOnClick) {
            input.addEventListener('click', function() { 
                if (input.value.length > 0) {
                    renderList(input.value); 
                }
            });
        }
        
        input.addEventListener('input', function() { 
            // Show dropdown only when typing (input has value)
            if (input.value.length > 0) {
                renderList(input.value); 
            } else {
                list.style.display = 'none';
            }
        });
        
        document.addEventListener('click', function(e) {
            if (!input.contains(e.target) && !list.contains(e.target)) {
                list.style.display = 'none';
            }
        });
        
        // Hide dropdown on blur
        input.addEventListener('blur', function() {
            setTimeout(() => {
                if (!list.contains(document.activeElement)) {
                    list.style.display = 'none';
                }
            }, 200);
        });
    }

    // ENABLE INPUTS WHEN PELANGGAN SELECTED
    // For pelanggan: showOnClick = true
    setupAutocomplete('in_pelanggan', 'pelanggan_list', pelangganDb, function(val) {
        if(val) {
            document.getElementById('in_barang').disabled = false;
            document.getElementById('in_barang').focus();
        }
    }, true); // ← Added true for showOnClick

    // For barang: showOnClick = false
    setupAutocomplete('in_barang', 'barang_list', barangNames, null, false); // ← Added false for showOnClick

    // --- TABLE LOGIC ---
    const inBarang = document.getElementById('in_barang');
    const inKode = document.getElementById('in_kode');
    const inKodeDisplay = document.getElementById('in_kode_display');
    const inJml = document.getElementById('in_jml');
    const inPelanggan = document.getElementById('in_pelanggan'); 
    const inHargaDisplay = document.getElementById('in_harga_display');
    const inHargaRaw = document.getElementById('in_harga_raw');
    const inTotalDisplay = document.getElementById('in_total_display');
    const inOngkir = document.getElementById('in_ongkir');
    const inStokRaw = document.getElementById('in_stok_raw');
    const tableBody = document.querySelector('#notaTable tbody');

    let rowCount = 0;

    function formatRupiah(angka, prefix = 'Rp. ') {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiah = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);
        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }
        rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
        return prefix + rupiah;
    }

    function cleanRupiah(str) {
        if(!str) return 0;
        let clean = str.replace(/[^0-9,-]/g, '');
        return parseFloat(clean) || 0;
    }

    [inOngkir].forEach(el => {
        el.addEventListener('keyup', function(e) {
            let val = this.value.replace(/[^0-9]/g, '');
            if(val !== "") { this.value = formatRupiah(val); }
            calcGrandTotal();
        });
    });

    inBarang.addEventListener('input', function() {
        const val = this.value;
        const found = barangDb.find(b => b.nama_barang === val);
        if (found) {
            inKodeDisplay.textContent = found.kode_barang;
            inKode.value = found.kode_barang;
            
            let rawPrice = parseFloat(found.harga_jual);
            inHargaRaw.value = rawPrice;
            inHargaDisplay.textContent = formatRupiah(rawPrice.toString());
            
            inStokRaw.value = found.stok !== undefined ? found.stok : 9999;
            
            // Enable JML input
            inJml.disabled = false;
            inJml.focus();
            
            calcRowTotal();
        } else {
            inKodeDisplay.textContent = 'Auto';
            inKode.value = '';
            inHargaDisplay.textContent = 'Rp. 0';
            inHargaRaw.value = 0;
            inStokRaw.value = 0;
            inJml.disabled = true; // Disable if no barang found
        }
    });

    function calcRowTotal() {
        const q = parseFloat(inJml.value) || 0;
        const p = parseFloat(inHargaRaw.value) || 0;
        const total = q * p;
        inTotalDisplay.textContent = formatRupiah(total.toString());
    }

    inJml.addEventListener('input', calcRowTotal);

    inBarang.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault(); 
            if (this.value && inKode.value) {
                inJml.disabled = false;
                inJml.value = ''; 
                inJml.focus();    
            } else {
                showTempAlertPenjualan('Harap pilih barang dari daftar!', 'warning');
            }
        }
    });

    function getExistingQtyInTable(namaBarang) {
        let totalExisting = 0;
        const existingItems = document.querySelectorAll('input[name^="items"][name$="[nama_barang]"]');
        
        existingItems.forEach((itemInput) => {
            if (itemInput.value === namaBarang) {
                const row = itemInput.closest('tr');
                const qtyInput = row.querySelector('input[name$="[qty]"]');
                if (qtyInput) {
                    totalExisting += parseFloat(qtyInput.value) || 0;
                }
            }
        });
        return totalExisting;
    }

    inJml.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            
            if (!inPelanggan.value) {
                showTempAlertPenjualan('Harap pilih pelanggan terlebih dahulu!', 'warning');
                inPelanggan.focus();
                return;
            }

            if(!inBarang.value || !inKode.value) {
                showTempAlertPenjualan('Harap pilih barang terlebih dahulu!', 'warning');
                inBarang.focus();
                return;
            }

            if(!inJml.value || parseFloat(inJml.value) <= 0) {
                showTempAlertPenjualan('Jumlah tidak boleh 0 atau kosong!', 'warning');
                inJml.focus();
                return;
            }

            const qty = parseFloat(inJml.value);
            const currentStock = parseFloat(inStokRaw.value);
            const barangName = inBarang.value;
            
            const existingQty = getExistingQtyInTable(barangName);
            const totalRequired = qty + existingQty;

            if (totalRequired > currentStock) {
                const remainingStock = currentStock - totalRequired;
                
                document.getElementById('modalCurrentStock').textContent = currentStock;
                document.getElementById('modalNewQty').textContent = qty;
                document.getElementById('modalRemainingStock').textContent = remainingStock;
                
                const stockModal = new bootstrap.Modal(document.getElementById('stockWarningModal'));
                stockModal.show();
                
                // ⭐ RESET INPUT KE 0
                inJml.value = 0;
                calcRowTotal();
                return;
            }

            const existingRow = findExistingBarangRowPenjualan(barangName);
            
            if (existingRow) {
                mergeWithExistingRowPenjualan(existingRow, qty);
            } else {
                addNewRowPenjualan(barangName, qty, currentStock);
            }

            clearInputs();
            calcGrandTotal();
            inBarang.focus();
        }
    });

    function findExistingBarangRowPenjualan(barangName) {
        const dataRows = tableBody.querySelectorAll('.data-row');
        for (let row of dataRows) {
            const hiddenInput = row.querySelector('input[name$="[nama_barang]"]');
            if (hiddenInput && hiddenInput.value === barangName) {
                return row;
            }
        }
        return null;
    }

    function mergeWithExistingRowPenjualan(existingRow, newQty) {
        const qtyInput = existingRow.querySelector('.editable-jml');
        const hiddenQtyInput = existingRow.querySelector('input[name$="[qty]"]');
        const totalInput = existingRow.querySelector('.row-total');
        const hargaInput = existingRow.querySelector('input[name$="[harga]"]');
        
        const existingQty = parseFloat(qtyInput.value) || 0;
        const harga = parseFloat(hargaInput.value);
        
        const mergedQty = existingQty + newQty;
        const mergedTotal = mergedQty * harga;
        
        // Update the editable input and hidden inputs
        qtyInput.value = mergedQty;
        hiddenQtyInput.value = mergedQty;
        totalInput.value = mergedTotal;
        
        // Update the visual cells
        const totalCell = existingRow.querySelector('td:nth-child(5)');
        totalCell.innerHTML = `${formatRupiah(mergedTotal.toString())} <input type="hidden" name="${totalInput.name}" value="${mergedTotal}" class="row-total">`;
        
        // Trigger the change event to update calculations
        qtyInput.dispatchEvent(new Event('change'));
    }

    // Function to add new row with editable Jml cell
    function addNewRowPenjualan(barangName, qty, maxStock) {
        const buyPrice = parseFloat(inHargaRaw.value);
        const totalRaw = qty * buyPrice;
        
        const newRow = document.createElement('tr');
        newRow.classList.add('data-row'); 
        newRow.setAttribute('data-max-stock', maxStock);

        newRow.innerHTML = `
            <td class="text-center">${inKode.value}</td>
            <td class="text-center">${barangName} <input type="hidden" name="items[${rowCount}][nama_barang]" value="${barangName}"></td>
            <td class="text-center">
                <input type="number" class="editable-jml" value="${qty}" min="1" max="999" 
                       onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))"
                       oninput="validateRowQuantityPenjualan(this)">
                <input type="hidden" name="items[${rowCount}][qty]" value="${qty}">
            </td>
            <td class="text-end">${formatRupiah(buyPrice.toString())} <input type="hidden" name="items[${rowCount}][harga]" value="${buyPrice}"></td>
            <td class="text-end">${formatRupiah(totalRaw.toString())} <input type="hidden" name="items[${rowCount}][total]" value="${totalRaw}" class="row-total"></td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-light text-danger p-0" onclick="removeRow(this)" title="Hapus">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `;

        // Add event listener for the editable Jml input
        const jmlInput = newRow.querySelector('.editable-jml');
        jmlInput.addEventListener('change', function() {
            updateRowFromJmlChangePenjualan(this);
        });
        
        jmlInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                this.blur();
            }
        });

        // --- NEW INSERT LOGIC ---
        const inputRow = document.querySelector('.table-input-row');
        if (inputRow && inputRow.nextSibling) {
            inputRow.parentNode.insertBefore(newRow, inputRow.nextSibling);
        } else {
            // Fallback
            const firstSummary = document.querySelector('.main-table-summary-row');
            tableBody.insertBefore(newRow, firstSummary);
        }
        
        // Remove LAST placeholder
        const placeholders = tableBody.querySelectorAll('.placeholder-row');
        if (placeholders.length > 0) {
            placeholders[placeholders.length - 1].remove();
        }
        
        rowCount++;
    }

    // Function to update row when Jml is changed
    function updateRowFromJmlChangePenjualan(input) {
        const row = input.closest('tr');
        const qty = parseFloat(input.value) || 0;
        
        // Validate quantity
        if (qty < 1) {
            input.value = 1;
            showTempAlertPenjualan('Jumlah minimal 1', 'warning');
            return;
        }
        
        if (qty > 999) {
            input.value = 999;
            showTempAlertPenjualan('Jumlah tidak boleh lebih dari 999', 'warning');
            return;
        }
        
        // Check stock limits
        const maxStock = parseFloat(row.getAttribute('data-max-stock')) || 0;
        const barangName = row.querySelector('input[name$="[nama_barang]"]').value;
        const existingQty = getExistingQtyForOtherRowsPenjualan(barangName, row);
        const totalReq = qty + existingQty;
        
        if (totalReq > maxStock) {
            input.value = maxStock - existingQty; // Set to max available
            showTempAlertPenjualan(`Maksimal jumlah untuk barang ini adalah ${maxStock - existingQty}`, 'warning');
        }
        
        // Update hidden qty input
        const hiddenQtyInput = row.querySelector('input[name$="[qty]"]');
        hiddenQtyInput.value = input.value;
        
        // Recalculate total
        const harga = parseFloat(row.querySelector('input[name$="[harga]"]').value) || 0;
        const total = parseFloat(input.value) * harga;
        
        const totalInput = row.querySelector('.row-total');
        totalInput.value = total;
        
        const totalCell = row.querySelector('td:nth-child(5)');
        totalCell.innerHTML = `${formatRupiah(total.toString())} <input type="hidden" name="${totalInput.name}" value="${total}" class="row-total">`;
        
        // Update grand total
        calcGrandTotal();
    }

    // Helper function to get existing quantity for other rows (excluding current row)
    function getExistingQtyForOtherRowsPenjualan(barangName, currentRow) {
        let total = 0;
        document.querySelectorAll('.data-row').forEach(row => {
            if (row !== currentRow && 
                row.querySelector('input[name$="[nama_barang]"]').value === barangName) {
                const qty = parseFloat(row.querySelector('input[name$="[qty]"]').value) || 0;
                total += qty;
            }
        });
        return total;
    }

    // Validation for row quantity inputs
    function validateRowQuantityPenjualan(input) {
        let value = parseFloat(input.value) || 0;
        
        if (input.value > 999) {
            input.value = 999;
            showTempAlertPenjualan('Jumlah tidak boleh lebih dari 999', 'warning');
        }
        if (value < 1 && input.value !== '') {
            input.value = 1;
            showTempAlertPenjualan('Jumlah minimal 1', 'warning');
        }
    }

    // --- REMOVE ROW FUNCTION ---
    window.removeRow = function(btn) {
        btn.closest('tr').remove();
        
        // Restore placeholder if needed
        const currentRows = document.querySelectorAll('.data-row').length;
        const currentPlaceholders = document.querySelectorAll('.placeholder-row').length;
        const needed = 5 - currentRows - currentPlaceholders;
        
        if (needed > 0) {
            for(let i=0; i<needed; i++) {
                const tr = document.createElement('tr');
                tr.className = 'placeholder-row';
                tr.innerHTML = '<td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>';
                const firstSummary = document.querySelector('.main-table-summary-row');
                tableBody.insertBefore(tr, firstSummary);
            }
        }
        
        calcGrandTotal();
    }

    function clearInputs() {
        // Keep customer selected, but clear items
        inBarang.value = ''; 
        inKodeDisplay.textContent = 'Auto';
        inKode.value = '';
        inJml.value = ''; 
        inJml.disabled = true; // Disable until new barang selected
        inHargaDisplay.textContent = 'Rp. 0';
        inTotalDisplay.textContent = 'Rp. 0';
        inHargaRaw.value = 0; 
        inStokRaw.value = 0;
    }

    function calcGrandTotal() {
        let subtotal = 0;
        document.querySelectorAll('.row-total').forEach(el => { subtotal += parseFloat(el.value); });
        
        const ongkir = cleanRupiah(inOngkir.value);
        const grandTotal = subtotal + ongkir;

        document.getElementById('disp_grand_total').textContent = formatRupiah(grandTotal.toString());
        document.getElementById('subtotal_raw').value = subtotal;
        document.getElementById('ongkir_raw').value = ongkir;
        document.getElementById('total_raw').value = grandTotal;
    }

    function validateQuantityPenjualan(input) {
        let value = parseFloat(input.value) || 0;
        
        if (input.value > 999) {
            input.value = 999;
            showTempAlertPenjualan('Jumlah tidak boleh lebih dari 999', 'warning');
        }
        if (value < 1 && input.value !== '') {
            input.value = 1;
            showTempAlertPenjualan('Jumlah minimal 1', 'warning');
        }
        calcRowTotal();
    }

    function validateOngkirPenjualan(input) {
        let rawValue = cleanRupiah(input.value);
        const maxOngkir = 50000000;
        
        if (rawValue > maxOngkir) {
            rawValue = maxOngkir;
            input.value = formatRupiah(rawValue.toString());
            showTempAlertPenjualan('Ongkos kirim tidak boleh lebih dari Rp. 50.000.000', 'warning');
        }
        if (rawValue > 0) {
            input.value = formatRupiah(rawValue.toString());
        }
        calcGrandTotal();
    }

    function showTempAlertPenjualan(message, type = 'warning') {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
        alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(alertDiv);
        setTimeout(() => {
            if (alertDiv.parentNode) {
                alertDiv.remove();
            }
        }, 3000);
    }

    document.getElementById('notaForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const pelanggan = document.getElementById('in_pelanggan');
        const items = document.querySelectorAll('.data-row').length;
        
        if (!pelanggan || !pelanggan.value) {
            showTempAlertPenjualan('Harap pilih pelanggan!', 'warning');
            return;
        }
        
        if (items === 0) {
            showTempAlertPenjualan('Harap tambahkan minimal 1 barang!', 'warning');
            return;
        }

        // ⭐ VALIDASI ULANG STOK SEBELUM SIMPAN
        let stockError = false;
        document.querySelectorAll('.data-row').forEach(row => {
            const qtyVal = parseFloat(row.querySelector('input[name$="[qty]"]').value) || 0;
            const maxVal = parseFloat(row.getAttribute('data-max-stock')) || 0;
            if (qtyVal > maxVal) {
                stockError = true;
            }
        });

        if (stockError) {
            showTempAlertPenjualan('Gagal: Ada barang dengan jumlah melebihi stok yang tersedia!', 'danger');
            return;
        }

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || 
                        document.querySelector('input[name="_token"]')?.value;

        if (!csrfToken) {
            showTempAlertPenjualan('CSRF token tidak ditemukan!', 'danger');
            return;
        }

        const formData = new FormData(this);
        
        fetch(this.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                lastSavedId = data.id;
                
                const currentNoNota = document.querySelector('input[name="no_nota"]').value;
                const nextNoNota = getNextNoNotaPenjualan(currentNoNota);
                document.querySelector('input[name="no_nota"]').value = nextNoNota;
                
                const successModal = new bootstrap.Modal(document.getElementById('successModal'));
                successModal.show();
                
                resetFormPenjualan();
            } else {
                showTempAlertPenjualan('Gagal menyimpan data: ' + data.message, 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showTempAlertPenjualan('Terjadi kesalahan saat menyimpan data', 'danger');
        });
    });

    function resetFormPenjualan() {
        clearInputs();
        
        const dataRows = document.querySelectorAll('.data-row');
        dataRows.forEach(row => row.remove());
        
        rowCount = 0;
        document.getElementById('in_pelanggan').value = '';
        
        // Reset inputs to disabled state
        document.getElementById('in_barang').disabled = true;
        document.getElementById('in_jml').disabled = true;

        document.getElementById('in_ongkir').value = '';
        document.getElementById('disp_grand_total').textContent = 'Rp. 0';
        document.getElementById('subtotal_raw').value = '0';
        document.getElementById('ongkir_raw').value = '0';
        document.getElementById('total_raw').value = '0';
        document.querySelector('select[name="pembayaran"]').value = 'cash';
        
        const placeholderCount = document.querySelectorAll('.placeholder-row').length;
        if (placeholderCount < 5) {
            const tableBody = document.querySelector('#notaTable tbody');
            const firstSummary = document.querySelector('.main-table-summary-row');
            
            for (let i = placeholderCount; i < 5; i++) {
                const placeholderRow = document.createElement('tr');
                placeholderRow.classList.add('placeholder-row');
                placeholderRow.innerHTML = '<td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>';
                tableBody.insertBefore(placeholderRow, firstSummary);
            }
        }
    }

    document.getElementById('batalPenjualan').addEventListener('click', function() {
        const cancelModal = new bootstrap.Modal(document.getElementById('cancelModal'));
        cancelModal.show();
    });

    document.getElementById('confirmCancelBtn').addEventListener('click', function() {
        resetFormPenjualan();
        const modalEl = document.getElementById('cancelModal');
        const modal = bootstrap.Modal.getInstance(modalEl);
        if (modal) modal.hide();
    });

    function printNota() {
        if (!lastSavedId) {
            showTempAlertPenjualan('ID Nota tidak ditemukan. Harap simpan data terlebih dahulu.', 'warning');
            return;
        }
        const modalEl = document.getElementById('successModal');
        const modal = bootstrap.Modal.getInstance(modalEl);
        if (modal) modal.hide();

        const url = `/penjualan/print/${lastSavedId}`;
        window.open(url, 'PrintNota', 'height=600,width=800,scrollbars=yes');
    }

    function validateInputLength(input, maxLength) {
        if (input.value.length > maxLength) {
            input.value = input.value.substring(0, maxLength);
            showTempAlertPenjualan(`Input tidak boleh lebih dari ${maxLength} karakter`, 'warning');
        }
    }

    function getNextNoNotaPenjualan(currentNoNota) {
        const today = new Date();
        const day = String(today.getDate()).padStart(2, '0');
        const month = String(today.getMonth() + 1).padStart(2, '0');
        const year = today.getFullYear();
        const todayString = day + month + year;
        
        const prefix = 'PJ-' + todayString + '-';
        
        if (currentNoNota.startsWith(prefix)) {
            const currentNumber = parseInt(currentNoNota.slice(-3));
            const nextNumber = currentNumber + 1;
            return prefix + String(nextNumber).padStart(3, '0');
        } else {
            return prefix + '001';
        }
    }
</script>
@endsection