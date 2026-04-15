@extends('layouts.app')

@section('styles')
<style>
    /* --- Table Layout & Borders --- */
    .purchase-table-container { overflow: visible; border: none; }
    .table-bordered { border: 1px solid #dee2e6; }
    .table > thead { border-bottom: 1px solid #dee2e6; }
    
    .table thead th {
        position: sticky; top: 0; background-color: #ffffff; z-index: 10; 
        border-bottom: none; text-align: center; vertical-align: middle;
        box-shadow: 0 2px 2px -1px rgba(0, 0, 0, 0.1); 
        border-right: 1px solid #dee2e6;
    }
    .table thead th:last-child { border-right: none; }

    /* Row Height */
    .table tbody tr { height: 45px; }
    .table tbody td { border-right: 1px solid #dee2e6; vertical-align: middle; padding: 0 10px !important; font-size: 0.9rem; }
    .table tbody td:last-child { border-right: none; }

    /* Inputs within Data Rows */
    .data-row input.form-control, .data-row select.form-select {
        height: 100%; width: 100%; border: none !important; background: transparent !important; 
        box-shadow: none !important; border-radius: 0; padding: 0 10px; font-size: 0.9rem; color: #212529;
    }
    .data-row input:focus, .data-row select:focus { outline: none; background-color: #f8fafd !important; }

    /* Editable Qty Input in Data Rows */
    .editable-qty {
        width: 70px !important;
        height: 32px !important;
        border: 1px solid #ced4da !important;
        border-radius: 4px !important;
        text-align: center !important;
        margin: 0 auto !important;
        display: block !important;
        padding: 0 5px !important;
        font-size: 0.9rem !important;
    }
    
    .editable-qty:focus {
        border-color: #86b7fe !important;
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25) !important;
        background-color: white !important;
    }

    /* --- INPUT ROW STYLES --- */
    .table-input-row td { padding: 0 !important; }
    
    .table-input-row input, .table-input-row .bg-light span { 
        height: 100%; width: 100%; border: none !important; background: transparent !important; 
        box-shadow: none !important; border-radius: 0; padding: 0 10px; font-size: 0.9rem;               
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
    .table-input-row td.text-end span { 
        text-align: right !important; 
        font-weight: bold; 
        padding-right: 5px;
    }

    /* --- HIGH VISIBILITY INPUTS (Barang, Jml, Ongkir, Nota Asal, Total Manual) --- */
    #in_barang, #in_jml, #in_ongkir, #in_nota_asal, #in_total_manual {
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

    /* Adjust Nota Asal specifically since it's in a header table */
    #in_nota_asal { width: 100% !important; }

    #in_barang:focus, #in_jml:focus, #in_ongkir:focus, #in_nota_asal:focus, #in_total_manual:focus {
        background-color: #ffffff !important;
        border-color: #86b7fe !important;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25) !important;
        outline: none;
    }

    /* Disabled state for visible inputs */
    #in_barang:disabled, #in_jml:disabled, #in_kondisi:disabled, #in_jenis_retur:disabled, #in_total_manual:disabled {
        background-color: #e9ecef !important;
        cursor: not-allowed;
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

    .table-input-row .bg-light span:first-child { text-align: center; }
    
    .bg-light { background-color: #f8f9fa !important; }

    /* --- FOOTER SUMMARY STYLING (UNIFORM) --- */
    .summary-table { background: transparent !important; }
    .summary-table tr, .summary-table td { border: none !important; background: transparent !important; }
    
    .summary-table input, .summary-table .form-control, .summary-table .form-control-plaintext {
        border: none !important; outline: none !important; box-shadow: none !important;
        background: transparent !important; height: 35px; padding: 0.2rem 0.5rem; font-size: 1rem;
    }
    .summary-table .form-control-plaintext { padding-left: 0; }
    
    .table-title-label {
        border: 1px solid #dee2e6; padding: 0.375rem 0.75rem; border-radius: 0.25rem; 
        display: inline-block; background-color: #f8f9fa; font-weight: 600; color: #495057;
    }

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

    /* Standardized Footer Values (Used for both Ongkir & Total) */
    .footer-value-text {
        font-size: 1.1rem;
        font-weight: 700;
        color: #212529; /* Standard Dark Color */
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
        font-size: 1.1rem; /* Match Total */
        font-weight: 700;  /* Match Total */
        color: #212529;
    }
    .ongkir-input:focus { outline: none; background-color: #f8fafd; }

    .grand-total-row {
        background-color: transparent !important; /* No background */
        border-top: 2px solid #dee2e6 !important;
    }

    /* Autocomplete */
    .autocomplete-wrapper { position: relative; width: 100%; height: 100%; }
    .autocomplete-list {
        position: absolute; top: 100%; left: 0; width: 100%; z-index: 1055;
        background: white; border: 1px solid #ced4da; border-top: none;
        max-height: 200px; overflow-y: auto; display: none;
    }
    .autocomplete-item { padding: 0.5rem 0.75rem; cursor: pointer; font-size: 0.9rem; }
    .autocomplete-item:hover { background-color: #e9ecef; }
    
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
        <div id="page-data" data-invoices="{{ $notaAsal->toJson() }}" style="display: none;"></div>

        <h4 class="text-center mb-4">Retur Penjualan</h4>

        {{-- Limit Warning Modal (Better Design) --}}
        <div class="modal fade" id="limitWarningModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
                <div class="modal-content">
                    <div class="modal-header bg-warning text-dark border-0">
                        <h5 class="modal-title fw-bold"><i class="bi bi-exclamation-triangle-fill me-2"></i> Batas Retur Terlampaui</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <p class="mb-3 text-center text-muted" id="limitModalMessage">
                            Permintaan retur ditolak karena melebihi kuota retur yang tersedia untuk barang ini pada nota tersebut.
                        </p>
                        <div class="bg-light rounded p-3 border">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Beli Awal:</span>
                                <span class="fw-bold" id="limitModalBeli">0</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Sudah Diretur:</span>
                                <span class="fw-bold text-danger" id="limitModalSudah">0</span>
                            </div>
                            <div class="d-flex justify-content-between border-top pt-2 mt-2">
                                <span class="text-dark fw-bold">Sisa Kuota:</span>
                                <span class="fw-bold text-success fs-5" id="limitModalSisa">0</span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 justify-content-center">
                        <button type="button" class="btn btn-secondary w-100" data-bs-dismiss="modal">Mengerti</button>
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
                        <h5 class="mb-3">Retur Penjualan Tersimpan!</h5>
                        <p class="text-muted">Nota retur penjualan telah berhasil dibuat dan menunggu approval.</p>
                    </div>
                    <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Tutup</button>
                        <button type="button" class="btn btn-primary" onclick="printReturPenjualan()">
                            <i class="bi bi-printer me-1"></i> Print Retur
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Cancel Confirmation Modal --}}
        <div class="modal fade" id="cancelModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-sm">
                <div class="modal-content text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-exclamation-circle text-danger" style="font-size: 3rem;"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Batalkan Retur?</h5>
                    <p class="text-muted small mb-4">Semua data yang telah diinput akan dihapus.</p>
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tidak</button>
                        <button type="button" class="btn btn-danger" id="confirmCancelBtn">Ya, Batalkan</button>
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('retur.penjualan.store') }}" method="POST" id="returForm" autocomplete="off">
            @csrf
            
            {{-- HEADER --}}
            <div class="row align-items-end justify-content-between mb-2">
                <div class="col-auto"><h5 class="mb-0 table-title-label">Nota Retur Penjualan</h5></div>
                <div class="col-auto">
                    <table class="table table-borderless summary-table w-auto mb-0">
                        <tr>
                            <td class="text-end pe-3">Tanggal:</td>
                            <td class="ps-2"><input type="text" name="tanggal" class="form-control-plaintext header-data" value="{{ date('Y-m-d') }}" readonly></td>
                        </tr>
                        <tr>
                            <td class="text-end pe-3">No Nota Asal:</td>
                            <td class="ps-2">
                                <div class="autocomplete-wrapper" style="width: 200px;">
                                    <input type="text" id="in_nota_asal" name="no_nota_asal" class="form-control header-data" placeholder="Cari Nota..." required>
                                    <div id="nota_list" class="autocomplete-list"></div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-end pe-3">Pelanggan:</td>
                            <td class="ps-2"><input type="text" id="disp_pelanggan" class="form-control-plaintext header-data" value="-" readonly></td>
                        </tr>
                        <tr>
                            <td class="text-end pe-3">No Retur:</td>
                            <td class="ps-2"><input type="text" name="no_retur" id="in_no_retur" class="form-control-plaintext header-data" value="{{ $autoNoRetur }}" readonly></td>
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
                                            <th style="width: 15%;">Kode Barang</th>     
                                            <th style="width: 30%;">Barang</th> {{-- ADJUSTED TO 30% --}}         
                                            <th style="width: 10%;">Jml</th>
                                            <th style="width: 15%;">Kondisi</th>
                                            <th style="width: 15%;">Jenis Retur</th>
                                            <th style="width: 10%;">Total Refund</th> {{-- ADJUSTED TO 10% --}}
                                            <th style="width: 5%;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tableBody">
                                        {{-- INPUT ROW --}}
                                        <tr class="table-input-row" id="inputRow">
                                            <td class="bg-light text-center">
                                                <span id="in_kode_display">Auto</span>
                                                <input type="hidden" id="in_kode">
                                            </td>
                                            <td>
                                                <div class="autocomplete-wrapper">
                                                    <input type="text" id="in_barang" placeholder="Pilih Barang dr Nota" maxlength="100" disabled>
                                                    <div id="barang_list" class="autocomplete-list"></div>
                                                </div>
                                            </td>
                                            <td>
                                                <input type="number" id="in_jml" placeholder="0" class="text-center" min="1" max="999" disabled
                                                    onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))">
                                            </td>
                                            <td>
                                                <select id="in_kondisi" class="form-select" disabled>
                                                    <option value="bagus">Bagus</option>
                                                    <option value="rusak">Rusak</option>
                                                </select>
                                            </td>
                                            <td>
                                                <select id="in_jenis_retur" class="form-select" disabled>
                                                    <option value="refund">Uang Kembali (Refund)</option>
                                                    <option value="tukar_barang">Tukar Barang</option>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" id="in_total_manual" class="text-end" value="Rp. 0" disabled>
                                                <input type="hidden" id="in_harga_raw" value="0">
                                            </td>
                                            <td></td> {{-- Empty for Aksi --}}
                                            <input type="hidden" id="in_max_qty" value="0">
                                            <input type="hidden" id="in_stok_tersedia" value="0">
                                        </tr>

                                        {{-- PLACEHOLDERS: 8 Rows --}}
                                        @for ($i = 0; $i < 8; $i++)
                                            <tr class="placeholder-row">
                                                <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
                                            </tr>
                                        @endfor
                                    </tbody>

                                    <tfoot style="border-top: 2px solid #dee2e6;">
                                        <input type="hidden" name="total_refund_raw" id="total_refund_raw" value="0">
                                        <input type="hidden" name="ongkir_raw" id="ongkir_raw" value="0">

                                        {{-- Ongkos Kirim --}}
                                        <tr class="main-table-summary-row border-top">
                                            <td colspan="5" class="text-end pe-4 summary-label-text">Ongkos Kirim</td>
                                            <td colspan="2" class="p-0">
                                                <input type="text" id="in_ongkir" name="ongkir" class="ongkir-input" value="" placeholder="Rp. 0">
                                            </td>
                                        </tr>

                                        {{-- Total Refund --}}
                                        <tr class="main-table-summary-row grand-total-row">
                                            <td colspan="5" class="text-end pe-4 summary-label-text align-middle">Total Refund</td>
                                            <td colspan="2" class="text-end pe-3 align-middle p-0">
                                                <span id="disp_total_refund" class="footer-value-text">Rp. 0</span>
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
                <button type="submit" class="btn btn-success">Simpan</button>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
<script>
    let lastSavedNoRetur = null;
    let allowedItems = []; 
    let rowCount = 0;

    var dataElement = document.getElementById('page-data');
    var invoicesDb = [];

    if (dataElement && dataElement.getAttribute('data-invoices')) {
        try {
            invoicesDb = JSON.parse(dataElement.getAttribute('data-invoices'));
        } catch(e) { console.error("JSON Error", e); }
    }

    // Elements
    const inNotaAsal = document.getElementById('in_nota_asal');
    const dispPelanggan = document.getElementById('disp_pelanggan');
    const inNoRetur = document.getElementById('in_no_retur');
    const inputRow = document.getElementById('inputRow');
    const tableBody = document.getElementById('tableBody');
    const inOngkir = document.getElementById('in_ongkir');

    // Input Row Elements
    const inBarang = document.getElementById('in_barang');
    const inKode = document.getElementById('in_kode');
    const inKodeDisplay = document.getElementById('in_kode_display');
    const inJml = document.getElementById('in_jml');
    const inKondisi = document.getElementById('in_kondisi');
    const inJenisRetur = document.getElementById('in_jenis_retur');
    const inHargaRaw = document.getElementById('in_harga_raw');
    const inTotalManual = document.getElementById('in_total_manual');
    const inMaxQty = document.getElementById('in_max_qty');
    const inStokTersedia = document.getElementById('in_stok_tersedia');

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

    function calcGrandTotal() {
        let totalRefund = 0;
        
        // Sum all row totals
        document.querySelectorAll('.row-total').forEach(el => {
            totalRefund += parseFloat(el.value) || 0;
        });

        // Add Ongkir
        const ongkir = cleanRupiah(inOngkir.value);
        totalRefund += ongkir;

        // Update Display and Hidden Inputs
        document.getElementById('disp_total_refund').textContent = formatRupiah(totalRefund);
        document.getElementById('total_refund_raw').value = totalRefund;
        document.getElementById('ongkir_raw').value = ongkir;
    }

    // Ongkir Listener
    inOngkir.addEventListener('keyup', function(e) {
        let val = this.value.replace(/[^0-9]/g, '');
        if(val !== "") { this.value = formatRupiah(val); }
        calcGrandTotal();
    });

    // --- 1. SETUP NOTA AUTOCOMPLETE ---
    setupAutocomplete('in_nota_asal', 'nota_list', invoicesDb, function(invoice) {
        if(invoice.pelanggan && invoice.pelanggan.nama_pelanggan) {
            dispPelanggan.value = invoice.pelanggan.nama_pelanggan;
        } else {
            dispPelanggan.value = 'Umum';
        }

        allowedItems = [];
        if(invoice.details && invoice.details.length > 0) {
            invoice.details.forEach(detail => {
                allowedItems.push({
                    kode: detail.barang.kode_barang,
                    nama: detail.barang.nama_barang,
                    harga: parseFloat(detail.harga_jual),
                    qty_beli: detail.sisa_retur !== undefined ? detail.sisa_retur : parseFloat(detail.jumlah),
                    stok_toko: parseFloat(detail.barang.stok),
                    original_qty_beli: detail.sisa_retur !== undefined ? detail.sisa_retur : parseFloat(detail.jumlah)
                });
            });
        }

        inBarang.disabled = false;
        clearTableData();
        inBarang.focus();
    });

    // --- 2. SETUP BARANG AUTOCOMPLETE ---
    const barangList = document.getElementById('barang_list');
    
    function renderBarangList(filterText = '') {
        barangList.innerHTML = '';
        if(allowedItems.length === 0) return;

        const filtered = allowedItems.filter(item => 
            item.nama.toLowerCase().includes(filterText.toLowerCase()) || 
            item.kode.toLowerCase().includes(filterText.toLowerCase())
        );

        if (filtered.length === 0) {
            barangList.style.display = 'none';
            return;
        }

        filtered.forEach(item => {
            const div = document.createElement('div');
            div.classList.add('autocomplete-item');
            const qtyRemaining = item.qty_beli;
            
            if (qtyRemaining > 0) {
                div.innerHTML = `<strong>${item.nama}</strong> <small class="text-muted">(${item.kode}) - Sisa Retur: ${qtyRemaining} | Stok Toko: ${item.stok_toko}</small>`;
                div.addEventListener('click', function( f) {
                    selectItemForInput(item);
                    barangList.style.display = 'none';
                });
                barangList.appendChild(div);
            }
        });
        
        if (barangList.children.length === 0 && filtered.length > 0) {
             const div = document.createElement('div');
             div.classList.add('autocomplete-item');
             div.innerHTML = `<span class="text-muted">Semua barang telah diretur penuh.</span>`;
             barangList.appendChild(div);
        }
        
        barangList.style.display = 'block';
    }

    inBarang.addEventListener('input', function() { renderBarangList(this.value); });
    inBarang.addEventListener('click', function() { renderBarangList(this.value); });
    inBarang.addEventListener('focus', function() {
        renderBarangList(''); // Show all items when focused
        });
    
    document.addEventListener('click', function(e) {
        if (!inBarang.contains(e.target) && !barangList.contains(e.target)) {
            barangList.style.display = 'none';
        }
        const notaList = document.getElementById('nota_list');
        if (!inNotaAsal.contains(e.target) && !notaList.contains(e.target)) {
            notaList.style.display = 'none';
        }
    });

    function selectItemForInput(item) {
        inBarang.value = item.nama;
        inKode.value = item.kode;
        inKodeDisplay.textContent = item.kode;
        inHargaRaw.value = item.harga;
        
        // Calculate remaining quota
        const totalUsed = getExistingQtyInTable(item.kode);
        const remaining = Math.max(0, item.original_qty_beli - totalUsed);
        
        inMaxQty.value = remaining; 
        inStokTersedia.value = item.stok_toko; 
        
        inJml.value = '';
        inJml.placeholder = `Sisa ${remaining}`;
        inJml.max = remaining;
        inTotalManual.value = 'Rp. 0';
        
        inJml.disabled = false;
        inKondisi.disabled = false;
        inJenisRetur.disabled = false;
        inTotalManual.disabled = false; 
        
        inJml.focus();
    }

    function getExistingQtyInTable(kodeBarang) {
        let total = 0;
        const rows = document.querySelectorAll('.data-row');
        rows.forEach(row => {
            const rowKodeInput = row.querySelector('input[name$="[kode_barang]"]');
            if (rowKodeInput && rowKodeInput.value === kodeBarang) {
                const rowQtyInput = row.querySelector('.editable-qty');
                if (rowQtyInput) {
                    total += parseFloat(rowQtyInput.value) || 0;
                }
            }
        });
        return total;
    }

    // --- FIND EXISTING ROW FOR MERGING (FIXED) ---
    function findExistingRowForMerging(kode, kondisi, jenis) {
        const rows = document.querySelectorAll('.data-row');
        for (let row of rows) {
            // Get values from data attributes (more reliable)
            const rowKode = row.getAttribute('data-kode');
            const rowKondisi = row.getAttribute('data-kondisi');
            const rowJenis = row.getAttribute('data-jenis');
            
            if (rowKode === kode && rowKondisi === kondisi && rowJenis === jenis) {
                return row;
            }
        }
        return null;
    }

    inTotalManual.addEventListener('change', function() {
        let val = cleanRupiah(this.value);
        this.value = formatRupiah(val);
    });
    
    inTotalManual.addEventListener('keyup', function(e) {
        let val = this.value.replace(/[^0-9]/g, '');
        if(val !== "") { this.value = formatRupiah(val); }
    });

    inJml.addEventListener('input', calculateRowTotal);
    inJenisRetur.addEventListener('change', calculateRowTotal);

    function calculateRowTotal() {
        console.log('calculateRowTotal called, inJml.value:', inJml.value);
        let qty = parseFloat(inJml.value);
        if(isNaN(qty)) qty = 0;

         if (qty < 0) {
            console.warn('Negative quantity detected, resetting to 0');
            inJml.value = '';
            qty = 0;
        }
        
        const price = parseFloat(inHargaRaw.value);
        const jenis = inJenisRetur.value;
        const maxBeli = parseFloat(inMaxQty.value); 
        const stockToko = parseFloat(inStokTersedia.value);
        const kode = inKode.value;

        // maxBeli is already the remaining quota (original - already in table)
        // So we don't need to subtract currentUsed again
        const remainingReturn = maxBeli;
        
        if(qty > remainingReturn) {
            qty = remainingReturn;
            inJml.value = remainingReturn;
            showTempAlert(`Melebihi sisa yang bisa diretur! (Sisa: ${remainingReturn})`, 'warning');
        }

        if(jenis === 'tukar_barang') {
            if (qty > stockToko) {
                showTempAlert(`Stok toko tidak cukup untuk tukar barang! (Tersedia: ${stockToko})`, 'danger');
            }
            inTotalManual.value = 'Rp. 0';
            inTotalManual.disabled = true; 
        } else {
            inTotalManual.disabled = false; 
            const total = qty * price;
            inTotalManual.value = formatRupiah(total.toString());
        }
    }

    inJml.addEventListener('keypress', function(e) { 
        if(e.key === 'Enter') { 
            e.preventDefault(); 
            addInputToTable(); 
        } 
    });
    
    inTotalManual.addEventListener('keypress', function(e) { 
        if(e.key === 'Enter') { 
            e.preventDefault(); 
            addInputToTable(); 
        } 
    });

    // --- ADD DATA ROW WITH MERGING (UPDATED) ---
    function addInputToTable() {
        const kode = inKode.value;
        const barang = inBarang.value;
        let qty = parseFloat(inJml.value);
        const kondisi = inKondisi.value; 
        const jenis = inJenisRetur.value;
        const stockToko = parseFloat(inStokTersedia.value);
        const harga = parseFloat(inHargaRaw.value);
        
        if(!kode || !barang) { 
            showTempAlert('Pilih barang terlebih dahulu', 'warning'); 
            return; 
        }
        
        if(!qty || qty <= 0) { 
            showTempAlert('Masukkan jumlah retur', 'warning'); 
            return; 
        }
        
        // --- SIMPLE MERGE LOGIC ---
        const existingRow = findExistingRowForMerging(kode, kondisi, jenis, harga);
        
        if (existingRow) {
            try {
                // MERGE: Add new quantity to existing row
                const existingQtyInput = existingRow.querySelector('.editable-qty');
                const existingQty = parseFloat(existingQtyInput.value) || 0;
                const newTotalQty = existingQty + qty;
                
                // Update the row with new total quantity
                updateRowWithNewQty(existingRow, newTotalQty, kode, harga, jenis, stockToko);
            } catch (error) {
                console.error('Error during merge:', error);
            } finally {
                // ALWAYS reset the input row, even if there was an error
                resetInputRow();
                inBarang.focus();
            }
            return;
        }
        
        // --- NO MERGE: CREATE NEW ROW ---
        // Check return quota (simple check)
        const totalUsed = getExistingQtyInTable(kode);
        const itemInAllowed = allowedItems.find(item => item.kode === kode);
        if (!itemInAllowed) {
            showTempAlert(`Barang tidak ditemukan dalam daftar!`, 'danger');
            return;
        }
        
        const originalQuota = itemInAllowed.original_qty_beli || 0;
        
        if ((totalUsed + qty) > originalQuota) {
            const remaining = Math.max(0, originalQuota - totalUsed);
            showTempAlert(`Melebihi kuota retur! Sisa kuota: ${remaining}`, 'danger');
            return;
        }

        // Check stock for tukar_barang (simple check)
        if (jenis === 'tukar_barang') {
            // Calculate total tukar_barang for this item
            let totalTukarBarang = 0;
            const allRows = document.querySelectorAll('.data-row');
            allRows.forEach(row => {
                const rowKode = row.getAttribute('data-kode');
                const rowJenis = row.getAttribute('data-jenis');
                if (rowKode === kode && rowJenis === 'tukar_barang') {
                    const rowQty = parseFloat(row.querySelector('.editable-qty').value) || 0;
                    totalTukarBarang += rowQty;
                }
            });
            
            if ((totalTukarBarang + qty) > stockToko) {
                const available = Math.max(0, stockToko - totalTukarBarang);
                showTempAlert(`Stok tidak cukup! Stok tersedia: ${available}`, 'danger');
                return;
            }
        }

        let total = 0;
        if (jenis === 'refund') {
            total = qty * harga;
        }

        // Create the row with proper attributes
        const tr = document.createElement('tr');
        tr.className = 'data-row';
        tr.setAttribute('data-kode', kode);
        tr.setAttribute('data-harga', harga);
        tr.setAttribute('data-jenis', jenis);
        tr.setAttribute('data-kondisi', kondisi);
        tr.setAttribute('data-stok', stockToko);
        tr.setAttribute('data-original-max', originalQuota);

        // Make sure the HTML includes the total-display class
        tr.innerHTML = `
            <td class="text-center">${kode} <input type="hidden" name="items[${rowCount}][kode_barang]" value="${kode}"></td>
            <td>${barang}</td>
            <td class="text-center">
                <input type="number" class="editable-qty" value="${qty}" min="1"
                    data-kode="${kode}" data-original-max="${originalQuota}">
                <input type="hidden" name="items[${rowCount}][qty]" value="${qty}" class="hidden-qty">
            </td>
            <td class="text-center">
                <span class="badge ${kondisi === 'rusak' ? 'bg-danger' : 'bg-success'}">${kondisi.toUpperCase()}</span>
                <input type="hidden" name="items[${rowCount}][kondisi]" value="${kondisi}">
            </td>
            <td class="text-center">
                <span class="badge ${jenis === 'tukar_barang' ? 'bg-primary' : 'bg-secondary'}">${jenis === 'tukar_barang' ? 'Tukar Barang' : 'Refund Dana'}</span>
                <input type="hidden" name="items[${rowCount}][jenis_retur]" value="${jenis}">
            </td>
            <td class="text-end row-total-display">
                <span class="total-display">${formatRupiah(total.toString())}</span>
                <input type="hidden" name="items[${rowCount}][total]" value="${total}" class="row-total">
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-light text-danger p-0" onclick="removeRow(this)" title="Hapus">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `;

        // INSERT LOGIC: Insert immediately after inputRow
        if (inputRow && inputRow.nextSibling) {
            inputRow.parentNode.insertBefore(tr, inputRow.nextSibling);
        } else {
            inputRow.parentNode.appendChild(tr);
        }

        // Add event listeners for editable qty
        const qtyInput = tr.querySelector('.editable-qty');
        qtyInput.addEventListener('change', function() {
            updateRowWithNewQty(tr, parseFloat(this.value), kode, harga, jenis, stockToko);
        });

        qtyInput.addEventListener('blur', function() {
            updateRowWithNewQty(tr, parseFloat(this.value), kode, harga, jenis, stockToko);
        });

        // Prevent Enter key from submitting form
        qtyInput.addEventListener('keypress', function(e) {
            if(e.key === 'Enter') {
                e.preventDefault();
                this.blur();
            }
        });

        // REMOVE PLACEHOLDER LOGIC
        const placeholders = tableBody.querySelectorAll('.placeholder-row');
        if(placeholders.length > 0) {
            placeholders[placeholders.length - 1].remove();
        }

        rowCount++;

        resetInputRow();
        updateAllowedItems();
        calcGrandTotal();
        inBarang.focus();
    }

    // --- UPDATE ROW WITH NEW QUANTITY (with proper validation) ---
    function updateRowWithNewQty(row, newQty, kode, harga, jenis, stockToko) {
        if (isNaN(newQty) || newQty < 1) {
            newQty = 1;
        }
        
        // Get the item from allowedItems
        const itemInAllowed = allowedItems.find(item => item.kode === kode);
        if (!itemInAllowed) {
            showTempAlert(`Barang tidak ditemukan dalam daftar!`, 'danger');
            row.querySelector('.editable-qty').value = 1;
            row.querySelector('.hidden-qty').value = 1;
            return;
        }
        
        const originalQuota = itemInAllowed.original_qty_beli || 0;
        
        // Calculate total used from ALL rows EXCEPT this one
        let totalUsedInOtherRows = 0;
        const allRows = document.querySelectorAll('.data-row');
        allRows.forEach(otherRow => {
            if (otherRow === row) return;
            
            const otherKode = otherRow.querySelector('input[name$="[kode_barang]"]').value;
            if (otherKode === kode) {
                const otherQtyInput = otherRow.querySelector('.editable-qty');
                totalUsedInOtherRows += parseFloat(otherQtyInput.value) || 0;
            }
        });
        
        // Calculate MAX allowed for this row: original quota minus what's used in other rows
        let maxAllowed = originalQuota - totalUsedInOtherRows;
        
        // For tukar_barang, also check total stock usage
        if (jenis === 'tukar_barang') {
            let totalTukarBarangInOtherRows = 0;
            allRows.forEach(otherRow => {
                if (otherRow === row) return;
                
                const otherKode = otherRow.querySelector('input[name$="[kode_barang]"]').value;
                const otherJenis = otherRow.querySelector('input[name$="[jenis_retur]"]').value;
                if (otherKode === kode && otherJenis === 'tukar_barang') {
                    const otherQtyInput = otherRow.querySelector('.editable-qty');
                    totalTukarBarangInOtherRows += parseFloat(otherQtyInput.value) || 0;
                }
            });
            
            // The new total tukar_barang would be: newQty + totalTukarBarangInOtherRows
            const newTotalTukarBarang = newQty + totalTukarBarangInOtherRows;
            
            if (newTotalTukarBarang > stockToko) {
                // Calculate how much we can set for this row
                const maxByStock = Math.max(0, stockToko - totalTukarBarangInOtherRows);
                newQty = Math.min(newQty, maxByStock);
                row.querySelector('.editable-qty').value = newQty;
                
                if (newQty < maxByStock) {
                    showTempAlert(`Stok tidak cukup! Maksimal untuk row ini: ${maxByStock}`, 'warning');
                }
            }
            
            // Also cap by the quota
            maxAllowed = Math.min(maxAllowed, stockToko - totalTukarBarangInOtherRows);
        }
        
        // Ensure maxAllowed is not negative
        maxAllowed = Math.max(0, maxAllowed);
        
        // Check if newQty exceeds maxAllowed (for all item types)
        if (newQty > maxAllowed) {
            newQty = maxAllowed;
            row.querySelector('.editable-qty').value = maxAllowed;
            if (maxAllowed > 0) {
                showTempAlert(`Melebihi kuota retur! Maksimal: ${maxAllowed}`, 'warning');
            } else {
                showTempAlert(`Kuota retur sudah habis!`, 'warning');
            }
        }
        
        // Ensure we don't go below 1
        if (newQty < 1) {
            newQty = 1;
            row.querySelector('.editable-qty').value = 1;
        }
        
        // Update inputs
        const editableQtyInput = row.querySelector('.editable-qty');
        const hiddenQtyInput = row.querySelector('.hidden-qty');
        
        editableQtyInput.value = newQty;
        hiddenQtyInput.value = newQty;
        
        // Trigger change event to update other calculations
        editableQtyInput.dispatchEvent(new Event('change', { bubbles: true }));
        
        // Calculate and update total
        let total = 0;
        if (jenis === 'refund') {
            total = newQty * harga;
        }
        
        // Update display and hidden total
        const totalDisplay = row.querySelector('.total-display');
        const totalInput = row.querySelector('.row-total');
        totalDisplay.textContent = formatRupiah(total.toString());
        totalInput.value = total;
        
        // Update allowed items
        updateAllowedItems();
        
        // Update grand total
        calcGrandTotal();
        
        // Update input row if same item is selected
        if (inKode.value === kode) {
            updateInputRowForItem(kode);
        }
    }

    function updateInputRowForItem(kode) {
        const qtyUsed = getExistingQtyInTable(kode);
        const item = allowedItems.find(item => item.kode === kode);
        if (item) {
            const remaining = item.original_qty_beli - qtyUsed;
            inJml.placeholder = `Sisa ${remaining}`;
            inJml.max = Math.max(0, remaining);
        }
    }

    // --- UPDATE ALLOWED ITEMS AFTER CHANGES ---
    function updateAllowedItems() {
        allowedItems.forEach(item => {
            const totalUsed = getExistingQtyInTable(item.kode);
            item.qty_beli = Math.max(0, item.original_qty_beli - totalUsed);
        });
    }

    window.removeRow = function(btn) {
        const row = btn.closest('tr');
        const kode = row.getAttribute('data-kode');
        
        row.remove();
        
        const currentPlaceholders = tableBody.querySelectorAll('.placeholder-row').length;
        if(currentPlaceholders < 8) {
            const tr = document.createElement('tr');
            tr.className = 'placeholder-row';
            tr.innerHTML = '<td>&nbsp;</td>'.repeat(7);
            tableBody.appendChild(tr);
        }
        
        // Update allowed items and calculations
        updateAllowedItems();
        calcGrandTotal();
        
        // Update input row if same item is selected
        if (inKode.value === kode) {
            updateInputRowForItem(kode);
        }
        
        rowCount--;
    }

    function resetInputRow() {
        console.log('resetInputRow called');
        
        // Clear all inputs
        inBarang.value = '';
        inKode.value = '';
        inKodeDisplay.textContent = 'Auto';
        inJml.value = '';
        inJml.placeholder = '0';
        inJml.max = '';
        inHargaRaw.value = '0';
        inTotalManual.value = 'Rp. 0';
        inMaxQty.value = '0';
        inStokTersedia.value = '0';
        
        // Disable ONLY the dependent inputs (not inBarang!)
        inJml.disabled = true;
        inKondisi.disabled = true;
        inJenisRetur.disabled = true;
        inTotalManual.disabled = true;
        
        // Reset selects to default values
        inKondisi.selectedIndex = 0; // Bagus
        inJenisRetur.selectedIndex = 0; // Refund
        
        // Clear and hide autocomplete list
        barangList.innerHTML = '';
        barangList.style.display = 'none';
        
        console.log('resetInputRow completed');
    }

    function clearTableData() {
        const rows = tableBody.querySelectorAll('.data-row');
        rows.forEach(r => r.remove());
        rowCount = 0;
        
        const currentPlaceholders = tableBody.querySelectorAll('.placeholder-row').length;
        if(currentPlaceholders < 8) {
            for(let i = currentPlaceholders; i < 8; i++) {
                const tr = document.createElement('tr');
                tr.className = 'placeholder-row';
                tr.innerHTML = '<td>&nbsp;</td>'.repeat(7);
                tableBody.appendChild(tr);
            }
        }
        
        // Reset allowed items to original values
        allowedItems.forEach(item => {
            item.qty_beli = item.original_qty_beli;
        });
        
        calcGrandTotal();
    }

    function resetReturForm() {
        inNotaAsal.value = '';
        dispPelanggan.value = '-';
        inOngkir.value = '';
        allowedItems = [];
        clearTableData();
        resetInputRow();
        inBarang.disabled = true;
        
        document.getElementById('disp_total_refund').textContent = 'Rp. 0';
        document.getElementById('total_refund_raw').value = '0';
        document.getElementById('ongkir_raw').value = '0';
    }

    function getNextNoRetur(currentNo) {
        const parts = currentNo.split('-');
        if (parts.length >= 3) {
            const prefix = parts.slice(0, parts.length - 1).join('-'); 
            const numPart = parts[parts.length - 1]; 
            const nextNum = parseInt(numPart) + 1;
            return prefix + '-' + String(nextNum).padStart(3, '0');
        }
        return currentNo;
    }

    document.getElementById('returForm').onsubmit = function(e) {
        e.preventDefault();
        const rows = document.querySelectorAll('.data-row');
        if (rows.length === 0) {
            showTempAlert('Harap masukkan minimal satu barang untuk diretur.', 'warning');
            return;
        }

        // Validate all rows before submission
        let isValid = true;
        rows.forEach(row => {
            const kode = row.getAttribute('data-kode');
            const qty = parseFloat(row.querySelector('.editable-qty').value);
            const jenis = row.getAttribute('data-jenis');
            const stockToko = parseFloat(row.getAttribute('data-stok'));
            
            // Check for tukar_barang stock
            if (jenis === 'tukar_barang' && qty > stockToko) {
                isValid = false;
                showTempAlert(`Barang ${kode}: Stok tidak cukup untuk tukar barang!`, 'danger');
            }
            
            // Check return quota
            const itemInAllowed = allowedItems.find(item => item.kode === kode);
            if (itemInAllowed && qty > itemInAllowed.original_qty_beli) {
                isValid = false;
                showTempAlert(`Barang ${kode}: Melebihi kuota retur!`, 'danger');
            }
        });
        
        if (!isValid) return;

        const formData = new FormData(this);
        const csrfToken = document.querySelector('input[name="_token"]').value;

        fetch(this.action, {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrfToken },
            body: formData
        })
        .then(async response => {
            const data = await response.json();
            
            if (response.ok && data.success) {
                lastSavedNoRetur = data.no_retur;
                const modal = new bootstrap.Modal(document.getElementById('successModal'));
                modal.show();
                
                const currentNo = inNoRetur.value;
                const nextNo = getNextNoRetur(lastSavedNoRetur);

                updateLocalInvoiceData(); 

                resetReturForm();
                inNoRetur.value = nextNo;
            } else {
                console.log("Error response:", data);
                const msg = data.message || "Terjadi kesalahan";
                
                const match = msg.match(/Beli:\s*(\d+).*Sudah Retur:\s*(\d+).*Sisa Boleh Retur:\s*(\d+)/);
                
                if (match) {
                    const beli = match[1];
                    const sudah = match[2];
                    const sisa = match[3];
                    
                    document.getElementById('limitModalBeli').textContent = beli;
                    document.getElementById('limitModalSudah').textContent = sudah;
                    document.getElementById('limitModalSisa').textContent = sisa;
                    
                    const limitModal = new bootstrap.Modal(document.getElementById('limitWarningModal'));
                    limitModal.show();
                } else {
                    showTempAlert(msg, 'danger');
                }
            }
        })
        .catch(error => {
            console.error('Network/Parse Error:', error);
            showTempAlert('Terjadi kesalahan koneksi atau server.', 'danger');
        });
    };

    function showTempAlert(message, type = 'warning') {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show temp-alert`;
        alertDiv.innerHTML = `${message}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>`;
        document.body.appendChild(alertDiv);
        setTimeout(() => alertDiv.remove(), 3000);
    }

    document.getElementById('btnBatal').addEventListener('click', function() {
        new bootstrap.Modal(document.getElementById('cancelModal')).show();
    });
    
    document.getElementById('confirmCancelBtn').addEventListener('click', function() {
        resetReturForm();
        const modalEl = document.getElementById('cancelModal');
        const modal = bootstrap.Modal.getInstance(modalEl);
        if(modal) modal.hide();
    });

    window.printReturPenjualan = function() {
        if (!lastSavedNoRetur) return;
        const url = `/penjualan/print_retur/${lastSavedNoRetur}`;
        window.open(url, 'PrintRetur', 'height=600,width=800,scrollbars=yes');
        const modalEl = document.getElementById('successModal');
        const modal = bootstrap.Modal.getInstance(modalEl);
        if(modal) modal.hide();
    }

    function setupAutocomplete(inputId, listId, dataProvider, onSelect) {
        const input = document.getElementById(inputId);
        const list = document.getElementById(listId);
        function renderList(filterText = '') {
            list.innerHTML = '';
            const filtered = dataProvider.filter(item => item.no_nota.toLowerCase().includes(filterText.toLowerCase())).slice(0, 5);
            if (filtered.length === 0) { list.style.display = 'none'; return; }
            filtered.forEach(itemVal => {
                const item = document.createElement('div');
                item.classList.add('autocomplete-item');
                let cust = itemVal.pelanggan ? itemVal.pelanggan.nama_pelanggan : 'Umum';
                item.textContent = `${itemVal.no_nota} - ${cust}`;
                item.addEventListener('click', function() {
                    input.value = itemVal.no_nota; 
                    list.style.display = 'none';
                    if(onSelect) onSelect(itemVal); 
                });
                list.appendChild(item);
            });
            list.style.display = 'block';
        }
        input.addEventListener('click', function() { renderList(input.value); });
        input.addEventListener('input', function() { renderList(input.value); }); 
    }

    function updateLocalInvoiceData() {
        const currentNota = inNotaAsal.value;
        const rows = document.querySelectorAll('.data-row');
        
        // 1. Find the invoice in our local variable
        const index = invoicesDb.findIndex(inv => inv.no_nota === currentNota);
        if (index === -1) return;

        const invoice = invoicesDb[index];

        // 2. Subtract the quantities we just returned
        rows.forEach(row => {
            const kode = row.querySelector('input[name$="[kode_barang]"]').value;
            const qtyRetur = parseFloat(row.querySelector('.hidden-qty').value) || 0;

            const detail = invoice.details.find(d => d.barang.kode_barang === kode);
            if (detail) {
                let currentSisa = (typeof detail.sisa_retur !== 'undefined') ? detail.sisa_retur : parseFloat(detail.jumlah);
                detail.sisa_retur = Math.max(0, currentSisa - qtyRetur);
            }
        });

        // 3. Check if invoice is effectively empty
        const hasLeftover = invoice.details.some(d => d.sisa_retur > 0);

        // 4. If empty, remove from the list
        if (!hasLeftover) {
            invoicesDb.splice(index, 1);
        }
    }

</script>
@endsection