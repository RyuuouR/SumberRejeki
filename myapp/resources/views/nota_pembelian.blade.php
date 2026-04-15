@extends('layouts.app')

@section('styles')
<style>
    /* --- Table Layout & Borders --- */
    .purchase-table-container {
        overflow: visible; 
        border: none; 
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

    /* Consistent Row Height */
    .table tbody tr { height: 45px; }
    .table tbody td { 
        border-right: 1px solid #dee2e6; 
        vertical-align: middle; 
        padding: 0 5px !important; /* Reduced padding to fit inputs better */
        font-size: 0.9rem;          
    }
    .table tbody td:last-child { border-right: none; }

    /* Vertical Align Everything */
    .summary-table td, .main-table-summary-row td, .table tbody td {
        vertical-align: middle !important; 
        white-space: nowrap; line-height: 1.2;
    }

    /* --- Seamless Input Styling (General) --- */
    .table-input-row td, 
    .main-table-summary-row td:last-child { 
        padding: 0 !important; 
    }

    /* INPUTS (Editable - Standard - Base) */
    .table-input-row input:not([type="hidden"]) {
        height: 100%; 
        width: 100%; 
        border: none !important;        
        background: transparent !important; 
        box-shadow: none !important;    
        border-radius: 0;
        padding: 0 10px;               
        font-size: 0.9rem;               
        color: #212529;
    }

    .table-input-row input:focus { 
        outline: none; 
        background-color: #f8fafd !important; 
    }

    /* SPANS (Read Only Labels) */
    .table-input-row span.read-only-label {
        display: block;
        width: 100%;
        padding: 0 10px;
        font-size: 0.9rem;
        color: #495057; 
        cursor: default;
    }

    /* --- HIGH VISIBILITY INPUTS (Barang, Jml, Diskon, Ongkir) --- */
    #in_barang, #in_jml, #in_diskon, #in_ongkir {
        height: 34px !important;       /* Box height */
        width: 95% !important;         /* Spacing on sides */
        margin: 0 auto !important;     /* Center */
        display: block;
        border: 1px solid #ced4da !important; /* VISIBLE BORDER */
        background-color: #ffffff !important; /* WHITE BG */
        border-radius: 4px !important;
        padding: 0 10px;
        box-shadow: inset 0 1px 2px rgba(0,0,0,0.075) !important;
        line-height: normal !important;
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

    /* Focus State for all visible inputs */
    #in_barang:focus, #in_jml:focus, #in_diskon:focus, #in_ongkir:focus {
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

    /* --- Pembayaran Dropdown --- */
    .main-table-summary-row select {
        height: 32px !important;       
        width: 90% !important;         
        margin: 0 auto;                
        display: block;
        font-size: 0.9rem;
        border: 1px solid #ced4da !important; 
        border-radius: 0.2rem;
        padding: 0 0.5rem;
        background-color: #fff !important;
        cursor: pointer;
        -webkit-appearance: menulist; 
        -moz-appearance: menulist; 
        appearance: menulist;
    }

    /* --- Summary & Header --- */
    .main-table-summary-row:first-of-type td { border-top: none !important; }
    .main-table-summary-row td.text-end { padding-right: 1rem !important; }
    
    .summary-table input.form-control-plaintext,
    .summary-table .form-control-plaintext {
        border: none !important;
        outline: none !important; 
        box-shadow: none !important;
        background: transparent !important; 
        height: 35px; 
        padding: 0.2rem 0.5rem;
        font-size: 1rem;
    }

    .summary-table #in_supplier {
        background-color: #f8f9fa !important;
        border: 1px solid #ced4da !important;
        border-radius: 0.25rem !important;
        height: 35px !important;
        padding: 0.2rem 0.5rem !important;
        font-size: 1rem !important;
    }

    .summary-table #in_supplier:focus {
        background-color: #ffffff !important;
        border-color: #86b7fe !important;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25) !important;
    }

    .summary-table td:first-child { padding-right: 1rem !important; }

    .table-title-row * { border: none !important; outline: none !important; box-shadow: none !important; }
    .summary-table, .summary-table tr, .summary-table td { border: none !important; box-shadow: none !important; }

    .profit-rp { color: green; font-weight: bold; }
    .profit-percent { color: darkred; font-weight: bold; }
    .placeholder-row td { color: #f0f0f0; }
    
    .table-title-label {
        border: 1px solid #dee2e6; padding: 0.375rem 0.75rem;
        border-radius: 0.25rem; display: inline-block; background-color: #f8f9fa;
    }

    /* --- Remove Spinners (Cross Browser) --- */
    input[type=number]::-webkit-inner-spin-button, 
    input[type=number]::-webkit-outer-spin-button { 
        -webkit-appearance: none; 
        margin: 0; 
    }
    input[type=number] {
        -moz-appearance: textfield; /* Firefox */
    }

    /* Custom Autocomplete */
    .autocomplete-wrapper { position: relative; width: 100%; height: 100%; }
    .autocomplete-list {
        position: absolute; top: 100%; left: 0; width: 100%; z-index: 1055;
        background: white; border: 1px solid #ced4da; border-top: none;
        max-height: 200px; overflow-y: auto; display: none;
    }
    .autocomplete-item { padding: 0.5rem 0.75rem; cursor: pointer; font-size: 0.9rem; }
    .autocomplete-item:hover { background-color: #e9ecef; }

    .temp-alert {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        min-width: 300px;
        animation: slideInRight 0.3s ease-out;
    }

    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    /* --- Summary Labels Styling --- */
    .summary-label {
        display: block;
        padding: 0.375rem 0.75rem;
        font-size: 0.9rem;
        color: #212529;
        line-height: 1.5;
        min-height: 38px;
        display: flex;
        align-items: center;
        justify-content: flex-end;
    }

    .main-table-summary-row td:last-child {
        padding: 0 !important;
        vertical-align: middle;
    }

    /* Ensure profit cells are properly aligned */
    .data-row td:nth-child(7), .data-row td:nth-child(8) {
        text-align: right !important;
        padding-right: 10px !important;
    }
</style>
@endsection

@section('content')
    <div class="container-fluid">
        <div id="page-data" 
            data-barangs="{{ $barangs }}" 
            data-suppliers="{{ $suppliers->pluck('nama_supplier') }}"
            data-saldo-dompet="{{ $saldoDompet }}"
            style="display: none;">
        </div>

        <h4 class="text-center mb-4">Nota Pembelian</h4>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        
        <form action="{{ route('nota.pembelian.store') }}" method="POST" id="notaForm" autocomplete="off">
            @csrf
            
            {{-- HEADER --}}
            <div class="row table-title-row align-items-center justify-content-between mb-3">
                <div class="col-auto"><h5 class="mb-0 table-title-label">Tabel Nota Pembelian</h5></div>
                <div class="col-auto">
                    <table class="table table-borderless summary-table w-auto mb-0">
                        <tr>
                            <td class="text-end pe-3">Tanggal:</td>
                            <td><input type="text" name="tanggal" class="form-control-plaintext" value="{{ date('Y-m-d') }}" readonly></td>
                        </tr>
                        <tr>
                        <td class="text-end pe-3">Supplier:</td>
                            <td>
                                <div class="autocomplete-wrapper" style="width: 200px;">
                                    <input type="text" id="in_supplier" name="supplier" class="form-control" placeholder="Pilih Supplier" required style="background-color: #f8f9fa !important; border: 1px solid #ced4da !important; border-radius: 0.25rem;">
                                    <div id="supplier_list" class="autocomplete-list"></div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-end pe-3">No Nota:</td>
                            <td><input type="text" name="no_nota" class="form-control-plaintext" value="{{ $autoNoNota }}" readonly></td>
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
                                            {{-- тнР HEADER TETAP TENGAH (DEFAULT) --}}
                                            <th style="width: 10%;">Kode</th>     
                                            <th style="width: 20%;">Barang</th>         
                                            <th style="width: 10%;">Kategori</th>
                                            <th style="width: 5%;">Jml</th>
                                            <th style="width: 10%;">Harga</th>
                                            <th style="width: 10%;">Total</th>
                                            <th style="width: 15%;">Profit RP</th> 
                                            <th style="width: 15%;">Profit %</th>  
                                            <th style="width: 5%;">Aksi</th> <!-- NEW -->
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {{-- INPUT ROW --}}
                                        <tr class="table-input-row bg-white">
                                            {{-- Kode (Label) --}}
                                            <td><span id="in_kode" class="read-only-label text-center">Auto</span></td>
                                            
                                            {{-- Barang (Input) --}}
                                            <td>
                                                <div class="autocomplete-wrapper">
                                                    {{-- INITIALLY DISABLED --}}
                                                    <input type="text" id="in_barang" placeholder="Cari Barang (Enter)" class="bg-white" maxlength="100" disabled
                                                        oninput="validateInputLength(this, 100)">
                                                    <div id="barang_list" class="autocomplete-list"></div>
                                                </div>
                                            </td>

                                            {{-- Kategori (Label) --}}
                                            <td><span id="in_kategori" class="read-only-label text-center">-</span></td>
                                            
                                            {{-- Jumlah Input --}}
                                            <td>
                                                {{-- INITIALLY DISABLED --}}
                                                <input type="number" id="in_jml" placeholder="0" class="text-center" min="1" max="999" disabled
                                                    onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))"
                                                    oninput="validateQuantity(this)">
                                            </td>

                                            {{-- Harga (Label) - тнР INPUT RATA KANAN --}}
                                            <td><span id="in_harga" class="read-only-label text-end">Rp. 0</span></td>

                                            {{-- Total (Label) - тнР INPUT RATA KANAN --}}
                                            <td><span id="in_total" class="read-only-label text-end">Rp. 0</span></td>

                                            {{-- Profits (Labels) - тнР INPUT RATA KANAN --}}
                                            <td><span id="in_profit_rp" class="read-only-label profit-rp text-end">0</span></td>
                                            <td><span id="in_profit_pct" class="read-only-label profit-percent text-end">0%</span></td>
                                            <td></td> <!-- Empty -->

                                            {{-- Hidden Fields for Calculation --}}
                                            <input type="hidden" id="in_sell_price" value="0">
                                            <input type="hidden" id="in_harga_raw" value="0">
                                        </tr>
                                        
                                        {{-- PLACEHOLDER ROWS --}}
                                        @for ($i = 0; $i < 5; $i++)
                                            <tr class="placeholder-row">
                                                <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
                                                <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
                                            </tr>
                                        @endfor

                                        {{-- SUMMARY ROWS --}}
                                        <input type="hidden" name="subtotal_raw" id="subtotal_raw" value="0">
                                        <input type="hidden" name="diskon_raw" id="diskon_raw" value="0">
                                        <input type="hidden" name="ongkir_raw" id="ongkir_raw" value="0">
                                        <input type="hidden" name="total_raw" id="total_raw" value="0">

                                        {{-- Strategy: Spacer(5), Label(1), Value(3) (Value spans Profit RP, Profit %, Aksi) --}}
                                        <tr class="main-table-summary-row">
                                            <td colspan="5">&nbsp;</td>
                                            <td class="text-end text-label">Sebelum Diskon</td>
                                            <td colspan="3" class="text-end"><span id="disp_subtotal" class="summary-label">Rp. 0</span></td>
                                        </tr>
                                        <tr class="main-table-summary-row">
                                            <td colspan="5">&nbsp;</td>
                                            <td class="text-end text-label">Diskon (%)</td>
                                            {{-- Diskon Input --}}
                                            <td colspan="3">
                                                <input type="number" id="in_diskon" name="diskon" class="text-end" value="0" min="0" max="100" 
                                                        oninput="validateDiskon(this); calcGrandTotal()" 
                                                        onkeypress="return event.charCode >= 48 && event.charCode <= 57">
                                            </td>
                                        </tr>
                                        <tr class="main-table-summary-row">
                                            <td colspan="5">&nbsp;</td>
                                            <td class="text-end text-label">Sesudah Diskon</td>
                                            <td colspan="3" class="text-end"><span id="disp_after_diskon" class="summary-label">Rp. 0</span></td>
                                        </tr>
                                        <tr class="main-table-summary-row">
                                            <td colspan="5">&nbsp;</td>
                                            <td class="text-end text-label">Ongkos Kirim</td>
                                            {{-- Ongkos Kirim Input --}}
                                            <td colspan="3">
                                                <input type="text" id="in_ongkir" name="ongkir" class="text-end" value="" placeholder="Rp. 0" 
                                                    onkeypress="return event.charCode >= 48 && event.charCode <= 57"
                                                    oninput="validateOngkir(this)">
                                            </td>
                                        </tr>
                                        <tr class="main-table-summary-row">
                                            <td colspan="5">&nbsp;</td>
                                            <td class="fw-bold text-end text-label">Total</td>
                                            <td colspan="3" class="text-end"><span id="disp_grand_total" class="summary-label fw-bold">Rp. 0</span></td>
                                        </tr>
                                        <tr class="main-table-summary-row">
                                            <td colspan="5">&nbsp;</td>
                                            <td class="text-end text-label">Pembayaran</td>
                                            <td colspan="3">
                                                <select name="pembayaran" class="form-select">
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
                <button type="button" class="btn btn-danger me-2" id="batalPembelian">Batal</button>
                <button type="submit" class="btn btn-success"><i class="bi bi-save me-1"></i> Simpan</button>
            </div>
        </form>

        {{-- Wallet Balance Warning Modal --}}
        <div class="modal fade" id="saldoWarningModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h5 class="modal-title">Saldo Tidak Cukup</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <p class="mb-3">Saldo dompet tidak mencukupi untuk melakukan pembelian ini.</p>
                        <div class="bg-light rounded p-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Saldo Dompet:</span>
                                <span class="fw-bold" id="modalSaldoDompet">0</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Total Pembayaran:</span>
                                <span class="fw-bold text-danger" id="modalTotalPembayaran">0</span>
                            </div>
                            <div class="d-flex justify-content-between border-top pt-2 mt-2">
                                <span>Kekurangan:</span>
                                <span class="fw-bold text-danger" id="modalKekurangan">0</span>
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
                        <p class="text-muted">Nota pembelian telah berhasil disimpan ke database.</p>
                    </div>
                    <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Tutup</button>
                        <button type="button" class="btn btn-primary" onclick="printNotaPembelian()">
                            <i class="bi bi-printer me-1"></i> Print Nota
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Cancel Warning Modal --}}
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
    var barangDb = dataElement ? JSON.parse(dataElement.getAttribute('data-barangs')) : [];
    var supplierDb = [];
    var barangNames = [];

    if (dataElement) {
        if(dataElement.getAttribute('data-barangs')) {
            barangDb = JSON.parse(dataElement.getAttribute('data-barangs'));
            barangNames = barangDb.map(item => item.nama_barang);
        }
        if (dataElement.getAttribute('data-suppliers')) {
            try {
                supplierDb = JSON.parse(dataElement.getAttribute('data-suppliers'));
            } catch(e) { console.error("JSON Error", e); }
        }
    }

    // --- CUSTOM AUTOCOMPLETE ---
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

        // Only show on click if showOnClick is true (for supplier)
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
        
        // Hide dropdown when clicking outside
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

    // ENABLE INPUTS WHEN SUPPLIER SELECTED
    // For supplier: showOnClick = true (shows dropdown when clicked)
    setupAutocomplete('in_supplier', 'supplier_list', supplierDb, function(val) {
        if(val) {
            document.getElementById('in_barang').disabled = false;
            document.getElementById('in_barang').focus();
        }
    }, true);

    // For barang: showOnClick = false (only shows when typing)
    setupAutocomplete('in_barang', 'barang_list', barangNames, null, false); 

    // --- TABLE LOGIC ---
    const inSupplier = document.getElementById('in_supplier');
    const inBarang = document.getElementById('in_barang');
    const inJml = document.getElementById('in_jml');
    
    // Target SPANS (innerText) instead of Inputs
    const inKode = document.getElementById('in_kode');
    const inKategori = document.getElementById('in_kategori');
    const inHarga = document.getElementById('in_harga');
    const inTotal = document.getElementById('in_total');
    const inProfitRp = document.getElementById('in_profit_rp');
    const inProfitPct = document.getElementById('in_profit_pct');
    
    // Hidden inputs for Math
    const inHargaRaw = document.getElementById('in_harga_raw'); 
    const inSellPrice = document.getElementById('in_sell_price');

    const inDiskon = document.getElementById('in_diskon');
    const inOngkir = document.getElementById('in_ongkir');
    const tableBody = document.querySelector('#notaTable tbody');

    // --- DISABLE ARROW KEYS & SCROLL ON NUMBER INPUTS ---
    function disableSpinners(e) {
        if (e.key === 'ArrowUp' || e.key === 'ArrowDown') {
            e.preventDefault();
        }
    }
    
    if (inJml) {
        inJml.addEventListener('keydown', disableSpinners);
        inJml.addEventListener('wheel', function(e) { e.preventDefault(); });
    }
    if (inDiskon) {
        inDiskon.addEventListener('keydown', disableSpinners);
        inDiskon.addEventListener('wheel', function(e) { e.preventDefault(); });
    }

    function filterBarangBySupplier() {
        setupAutocomplete('in_barang', 'barang_list', barangNames);
    }
    
    inSupplier.addEventListener('change', filterBarangBySupplier);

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

    // Auto-fill Logic
    inBarang.addEventListener('input', function() {
        const val = this.value;
        const found = barangDb.find(b => b.nama_barang === val);
        if (found) {
            // Update SPANS
            inKode.innerText = found.kode_barang;
            inKategori.innerText = found.kategori ? found.kategori.nama_kategori : '-';
            
            let rawPrice = parseFloat(found.harga_beli);
            inHargaRaw.value = rawPrice;
            inHarga.innerText = formatRupiah(rawPrice.toString());
            inSellPrice.value = found.harga_jual; 
            
            // Enable JML input
            inJml.disabled = false;
            inJml.focus();
            
            calcRowTotal();
        } else {
            // Clear
            inKode.innerText = 'Auto'; inKategori.innerText = '-'; inHarga.innerText = 'Rp. 0'; 
            inHargaRaw.value = 0; inSellPrice.value = 0; inProfitRp.innerText = '0'; inProfitPct.innerText = '0%';
            
            inJml.disabled = true; // Disable if not found
        }
    });

    function calcRowTotal() {
        const q = parseFloat(inJml.value) || 0;
        const p = parseFloat(inHargaRaw.value) || 0;
        const s = parseFloat(inSellPrice.value) || 0;
        const total = q * p;
        
        inTotal.innerText = formatRupiah(total.toString());

        // Calculate profits for the input row
        const profitTotal = (s - p) * q;
        let profitPct = 0;
        if (p > 0) { 
            profitPct = ((s - p) / p) * 100; 
        }

        const profitSign = profitTotal >= 0 ? '+' : '';
        inProfitRp.innerText = profitSign + formatRupiah(profitTotal.toString(), 'Rp. ');
        inProfitPct.innerText = profitSign + profitPct.toFixed(0) + '%';
    }

    inJml.addEventListener('input', calcRowTotal);

    // Add Row Logic
    let rowCount = 0;
    
    // Enter on Jml Input
    inJml.addEventListener('keydown', function(e) { 
        if (e.key === 'Enter') {
            e.preventDefault();

            // Validate Supplier Selection first
            if (!inSupplier.value) {
                showTempAlert('Harap pilih supplier terlebih dahulu!', 'warning');
                inSupplier.focus();
                return;
            }
            
            // Validate barang is selected
            if(!inBarang.value || inKode.innerText === 'Auto') {
                showTempAlert('Harap pilih barang terlebih dahulu!', 'warning');
                inBarang.focus();
                return;
            }

            // Validate quantity is not empty and > 0
            if(!inJml.value || parseFloat(inJml.value) <= 0) {
                showTempAlert('Jumlah tidak boleh 0 atau kosong!', 'warning');
                inJml.focus();
                return;
            }

            // Check wallet balance BEFORE adding item
            const qty = parseFloat(inJml.value);
            const barangName = inBarang.value;
            const harga = parseFloat(inHargaRaw.value);
            const currentItemSubtotal = qty * harga;
            
            // Calculate what the new total would be after adding this item
            let currentTableSubtotal = 0;
            document.querySelectorAll('.row-total').forEach(el => { 
                currentTableSubtotal += parseFloat(el.value) || 0; 
            });
            
            const potentialSubtotal = currentTableSubtotal + currentItemSubtotal;
            const diskonPct = parseFloat(inDiskon.value) || 0;
            const diskonRp = potentialSubtotal * (diskonPct / 100);
            const ongkir = cleanRupiah(inOngkir.value);
            const potentialGrandTotal = potentialSubtotal - diskonRp + ongkir;

            // Get wallet balance
            const pageDataElement = document.getElementById('page-data');
            const saldoDompet = parseFloat(pageDataElement.getAttribute('data-saldo-dompet')) || 0;
            
            // Check if potential total exceeds wallet balance
            if (potentialGrandTotal > saldoDompet) {
                // Populate modal data
                document.getElementById('modalSaldoDompet').textContent = formatRupiah(saldoDompet.toString());
                document.getElementById('modalTotalPembayaran').textContent = formatRupiah(potentialGrandTotal.toString());
                document.getElementById('modalKekurangan').textContent = formatRupiah((potentialGrandTotal - saldoDompet).toString());
                
                // Show modal
                const saldoModal = new bootstrap.Modal(document.getElementById('saldoWarningModal'));
                saldoModal.show();
                return false;
            }

            // If wallet balance is sufficient, proceed to add the item
            if (qty <= 0) {
                alert("Jumlah (Jml) tidak boleh kurang dari 1!");
                return;
            }

            // Check if item already exists in table
            const existingRow = findExistingBarangRow(barangName);
            
            if (existingRow) {
                mergeWithExistingRow(existingRow, qty);
            } else {
                addNewRow(barangName, qty);
            }

            clearInputs();
            calcGrandTotal();
            inBarang.focus();
        }
    });

    // Enter on Barang Input (Smart Enter)
    inBarang.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();

            // FIX: Only proceed if we have a valid item selected
            if (inKode.innerText !== 'Auto' && inKode.innerText !== '') {
                // Valid item is selected, move to quantity
                inJml.disabled = false;
                inJml.value = ''; // Clear any existing value
                inJml.focus();    // Move cursor to Quantity box
            } else {
                // FIX: No valid item selected, don't auto-select first item
                showTempAlert('Harap pilih barang dari daftar!', 'warning');
            }
        }
    });

    // Helper function to find existing row by barang name
    function findExistingBarangRow(barangName) {
        const dataRows = tableBody.querySelectorAll('.data-row');
        for (let row of dataRows) {
            const hiddenInput = row.querySelector('input[name$="[nama_barang]"]');
            if (hiddenInput && hiddenInput.value === barangName) {
                return row;
            }
        }
        return null;
    }

    // Function to merge with existing row (Pembelian)
    function mergeWithExistingRow(existingRow, newQty) {
        // 1. Get existing inputs
        const qtyInput = existingRow.querySelector('.editable-jml');
        const hiddenQtyInput = existingRow.querySelector('input[name$="[qty]"]');
        const totalInput = existingRow.querySelector('.row-total');
        const buyPriceInput = existingRow.querySelector('.row-buy-price');
        const sellPriceInput = existingRow.querySelector('.row-sell-price');
        
        // 2. Get the current values
        const existingQty = parseFloat(qtyInput.value) || 0;
        const buyPrice = parseFloat(buyPriceInput.value);
        const sellPrice = parseFloat(sellPriceInput.value);
        
        // 3. Calculate new values
        const mergedQty = existingQty + newQty;
        const mergedTotal = mergedQty * buyPrice;
        
        // 4. Update the Editable Jml Input
        qtyInput.value = mergedQty;
        
        // 5. Update the Hidden Inputs (Values only)
        if (hiddenQtyInput) {
            hiddenQtyInput.value = mergedQty;
        }
        
        totalInput.value = mergedTotal;
        
        // 6. Update the Visual Cells
        const totalCell = existingRow.querySelector('td:nth-child(6)');
        totalCell.innerHTML = `${formatRupiah(mergedTotal.toString())} <input type="hidden" name="${totalInput.name}" value="${mergedTotal}" class="row-total">`;
        
        // 7. Recalculate Profits
        const profitTotal = (sellPrice - buyPrice) * mergedQty;
        let profitPct = 0;
        if (buyPrice > 0) { 
            profitPct = ((sellPrice - buyPrice) / buyPrice) * 100; 
        }
        
        const profitSign = profitTotal >= 0 ? '+' : '';
        
        // Update profit display
        existingRow.querySelector('.row-profit-rp').textContent = profitSign + formatRupiah(profitTotal.toString(), 'Rp. ');
        existingRow.querySelector('.row-profit-pct').textContent = profitSign + profitPct.toFixed(0) + '%';
        
        // Trigger the change event to update calculations
        qtyInput.dispatchEvent(new Event('change'));
    }

    // Function to add new row with editable Jml cell
    function addNewRow(barangName, qty) {
        const buyPrice = parseFloat(inHargaRaw.value);
        const sellPrice = parseFloat(inSellPrice.value); // Get sell price
        const totalRaw = qty * buyPrice;
        
        // Calculate profits
        const profitTotal = (sellPrice - buyPrice) * qty;
        let profitPct = 0;
        if (buyPrice > 0) { 
            profitPct = ((sellPrice - buyPrice) / buyPrice) * 100; 
        }
        
        const profitSign = profitTotal >= 0 ? '+' : '';
        const profitString = profitSign + formatRupiah(profitTotal.toString(), 'Rp. ');
        const profitPctString = profitSign + profitPct.toFixed(0) + '%';

        const newRow = document.createElement('tr');
        newRow.classList.add('data-row'); 
        newRow.innerHTML = `
            <td class="text-center">${inKode.innerText}</td>
            <td class="text-center">${barangName} <input type="hidden" name="items[${rowCount}][nama_barang]" value="${barangName}"></td>
            <td class="text-center">${inKategori.innerText}</td>
            <td class="text-center">
                <input type="number" class="editable-jml" value="${qty}" min="1" max="999" 
                    onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))"
                    oninput="validateRowQuantity(this)">
                <input type="hidden" name="items[${rowCount}][qty]" value="${qty}">
            </td>
            <td class="text-end">${formatRupiah(buyPrice.toString())} <input type="hidden" name="items[${rowCount}][harga]" value="${buyPrice}" class="row-buy-price"></td>
            <td class="text-end">${formatRupiah(totalRaw.toString())} <input type="hidden" name="items[${rowCount}][total]" value="${totalRaw}" class="row-total"></td>
            <td class="profit-rp text-end"><span class="row-profit-rp">${profitString}</span></td>
            <td class="profit-percent text-end"><span class="row-profit-pct">${profitPctString}</span></td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-light text-danger p-0" onclick="removeRow(this)" title="Hapus">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
            <input type="hidden" class="row-sell-price" value="${sellPrice}">
        `;

        // Add event listener for the editable Jml input
        const jmlInput = newRow.querySelector('.editable-jml');
        jmlInput.addEventListener('change', function() {
            updateRowFromJmlChange(this);
        });
        
        jmlInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                this.blur();
            }
        });

        // --- INSERT LOGIC ---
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
        
        // Update hidden qty input
        const hiddenQtyInput = row.querySelector('input[name$="[qty]"]');
        if (hiddenQtyInput) {
            hiddenQtyInput.value = qty;
        }
        
        // Get buy price and sell price from the row
        const buyPriceInput = row.querySelector('.row-buy-price');
        const sellPriceInput = row.querySelector('.row-sell-price');
        const buyPrice = parseFloat(buyPriceInput.value) || 0;
        const sellPrice = parseFloat(sellPriceInput.value) || 0;
        
        // Recalculate total
        const total = qty * buyPrice;
        
        // Update total cell and hidden input
        const totalCell = row.querySelector('td:nth-child(6)');
        const totalHiddenInput = row.querySelector('.row-total');
        
        totalHiddenInput.value = total;
        totalCell.innerHTML = `${formatRupiah(total.toString())} <input type="hidden" name="${totalHiddenInput.name}" value="${total}" class="row-total">`;
        
        // Recalculate profits
        const profitTotal = (sellPrice - buyPrice) * qty;
        let profitPct = 0;
        if (buyPrice > 0) { 
            profitPct = ((sellPrice - buyPrice) / buyPrice) * 100; 
        }
        
        const profitSign = profitTotal >= 0 ? '+' : '';
        
        // Update profit display cells
        row.querySelector('.row-profit-rp').textContent = profitSign + formatRupiah(profitTotal.toString(), 'Rp. ');
        row.querySelector('.row-profit-pct').textContent = profitSign + profitPct.toFixed(0) + '%';
        
        // Update grand total
        calcGrandTotal();
    }

    // Validation for row quantity inputs in data rows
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

    // --- REMOVE ROW FUNCTION ---
    window.removeRow = function(btn) {
        btn.closest('tr').remove();
        
        const currentRows = document.querySelectorAll('.data-row').length;
        const currentPlaceholders = document.querySelectorAll('.placeholder-row').length;
        const needed = 5 - currentRows - currentPlaceholders;

        if (needed > 0) {
            for(let i=0; i<needed; i++) {
                const tr = document.createElement('tr');
                tr.className = 'placeholder-row';
                tr.innerHTML = '<td>&nbsp;</td>'.repeat(9); // 9 columns now
                const firstSummary = document.querySelector('.main-table-summary-row');
                tableBody.insertBefore(tr, firstSummary);
            }
        }
        
        calcGrandTotal();
    }

    function clearInputs() {
        inBarang.value = ''; 
        inKode.innerText = 'Auto'; inKategori.innerText = '-';
        inJml.value = ''; inHarga.innerText = 'Rp. 0'; inTotal.innerText = 'Rp. 0'; 
        inHargaRaw.value = 0;
        inSellPrice.value = 0; inProfitRp.innerText = '0'; inProfitPct.innerText = '0%';
        inJml.disabled = true; // Disable until new barang selected
    }

    function calcGrandTotal() {
        let subtotal = 0;
        document.querySelectorAll('.row-total').forEach(el => { 
            subtotal += parseFloat(el.value) || 0; 
        });
        
        const diskonPct = parseFloat(inDiskon.value) || 0;
        const diskonRp = subtotal * (diskonPct / 100);
        const ongkir = cleanRupiah(inOngkir.value);
        const afterDiskon = subtotal - diskonRp;
        const grandTotal = afterDiskon + ongkir;

        document.getElementById('disp_subtotal').textContent = formatRupiah(subtotal.toString());
        document.getElementById('disp_after_diskon').textContent = formatRupiah(afterDiskon.toString());
        document.getElementById('disp_grand_total').textContent = formatRupiah(grandTotal.toString());

        document.getElementById('subtotal_raw').value = subtotal;
        document.getElementById('diskon_raw').value = diskonRp;
        document.getElementById('ongkir_raw').value = ongkir;
        document.getElementById('total_raw').value = grandTotal;
    }

    // Make sure diskon input triggers calculation
    inDiskon.addEventListener('input', calcGrandTotal);

    // Form submission with success modal
    document.getElementById('notaForm').addEventListener('submit', function(e) {
        e.preventDefault();

        // Basic validation - PERSIS SEPERTI NOTA PENJUALAN
        const supplier = document.getElementById('in_supplier');
        const items = document.querySelectorAll('.data-row').length;
        
        if (!supplier || !supplier.value) {
            showTempAlert('Harap pilih supplier terlebih dahulu!', 'warning');
            return;
        }
        
        if (items === 0) {
            showTempAlert('Harap tambahkan minimal 1 barang!', 'warning');
            return;
        }

        // Get CSRF token safely
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || 
                        document.querySelector('input[name="_token"]')?.value;

        if (!csrfToken) {
            alert('CSRF token tidak ditemukan!');
            return;
        }

        // Submit form via AJAX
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
                
                // UPDATE: Generate and set next invoice number
                const currentNoNota = document.querySelector('input[name="no_nota"]').value;
                const nextNoNota = getNextNoNotaPembelian(currentNoNota);
                document.querySelector('input[name="no_nota"]').value = nextNoNota;
                
                const successModal = new bootstrap.Modal(document.getElementById('successModal'));
                successModal.show();
                
                // Clear all inputs and reset form after successful submission
                resetFormPembelian();
            } else {
                alert('Gagal menyimpan data: ' + data.message);
            }
        })
        
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat menyimpan data');
        });
    });

    // Function to reset the entire form for pembelian
    function resetFormPembelian() {
        // Clear the input row
        clearInputs();
        
        // Remove all data rows from table
        const dataRows = document.querySelectorAll('.data-row');
        dataRows.forEach(row => row.remove());
        
        // Reset row count
        rowCount = 0;
        
        // Reset supplier field
        document.getElementById('in_supplier').value = '';
        
        // Re-disable inputs
        document.getElementById('in_barang').disabled = true;
        document.getElementById('in_jml').disabled = true;
        
        // Reset diskon and ongkir fields
        document.getElementById('in_diskon').value = '0';
        document.getElementById('in_ongkir').value = '';
        
        // Reset summary displays
        document.getElementById('disp_subtotal').textContent = 'Rp. 0';
        document.getElementById('disp_after_diskon').textContent = 'Rp. 0';
        document.getElementById('disp_grand_total').textContent = 'Rp. 0';
        
        // Reset hidden raw values
        document.getElementById('subtotal_raw').value = '0';
        document.getElementById('diskon_raw').value = '0';
        document.getElementById('ongkir_raw').value = '0';
        document.getElementById('total_raw').value = '0';
        
        // Reset pembayaran dropdown to default
        document.querySelector('select[name="pembayaran"]').value = 'cash';
        
        // Restore placeholder rows if needed
        const placeholderCount = document.querySelectorAll('.placeholder-row').length;
        if (placeholderCount < 5) {
            const tableBody = document.querySelector('#notaTable tbody');
            const firstSummary = document.querySelector('.main-table-summary-row');
            
            for (let i = placeholderCount; i < 5; i++) {
                const placeholderRow = document.createElement('tr');
                placeholderRow.classList.add('placeholder-row');
                placeholderRow.innerHTML = '<td>&nbsp;</td>'.repeat(9); // 9 columns
                tableBody.insertBefore(placeholderRow, firstSummary);
            }
        }
    }

    // Print function for pembelian
    function printNotaPembelian() {
        // 1. Check ID
        if (!lastSavedId) {
            alert("ID Nota tidak ditemukan. Harap simpan data terlebih dahulu.");
            return;
        }
        
        // 2. Hide Modal
        const modalEl = document.getElementById('successModal');
        const modal = bootstrap.Modal.getInstance(modalEl);
        if (modal) {
            modal.hide();
        }

        // 3. Open Print Window
        // Matches route: /pembelian/print/{id}
        const url = `/pembelian/print/${lastSavedId}`;
        window.open(url, 'PrintPembelian', 'height=600,width=800,scrollbars=yes');
    }
    
    // Input Validation Functions
    function validateQuantity(input) {
        let value = parseFloat(input.value) || 0;
        
        if (input.value > 999) {
            input.value = 999;
            showTempAlert('Jumlah tidak boleh lebih dari 999', 'warning');
        }
        if (value < 1 && input.value !== '') {
            input.value = 1;
            showTempAlert('Jumlah minimal 1', 'warning');
        }
        calcRowTotal();
    }

    function validateDiskon(input) {
        if (input.value > 100) {
            input.value = 100;
            showTempAlert('Diskon tidak boleh lebih dari 100%', 'warning');
        }
        if (input.value < 0) {
            input.value = 0;
        }
    }

    function validateOngkir(input) {
        let rawValue = cleanRupiah(input.value);
        // тнР UPDATED LIMIT: 50 Juta
        const maxOngkir = 50000000;
        
        if (rawValue > maxOngkir) {
            rawValue = maxOngkir;
            input.value = formatRupiah(rawValue.toString());
            showTempAlert('Ongkos kirim tidak boleh lebih dari Rp. 50.000.000', 'warning');
        }
        
        // Format the value if it's valid
        if (rawValue > 0) {
            input.value = formatRupiah(rawValue.toString());
        }
        
        calcGrandTotal();
    }

    // Helper function to show temporary alerts
    function showTempAlert(message, type = 'warning') {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show temp-alert`;
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        document.body.appendChild(alertDiv);
        
        // Auto remove after 3 seconds
        setTimeout(() => {
            if (alertDiv.parentNode) {
                alertDiv.remove();
            }
        }, 3000);
    }

    // --- NEW CANCEL LOGIC ---

    // 1. Trigger the Modal
    document.getElementById('batalPembelian').addEventListener('click', function() {
        const cancelModal = new bootstrap.Modal(document.getElementById('cancelModal'));
        cancelModal.show();
    });

    // 2. Handle the "Ya, Batalkan" click inside the modal
    document.getElementById('confirmCancelBtn').addEventListener('click', function() {
        resetFormPembelian(); // Call your existing reset function
        
        // Hide the modal manually
        const modalEl = document.getElementById('cancelModal');
        const modal = bootstrap.Modal.getInstance(modalEl);
        if (modal) modal.hide();
    });

    // Input length validation function
    function validateInputLength(input, maxLength) {
        if (input.value.length > maxLength) {
            input.value = input.value.substring(0, maxLength);
            showTempAlert(`Input tidak boleh lebih dari ${maxLength} karakter`, 'warning');
        }
    }

    // Function to generate next invoice number for pembelian
    function getNextNoNotaPembelian(currentNoNota) {
        // Format: PB-dmY-001
        const today = new Date();
        const day = String(today.getDate()).padStart(2, '0');
        const month = String(today.getMonth() + 1).padStart(2, '0');
        const year = today.getFullYear();
        const todayString = day + month + year;
        
        const prefix = 'PB-' + todayString + '-';
        
        // If current number is from today, increment it
        if (currentNoNota.startsWith(prefix)) {
            const currentNumber = parseInt(currentNoNota.slice(-3));
            const nextNumber = currentNumber + 1;
            return prefix + String(nextNumber).padStart(3, '0');
        } else {
            // If it's a different day, start from 001
            return prefix + '001';
        }
    }
</script>
@endsection