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
    
    /* Sticky Header */
    .table thead th {
        position: sticky; top: 0; background-color: #ffffff; z-index: 10; 
        border-bottom: none; text-align: center; vertical-align: middle;
        box-shadow: 0 2px 2px -1px rgba(0, 0, 0, 0.1); 
        border-right: 1px solid #dee2e6;
        font-size: 0.9rem;
    }
    .table thead th:last-child { border-right: none; }

    .table tbody tr { height: 45px; }
    .table tbody td { 
        border-right: 1px solid #dee2e6; 
        vertical-align: middle !important;
        padding: 0 5px !important;
        font-size: 0.9rem;
    }
    .table tbody td:last-child { border-right: none; }

    /* Input Row Styling */
    .table-input-row td { padding: 0 !important; }
    
    .table-input-row input, .data-row input, .data-row select { 
        height: 100%; width: 100%; border: none !important; background: transparent !important; 
        box-shadow: none !important; border-radius: 0; padding: 0 5px; font-size: 0.9rem;               
        color: #212529; display: block; line-height: 45px; 
    }

    /* Fixed Alignment for Spans in Input Row */
    .table-input-row .bg-light span {
        display: block;
        line-height: 45px;
        width: 100%;
    }
    .table-input-row .bg-light span { text-align: center; }
    
    /* FORCE RIGHT ALIGNMENT FOR PRICE/TOTAL CELLS */
    .table-input-row td:nth-child(7) span, 
    .table-input-row td:nth-child(9) span { 
        text-align: right !important; 
        font-weight: bold; 
        padding-right: 5px;
    }

    /* --- HIGH VISIBILITY INPUTS (Barang, Jml, Klaim, Ongkir) --- */
    #in_barang, #in_jml, #in_ongkir, #in_harga_klaim {
        height: 34px !important;       
        width: 95% !important;         
        margin: 0 auto !important;    
        display: block;
        border: 1px solid #ced4da !important; /* VISIBLE BORDER */
        background-color: #ffffff !important; /* WHITE BG */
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

    #in_barang:focus, #in_jml:focus, #in_ongkir:focus, #in_harga_klaim:focus {
        background-color: #ffffff !important;
        border-color: #86b7fe !important;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25) !important;
        outline: none;
    }

    /* --- DISABLED STATE STYLING --- */
    #in_barang:disabled, 
    #in_jml:disabled, 
    #in_harga_klaim:disabled,
    .table-input-row select:disabled { 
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

    /* Combo Box Styling */
    .table-input-row select {
        height: 100%; width: 100%; 
        border: 1px solid #ced4da !important; 
        background-color: #ffffff !important; 
        box-shadow: none !important; border-radius: 0; 
        padding: 0 30px 0 10px; 
        font-size: 0.9rem; color: #212529; cursor: pointer;
        display: block; 
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 0.75rem center;
        background-size: 16px 12px;
    }

    .table-input-row select:focus { 
        outline: none; 
        border-color: #86b7fe !important;
        box-shadow: inset 0 0 0 1px #86b7fe !important; 
    }

    .table-input-row input:focus { 
        outline: none; background-color: #f8fafd !important; 
    }

    /* Helpers */
    .bg-light { background-color: #f8f9fa !important; }
    .text-danger { color: #dc3545 !important; }
    
    /* Autocomplete */
    .autocomplete-wrapper { position: relative; width: 100%; height: 100%; }
    .autocomplete-list {
        position: absolute; top: 100%; left: 0; width: 100%; z-index: 1055;
        background: white; border: 1px solid #ced4da; border-top: none;
        max-height: 200px; overflow-y: auto; display: none;
    }
    .autocomplete-item { padding: 0.5rem 0.75rem; cursor: pointer; border-bottom: 1px solid #f0f0f0; font-size: 0.9rem; }
    .autocomplete-item:hover { background-color: #e9ecef; }

    /* Footer Summary Styling */
    .main-table-summary-row td { 
        border-bottom: 1px solid #dee2e6 !important; 
        border-right: 1px solid #dee2e6; 
        vertical-align: middle !important;
        height: 50px; 
    }
    
    .summary-label-text {
        font-weight: 600;
        color: #495057;
        padding-right: 1.5rem !important; 
    }

    .footer-value-text {
        font-size: 1.1rem;
        font-weight: 700;
        color: #212529;
        display: flex; 
        align-items: center;
        justify-content: flex-end;
        width: 100%; 
        height: 100%;
        padding-right: 10px;
    }

    .ongkir-input {
        border: none;
        background: transparent;
        text-align: right;
        width: 100%;
        height: 100%;
        padding-right: 10px;
        font-size: 1.1rem; 
        font-weight: 700;  
        color: #212529;
    }
    .ongkir-input:focus { outline: none; background-color: #f8fafd; }

    .grand-total-row {
        background-color: transparent !important;
        border-top: 2px solid #dee2e6 !important;
    }
    
    .table-title-label {
        border: 1px solid #dee2e6; padding: 0.375rem 0.75rem;
        border-radius: 0.25rem; display: inline-block; background-color: #f8f9fa;
        font-weight: 600; color: #495057;
    }
    
    input[type=number]::-webkit-inner-spin-button, input[type=number]::-webkit-outer-spin-button { -webkit-appearance: none; margin: 0; }

    /* Temp Alert */
    .temp-alert {
        position: fixed; top: 20px; right: 20px; z-index: 9999;
        min-width: 300px; animation: slideInRight 0.3s ease-out;
    }
    @keyframes slideInRight {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
</style>
@endsection

@section('content')
    <div class="container-fluid">
        {{-- Data container --}}
        <div id="page-data" 
             data-barangs="{{ $barangs->toJson() }}" 
             data-suppliers="{{ $suppliers->toJson() }}"
             style="display: none;"></div>

        <h4 class="text-center mb-4">Retur Pembelian</h4>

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
                        <h5 class="mb-3">Retur Berhasil Disimpan!</h5>
                    </div>
                    <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Tutup</button>
                        <button type="button" class="btn btn-primary" onclick="printReturPembelian()">
                            <i class="bi bi-printer me-1"></i> Print Retur
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Cancel Modal --}}
        <div class="modal fade" id="cancelModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-sm">
                <div class="modal-content text-center p-4">
                    <div class="mb-3"><i class="bi bi-exclamation-circle text-danger" style="font-size: 3rem;"></i></div>
                    <h5 class="fw-bold mb-2">Batalkan Retur?</h5>
                    <p class="text-muted small mb-4">Semua data yang telah diinput akan dihapus.</p>
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tidak</button>
                        <button type="button" class="btn btn-danger" id="confirmCancelBtn">Ya, Batalkan</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Stock Warning Modal --}}
        <div class="modal fade" id="stockWarningModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h5 class="modal-title text-danger">Stok Tidak Cukup</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <p class="mb-3">Stok barang tidak mencukupi untuk retur ini.</p>
                        <div class="bg-light rounded p-3 border">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Stok Tersedia:</span>
                                <span class="fw-bold text-success" id="modalCurrentStock">0</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Jumlah Input:</span>
                                <span class="fw-bold text-danger" id="modalNewQty">0</span>
                            </div>
                            <div class="d-flex justify-content-between border-top pt-2 mt-2">
                                <span>Kekurangan:</span>
                                <span class="fw-bold text-danger" id="modalDiff">0</span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Mengerti</button>
                    </div>
                </div>
            </div>
        </div>
        
        <form action="{{ route('retur.pembelian.store') }}" method="POST" id="returForm" autocomplete="off">
            @csrf
            
            {{-- HEADER SELECTION --}}
            <div class="row table-title-row align-items-center justify-content-between mb-3">
                <div class="col-auto"><h5 class="mb-0 table-title-label">Tabel Retur Pembelian</h5></div>
                <div class="col-auto">
                    <table class="table table-borderless summary-table w-auto mb-0">
                        <tr>
                            <td class="text-end pe-3 align-middle">Tanggal:</td>
                            <td class="align-middle">
                                <input type="text" name="tanggal" class="form-control-plaintext" value="{{ date('Y-m-d') }}" readonly style="min-width: 120px;">
                            </td>
                        </tr>
                        <tr>
                            <td class="text-end pe-3 align-middle">Supplier:</td>
                            <td class="align-middle">
                                <div class="autocomplete-wrapper" style="width: 200px;">
                                    <input type="text" id="in_supplier" name="supplier" class="form-control" placeholder="Cari Supplier..." style="border: 1px solid #ced4da !important; border-radius: 0.25rem;" required>
                                    <div id="supplier_list" class="autocomplete-list"></div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-end pe-3 align-middle">No Retur:</td>
                            <td class="align-middle"><input type="text" name="no_retur" class="form-control-plaintext" value="{{ $autoNoRetur }}" readonly></td>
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
                                <table class="table table-bordered table-striped mb-0" id="returTable">
                                    <thead>
                                        <tr>
                                            <th style="width: 10%;">Kode</th>     
                                            <th style="width: 20%;">Barang</th> {{-- ADJUSTED TO 20% --}}        
                                            <th style="width: 7%;">S.Toko</th> 
                                            <th style="width: 7%;">S.Rusak</th>
                                            <th style="width: 10%;">Sumber</th>
                                            <th style="width: 7%;">Jml</th>
                                            <th style="width: 12%;">Harga Beli</th>
                                            <th style="width: 12%;">Klaim (Rp)</th> 
                                            <th style="width: 10%;">Total</th>
                                            <th style="width: 5%;">Aksi</th> </tr>
                                    </thead>
                                    <tbody id="tableBody">
                                        {{-- INPUT ROW --}}
                                        <tr class="table-input-row">
                                            <td class="bg-light text-center">
                                                <span id="in_kode_display">Auto</span>
                                                <input type="hidden" id="in_kode">
                                            </td>
                                            <td>
                                                <div class="autocomplete-wrapper">
                                                    {{-- INITIALLY DISABLED UNTIL SUPPLIER SELECTED --}}
                                                    <input type="text" id="in_barang" placeholder="Cari Barang (Enter)" disabled>
                                                    <div id="barang_list" class="autocomplete-list"></div>
                                                </div>
                                            </td>
                                            <td class="bg-light text-center"><span id="in_stok_toko_disp">0</span></td>
                                            <td class="bg-light text-center text-danger"><span id="in_stok_rusak_disp">0</span></td>
                                            <td>
                                                {{-- INITIALLY DISABLED UNTIL BARANG SELECTED --}}
                                                <select id="in_sumber" class="form-select" disabled>
                                                    <option value="stok_utama">Stok Toko</option>
                                                    <option value="stok_rusak">Stok Rusak</option>
                                                </select>
                                            </td>
                                            <td>
                                                {{-- INITIALLY DISABLED UNTIL BARANG SELECTED --}}
                                                <input type="number" id="in_jml" placeholder="0" class="text-center" min="1" max="999" disabled
                                                    onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))">
                                            </td>
                                            <td class="text-end bg-light">
                                                <span id="in_harga_beli_disp">Rp. 0</span>
                                            </td>
                                            <td>
                                                {{-- INITIALLY DISABLED UNTIL BARANG SELECTED --}}
                                                <input type="text" id="in_harga_klaim" class="text-end" value="Rp. 0" disabled>
                                            </td>
                                            <td class="text-end bg-light fw-bold">
                                                <span id="in_total_disp">Rp. 0</span>
                                            </td>
                                            <td></td> {{-- Hidden Fields --}}
                                            <input type="hidden" id="in_harga_beli_raw" value="0">
                                            <input type="hidden" id="in_harga_klaim_raw" value="0">
                                            <input type="hidden" id="in_real_stok_toko" value="0">
                                            <input type="hidden" id="in_real_stok_rusak" value="0">
                                        </tr>

                                        {{-- Placeholders --}}
                                        @for ($i = 0; $i < 8; $i++)
                                            <tr class="placeholder-row">
                                                <td colspan="10">&nbsp;</td>
                                            </tr>
                                        @endfor
                                    </tbody>

                                    <tfoot style="border-top: 2px solid #dee2e6;">
                                        <input type="hidden" name="total_refund_raw" id="total_refund_raw" value="0">
                                        <input type="hidden" name="ongkir_raw" id="ongkir_raw" value="0">

                                        <tr class="main-table-summary-row border-top">
                                            <td colspan="8" class="text-end pe-4 summary-label-text">Ongkos Kirim</td>
                                            <td colspan="2" class="p-0">
                                                <input type="text" id="in_ongkir" name="ongkir" class="ongkir-input" value="" placeholder="Rp. 0" 
                                                    onkeypress="return event.charCode >= 48 && event.charCode <= 57">
                                            </td>
                                        </tr>
                                        
                                        <tr class="main-table-summary-row grand-total-row">
                                            <td colspan="8" class="text-end pe-4 summary-label-text align-middle">Total Refund Akhir</td>
                                            <td colspan="2" class="p-0">
                                                <span id="disp_grand_total" class="footer-value-text">Rp. 0</span>
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="d-flex justify-content-end mt-2">
                <button type="button" class="btn btn-danger me-2" id="btnBatal">Batal</button>
                <button type="submit" class="btn btn-success"><i class="bi bi-save me-1"></i> Simpan Retur</button>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
<script>
    let lastSavedNoRetur = null;
    let rowCount = 0;
    
    // Data Sources
    var dataElement = document.getElementById('page-data');
    var barangsDb = [];
    var suppliersDb = [];

    if (dataElement) {
        if (dataElement.getAttribute('data-barangs')) {
            try { barangsDb = JSON.parse(dataElement.getAttribute('data-barangs')); } catch(e) {}
        }
        if (dataElement.getAttribute('data-suppliers')) {
            try { suppliersDb = JSON.parse(dataElement.getAttribute('data-suppliers')); } catch(e) {}
        }
    }

    // Elements - Headers
    const inSupplier = document.getElementById('in_supplier');
    const inOngkir = document.getElementById('in_ongkir');
    
    // Elements - Input Row
    const inKode = document.getElementById('in_kode');
    const inKodeDisp = document.getElementById('in_kode_display');
    const inBarang = document.getElementById('in_barang');
    const inStokTokoDisp = document.getElementById('in_stok_toko_disp');
    const inStokRusakDisp = document.getElementById('in_stok_rusak_disp');
    const inSumber = document.getElementById('in_sumber');
    const inJml = document.getElementById('in_jml');
    const inHargaBeliDisp = document.getElementById('in_harga_beli_disp');
    const inHargaKlaim = document.getElementById('in_harga_klaim'); 
    const inTotalDisp = document.getElementById('in_total_disp');
    
    // Hidden Inputs
    const inHargaBeliRaw = document.getElementById('in_harga_beli_raw');
    const inHargaKlaimRaw = document.getElementById('in_harga_klaim_raw');
    const inRealStokToko = document.getElementById('in_real_stok_toko');
    const inRealStokRusak = document.getElementById('in_real_stok_rusak');

    const tableBody = document.getElementById('tableBody');

    // --- UTILS ---
    function formatRupiah(angka, prefix = 'Rp. ') {
        var number_string = angka.toString().replace(/[^,\d]/g, ''),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiah = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);
        if (ribuan) { separator = sisa ? '.' : ''; rupiah += separator + ribuan.join('.'); }
        return prefix + (split[1] != undefined ? rupiah + ',' + split[1] : rupiah);
    }
    function cleanRupiah(str) {
        if(!str) return 0;
        return parseFloat(str.toString().replace(/[^0-9]/g, '')) || 0;
    }

    function showTempAlert(message, type = 'warning') {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show temp-alert`;
        alertDiv.innerHTML = `${message}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>`;
        document.body.appendChild(alertDiv);
        setTimeout(() => alertDiv.remove(), 3000);
    }

    // --- AUTOCOMPLETE LOGIC ---
    function setupAutocomplete(inputId, listId, dataProviderFunc, displayFunc, onSelect) {
        const input = document.getElementById(inputId);
        const list = document.getElementById(listId);

        function renderList(filterText = '') {
            list.innerHTML = '';
            const data = dataProviderFunc(); 
            
            const filtered = data.filter(item => {
                const label = displayFunc(item).toLowerCase();
                return label.includes(filterText.toLowerCase());
            }).slice(0, 5); 

            if (filtered.length === 0) { list.style.display = 'none'; return; }

            filtered.forEach(itemVal => {
                const item = document.createElement('div');
                item.classList.add('autocomplete-item');
                item.textContent = displayFunc(itemVal);
                
                item.addEventListener('click', function() {
                    input.value = displayFunc(itemVal).split(' - ')[0]; 
                    list.style.display = 'none';
                    if(onSelect) onSelect(itemVal);
                });
                list.appendChild(item);
            });
            list.style.display = 'block';
        }

        input.addEventListener('click', function() { renderList(input.value); });
        input.addEventListener('input', function() { renderList(input.value); });
        document.addEventListener('click', function(e) { 
            if (!input.contains(e.target) && !list.contains(e.target)) list.style.display = 'none'; 
        });
    }

    setupAutocomplete('in_supplier', 'supplier_list', () => suppliersDb, (item) => item.nama_supplier, 
        function(supplier) {
            inBarang.disabled = false;
            inBarang.focus();
        }
    );

    setupAutocomplete('in_barang', 'barang_list', () => barangsDb, (item) => item.nama_barang, 
        function(item) {
            inKode.value = item.kode_barang;
            inKodeDisp.textContent = item.kode_barang;
            
            inRealStokToko.value = item.stok || 0;
            inRealStokRusak.value = item.stok_rusak || 0;
            inStokTokoDisp.textContent = item.stok || 0;
            inStokRusakDisp.textContent = item.stok_rusak || 0;
            
            let buyPrice = parseFloat(item.harga_beli || 0);
            inHargaBeliRaw.value = buyPrice;
            inHargaBeliDisp.textContent = formatRupiah(buyPrice);
            inHargaKlaimRaw.value = buyPrice;
            inHargaKlaim.value = formatRupiah(buyPrice);
            
            inJml.disabled = false;
            inSumber.disabled = false;
            inHargaKlaim.disabled = false; 
            inJml.focus();
            
            updateInputCalculations();
        }
    );

    // --- INPUT HANDLERS ---
    inSumber.addEventListener('change', updateInputCalculations);

    inHargaKlaim.addEventListener('change', function() {
        let val = cleanRupiah(this.value);
        this.value = formatRupiah(val);
        inHargaKlaimRaw.value = val;
        updateInputCalculations();
    });
    
    inHargaKlaim.addEventListener('keyup', function(e) {
        let val = this.value.replace(/[^0-9]/g, '');
        if(val !== "") { 
            this.value = formatRupiah(val); 
            inHargaKlaimRaw.value = parseFloat(val);
        } else {
            inHargaKlaimRaw.value = 0;
        }
        updateInputCalculations();
    });

    inJml.addEventListener('input', function() {
        let qty = parseFloat(this.value);
        if(qty > 999) {
            this.value = 999;
            showTempAlert('Maksimal jumlah retur adalah 999', 'warning');
        }
        updateInputCalculations();
    });

    function updateInputCalculations() {
        const qty = parseFloat(inJml.value) || 0;
        const price = parseFloat(inHargaKlaimRaw.value) || 0;
        const total = qty * price;
        inTotalDisp.textContent = formatRupiah(total);
    }

    inJml.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') { e.preventDefault(); addItemToTable(); }
    });
    inHargaKlaim.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') { e.preventDefault(); addItemToTable(); }
    });

    // --- ADD ITEM TO TABLE WITH EDITABLE JML ---
    function addItemToTable() {
        if (!inKode.value) { showTempAlert("Pilih barang dahulu"); return; }
        
        let qty = parseFloat(inJml.value);
        if(!qty || qty <= 0) { showTempAlert("Jumlah harus > 0"); return; }
        if(qty > 999) { qty = 999; showTempAlert('Maksimal jumlah retur adalah 999', 'warning'); }

        const sumber = inSumber.value;
        const stokToko = parseFloat(inRealStokToko.value);
        const stokRusak = parseFloat(inRealStokRusak.value);
        const manualKlaimPrice = parseFloat(inHargaKlaimRaw.value);
        
        // Get available stock based on source
        let availableStock = 0;
        if (sumber === 'stok_utama') {
            availableStock = stokToko;
        } else {
            availableStock = stokRusak;
        }
        
        // Calculate total requested quantity for this item and source
        const existingQty = getExistingQty(inKode.value, sumber);
        const totalReq = qty + existingQty;

        // Check if total requested exceeds available stock
        if (totalReq > availableStock) {
            document.getElementById('modalCurrentStock').textContent = availableStock;
            document.getElementById('modalNewQty').textContent = totalReq;
            document.getElementById('modalDiff').textContent = totalReq - availableStock;
            new bootstrap.Modal(document.getElementById('stockWarningModal')).show();
            return;
        }

        const existingRow = findRow(inKode.value, sumber);

        if (existingRow) {
            mergeWithExistingRow(existingRow, qty, manualKlaimPrice);
        } else {
            addNewRow(inBarang.value, inKode.value, stokToko, stokRusak, sumber, qty, manualKlaimPrice);
        }

        resetInputRow();
        calcGrandTotal();
        inBarang.focus();
    }

    // Function to add new row with editable Jml cell
    function addNewRow(barangName, kode, stokToko, stokRusak, sumber, qty, klaimPrice) {
        const total = qty * klaimPrice;
        
        const tr = document.createElement('tr');
        tr.className = 'data-row';
        tr.innerHTML = `
            <td class="text-center">${kode} <input type="hidden" name="items[${rowCount}][kode_barang]" value="${kode}"></td>
            <td>${barangName}</td>
            <td class="text-center">${stokToko}</td>
            <td class="text-center text-danger">${stokRusak}</td>
            <td>
                ${sumber === 'stok_utama' ? 'Stok Toko' : 'Stok Rusak'}
                <input type="hidden" name="items[${rowCount}][sumber]" value="${sumber}" class="row-sumber">
            </td>
            <td class="text-center">
                <input type="number" class="editable-jml" value="${qty}" min="1" max="999" 
                       onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))"
                       oninput="validateRowQuantity(this)">
                <input type="hidden" name="items[${rowCount}][qty]" value="${qty}" class="row-qty">
            </td>
            <td class="text-end">${formatRupiah(inHargaBeliRaw.value)}</td>
            <td class="text-end">
                <span class="disp-klaim">${formatRupiah(klaimPrice)}</span>
                <input type="hidden" name="items[${rowCount}][klaim_harga]" value="${klaimPrice}" class="row-klaim-price">
            </td>
            <td class="text-end fw-bold">
                <span class="disp-total">${formatRupiah(total)}</span>
                <input type="hidden" name="items[${rowCount}][total]" value="${total}" class="row-total">
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-light text-danger p-0" onclick="removeRow(this)" title="Hapus">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `;
        
        // Add event listener for the editable Jml input
        const jmlInput = tr.querySelector('.editable-jml');
        jmlInput.addEventListener('change', function() {
            updateRowFromJmlChange(this);
        });
        
        jmlInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                this.blur();
            }
        });

        const inputRow = document.querySelector('.table-input-row');
        if (inputRow && inputRow.nextSibling) {
            inputRow.parentNode.insertBefore(tr, inputRow.nextSibling);
        } else {
            tableBody.appendChild(tr);
        }

        // Remove placeholder
        const placeholders = tableBody.querySelectorAll('.placeholder-row');
        if (placeholders.length > 0) {
            placeholders[placeholders.length - 1].remove(); 
        }

        rowCount++;
    }

    // Function to merge with existing row
    function mergeWithExistingRow(existingRow, newQty, klaimPrice) {
        const jmlInput = existingRow.querySelector('.editable-jml');
        const hiddenQtyInput = existingRow.querySelector('.row-qty');
        const klaimPriceInput = existingRow.querySelector('.row-klaim-price');
        const totalInput = existingRow.querySelector('.row-total');
        
        const currentQty = parseFloat(jmlInput.value) || 0;
        const mergedQty = currentQty + newQty;
        
        // Get available stock from the existing row
        const kode = existingRow.querySelector('input[name$="[kode_barang]"]').value;
        const sumber = existingRow.querySelector('.row-sumber').value;
        const stokToko = parseFloat(existingRow.querySelector('td:nth-child(3)').textContent) || 0;
        const stokRusak = parseFloat(existingRow.querySelector('td:nth-child(4)').textContent) || 0;
        
        const availableStock = (sumber === 'stok_utama') ? stokToko : stokRusak;
        
        if (mergedQty > availableStock) {
            showTempAlert(`Total jumlah tidak boleh melebihi stok yang tersedia (${availableStock})`, 'warning');
            return;
        }
        
        if (mergedQty > 999) {
            showTempAlert('Total jumlah item ini maksimal 999', 'warning');
            return;
        }
        
        // Update the editable input and hidden inputs
        jmlInput.value = mergedQty;
        hiddenQtyInput.value = mergedQty;
        klaimPriceInput.value = klaimPrice;
        
        // Update display
        existingRow.querySelector('.disp-klaim').textContent = formatRupiah(klaimPrice);
        
        // Recalculate total
        const newTotal = mergedQty * klaimPrice;
        totalInput.value = newTotal;
        existingRow.querySelector('.disp-total').textContent = formatRupiah(newTotal);
    }

    // Function to update row when Jml is changed
    function updateRowFromJmlChange(input) {
        const row = input.closest('tr');
        const qty = parseFloat(input.value) || 0;
        
        // Validate quantity
        if (qty < 1) {
            input.value = 1;
            showTempAlert('Jumlah minimal 1', 'warning');
            return;
        }
        
        if (qty > 999) {
            input.value = 999;
            showTempAlert('Jumlah tidak boleh lebih dari 999', 'warning');
            return;
        }
        
        // Check stock limits
        const kode = row.querySelector('input[name$="[kode_barang]"]').value;
        const sumber = row.querySelector('.row-sumber').value;
        const stokToko = parseFloat(row.querySelector('td:nth-child(3)').textContent) || 0;
        const stokRusak = parseFloat(row.querySelector('td:nth-child(4)').textContent) || 0;
        
        const availableStock = (sumber === 'stok_utama') ? stokToko : stokRusak;
        const existingQty = getExistingQtyForOtherRows(kode, sumber, row);
        const totalReq = qty + existingQty;
        
        if (totalReq > availableStock) {
            const maxAllowed = availableStock - existingQty;
            input.value = maxAllowed > 0 ? maxAllowed : 0;
            showTempAlert(`Maksimal jumlah untuk sumber ini adalah ${maxAllowed}`, 'warning');
        }
        
        // Update hidden qty input
        const hiddenQtyInput = row.querySelector('.row-qty');
        hiddenQtyInput.value = input.value;
        
        // Recalculate total
        const klaimPrice = parseFloat(row.querySelector('.row-klaim-price').value) || 0;
        const total = parseFloat(input.value) * klaimPrice;
        
        const totalInput = row.querySelector('.row-total');
        totalInput.value = total;
        row.querySelector('.disp-total').textContent = formatRupiah(total);
        
        // Update grand total
        calcGrandTotal();
    }

    // Validation for row quantity inputs
    function validateRowQuantity(input) {
        let value = parseFloat(input.value) || 0;
        
        if (input.value > 999) {
            input.value = 999;
            showTempAlert('Jumlah tidak boleh lebih dari 999', 'warning');
        }
        if (value < 1 && input.value !== '') {
            input.value = 1;
            showTempAlert('Jumlah minimal 1', 'warning');
        }
    }

    // Helper function to get existing quantity for other rows (excluding current row)
    function getExistingQtyForOtherRows(kode, sumber, currentRow) {
        let total = 0;
        document.querySelectorAll('.data-row').forEach(row => {
            if (row !== currentRow && 
                row.querySelector('input[name$="[kode_barang]"]').value === kode && 
                row.querySelector('.row-sumber').value === sumber) {
                total += parseFloat(row.querySelector('.row-qty').value);
            }
        });
        return total;
    }

    function getExistingQty(kode, sumber) {
        let total = 0;
        document.querySelectorAll('.data-row').forEach(row => {
            if(row.querySelector('input[name$="[kode_barang]"]').value === kode && 
               row.querySelector('.row-sumber').value === sumber) {
                total += parseFloat(row.querySelector('.row-qty').value);
            }
        });
        return total;
    }

    function findRow(kode, sumber) {
        return Array.from(document.querySelectorAll('.data-row')).find(row => 
            row.querySelector('input[name$="[kode_barang]"]').value === kode && 
            row.querySelector('.row-sumber').value === sumber
        );
    }

    // --- REMOVE ROW & REFILL LOGIC ---
    window.removeRow = function(btn) {
        btn.closest('tr').remove();
        refillPlaceholders();
        calcGrandTotal();
    }

    function refillPlaceholders() {
        const needed = 8 - document.querySelectorAll('.data-row').length - document.querySelectorAll('.placeholder-row').length;
        if (needed > 0) {
            for(let i=0; i<needed; i++) {
                const tr = document.createElement('tr');
                tr.className = 'placeholder-row';
                tr.innerHTML = '<td colspan="10">&nbsp;</td>'; // 10 Columns including Aksi
                tableBody.appendChild(tr);
            }
        }
    }

    function resetInputRow() {
        inKode.value = ''; inKodeDisp.textContent = 'Auto'; inBarang.value = '';
        inStokTokoDisp.textContent = '0'; inStokRusakDisp.textContent = '0';
        inSumber.value = 'stok_utama'; inSumber.disabled = true;
        inJml.value = ''; inJml.disabled = true;
        inHargaBeliRaw.value = 0; inHargaBeliDisp.textContent = 'Rp. 0';
        inHargaKlaimRaw.value = 0; inHargaKlaim.value = 'Rp. 0'; inHargaKlaim.disabled = true;
        inTotalDisp.textContent = 'Rp. 0';
    }

    inOngkir.addEventListener('keyup', function(e) {
        let val = this.value.replace(/[^0-9]/g, '');
        if(val !== "") { this.value = formatRupiah(val); }
        calcGrandTotal();
    });

    function calcGrandTotal() {
        let subtotal = 0;
        document.querySelectorAll('.row-total').forEach(el => { subtotal += parseFloat(el.value); });
        const ongkir = cleanRupiah(inOngkir.value);
        const grandTotal = subtotal + ongkir;
        document.getElementById('disp_grand_total').textContent = formatRupiah(grandTotal);
        document.getElementById('total_refund_raw').value = grandTotal;
        document.getElementById('ongkir_raw').value = ongkir;
    }

    document.getElementById('btnBatal').addEventListener('click', function() {
        new bootstrap.Modal(document.getElementById('cancelModal')).show();
    });

    document.getElementById('confirmCancelBtn').addEventListener('click', function() {
        resetFormRetur();
        bootstrap.Modal.getInstance(document.getElementById('cancelModal')).hide();
    });

    function resetFormRetur() {
        inSupplier.value = ''; inOngkir.value = '';
        resetInputRow();
        document.querySelectorAll('.data-row').forEach(r => r.remove());
        refillPlaceholders();
        calcGrandTotal();
        inBarang.disabled = true;
    }

    document.getElementById('returForm').addEventListener('submit', function(e) {
        e.preventDefault();
        if (document.querySelectorAll('.data-row').length === 0) { showTempAlert('Harap masukkan minimal satu barang.'); return; }
        if (!inSupplier.value) { showTempAlert('Pilih Supplier terlebih dahulu.'); return; }

        const formData = new FormData(this);
        const csrfToken = document.querySelector('input[name="_token"]').value;

        fetch(this.action, {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrfToken },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                lastSavedNoRetur = data.no_retur;
                const currentNo = document.querySelector('input[name="no_retur"]').value;
                const parts = currentNo.split('-');
                if(parts.length >= 3) {
                     const nextNum = parseInt(parts[parts.length-1]) + 1;
                     parts[parts.length-1] = String(nextNum).padStart(3, '0');
                     document.querySelector('input[name="no_retur"]').value = parts.join('-');
                }
                new bootstrap.Modal(document.getElementById('successModal')).show();
                resetFormRetur();
            } else {
                showTempAlert('Gagal: ' + (data.message || 'Error'), 'danger');
            }
        })
        .catch(err => { console.error(err); showTempAlert('Terjadi kesalahan sistem.', 'danger'); });
    });

    window.printReturPembelian = function() {
        if (!lastSavedNoRetur) { showTempAlert("Nomor Retur tidak ditemukan."); return; }
        bootstrap.Modal.getInstance(document.getElementById('successModal')).hide();
        window.open(`/pembelian/print_retur/${lastSavedNoRetur}`, 'PrintRetur', 'height=600,width=800,scrollbars=yes');
    }
</script>
@endsection