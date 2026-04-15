@extends('layouts.app')

@section('styles')
<style>
    .table thead th {
        position: sticky; top: 0; background-color: #ffffff; z-index: 10; text-align: center;
    }
    .table tbody td { background-color: #ffffff; vertical-align: middle; }
    
    .table-title-label {
        border: 1px solid #dee2e6; padding: 0.375rem 0.75rem;
        border-radius: 0.25rem; display: inline-block; background-color: #f8f9fa;
    }
    
    .table-input-row td { padding: 0 !important; }
    
    .table-input-row input.form-control, 
    .table-input-row textarea.form-control {
        font-size: 0.85rem; border-radius: 0; 
        border: none; box-shadow: none;
        width: 100%;
        resize: none;
        overflow: hidden; 
        line-height: 1.5;
        padding: 5px 10px;
        min-height: 38px; 
    }
    
    .table-input-row input[readonly] {
        background-color: #f8f9fa; cursor: not-allowed;
    }

    input[type=text] { -moz-appearance: textfield; }

    .placeholder-row td { color: #ccc; }
    
    .data-row { background-color: #f8f9fa; }

    .wrap-text {
        white-space: normal;
        word-wrap: break-word;
        word-break: break-word;
    }

    .temp-alert {
        position: fixed; top: 20px; right: 20px; z-index: 9999;
        min-width: 300px; animation: slideInRight 0.3s ease-out;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    @keyframes slideInRight {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
</style>
@endsection

@section('content')
    <div class="container-fluid">
        
        <div id="error-data" data-has-errors="{{ $errors->any() ? 'true' : 'false' }}" style="display: none;"></div>
        <input type="hidden" id="current_wallet_balance" value="{{ $saldoDompet ?? 0 }}">

        <h4 class="text-center mb-4">Kas Pengeluaran</h4>
        
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row align-items-center justify-content-between mb-2">
            <div class="col-auto">
                <h5 class="mb-0 table-title-label">Tabel Kas Pengeluaran</h5>
                <small class="text-muted ms-2">Saldo: Rp {{ number_format($saldoDompet ?? 0, 0, ',', '.') }}</small>
            </div>
            <div class="col-md-4"></div>
        </div>
        
        <form action="{{ route('kas.pengeluaran.store') }}" method="POST" id="kasForm">
            @csrf
            <div class="row">
                <div class="col-md-12">
                    <div class="card shadow-sm">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped mb-0" id="kasTable" style="table-layout: fixed;">
                                    <thead>
                                        <tr>
                                            <th style="width: 25%;">Tanggal</th>     
                                            <th style="width: 50%;">Keterangan</th>         
                                            <th style="width: 25%;">Nominal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {{-- INPUT ROW --}}
                                        <tr class="table-input-row">
                                            <td style="vertical-align: top;">
                                                <input type="date" id="input_tanggal" class="form-control" 
                                                       value="{{ date('Y-m-d') }}" readonly style="height: 38px;">
                                            </td>
                                            <td>
                                                <textarea id="input_keterangan" class="form-control input-enter" 
                                                       placeholder="Masukan Barang/Keterangan (Max 255 Karakter)"
                                                       maxlength="255" rows="1"></textarea>
                                            </td>
                                            <td style="vertical-align: top;">
                                                <input type="text" id="input_jumlah" class="form-control input-enter text-end" 
                                                       placeholder="Rp 0" 
                                                       onkeyup="formatInputRupiah(this)" style="height: 38px;">
                                            </td>
                                        </tr>
                                        
                                        {{-- PLACEHOLDER ROWS (UPDATED TO 5) --}}
                                        @for ($i = 0; $i < 5; $i++)
                                            <tr class="placeholder-row">
                                                <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
                                            </tr>
                                        @endfor
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="d-flex justify-content-end mt-2">
                <button type="button" class="btn btn-warning me-2" id="btnBersihkan">Bersihkan</button>
                <button type="submit" class="btn btn-success">Simpan</button>
            </div>
        </form>
    </div>

    {{-- ERROR MODAL --}}
    <div class="modal fade" id="errorModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-danger">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Gagal Menyimpan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center p-4">
                    <i class="bi bi-exclamation-circle-fill text-danger" style="font-size: 3rem;"></i>
                    <p class="mt-3 fw-bold">
                        @if($errors->any())
                            {{ $errors->first() }}
                        @endif
                    </p>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    {{-- WARNING MODAL FOR CLEAR --}}
    <div class="modal fade" id="clearModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content text-center p-4">
                <div class="mb-3">
                    <i class="bi bi-exclamation-triangle text-warning" style="font-size: 3rem;"></i>
                </div>
                <h5 class="fw-bold mb-2">Bersihkan Tabel?</h5>
                <p class="text-muted small mb-4">Semua data yang belum disimpan akan dihapus dari tabel ini.</p>
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-warning text-white" id="confirmClearBtn">Ya, Bersihkan</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var errorData = document.getElementById('error-data');
        if(errorData && errorData.getAttribute('data-has-errors') === 'true') {
            var errorModal = new bootstrap.Modal(document.getElementById('errorModal'));
            errorModal.show();
        }
    });

    const inputKeterangan = document.getElementById('input_keterangan');
    const inputJumlah = document.getElementById('input_jumlah');
    const inputTanggal = document.getElementById('input_tanggal');
    const tableBody = document.querySelector('#kasTable tbody');
    const maxBalance = parseFloat(document.getElementById('current_wallet_balance').value) || 0;
    
    let rowCount = 0;

    function formatInputRupiah(input) {
        let valueStr = input.value.replace(/[^,\d]/g, '').toString();
        let numericValue = parseFloat(valueStr.replace(/,/g, '')) || 0;

        if (numericValue > maxBalance) {
            showTempAlert("Saldo tidak cukup! Maksimal: Rp " + maxBalance.toLocaleString('id-ID'), "danger");
            valueStr = maxBalance.toString();
        }

        let split = valueStr.split(',');
        let sisa = split[0].length % 3;
        let rupiah = split[0].substr(0, sisa);
        let ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        if (ribuan) {
            let separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }

        rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
        input.value = valueStr ? 'Rp ' + rupiah : '';
    }

    function cleanRupiah(str) {
        if (!str) return 0;
        return parseFloat(str.replace(/[^0-9,-]/g, '')) || 0;
    }

    function addRow() {
        const tanggal = inputTanggal.value;
        const keterangan = inputKeterangan.value.trim();
        const jumlahRaw = inputJumlah.value;
        const jumlah = cleanRupiah(jumlahRaw);

        if (!keterangan || !jumlah || jumlah <= 0) {
            showTempAlert("Mohon isi Keterangan dan Nominal yang valid.", "warning");
            return;
        }

        if (keterangan.length > 255) {
            showTempAlert("Keterangan tidak boleh lebih dari 255 karakter!", "warning");
            return;
        }

        if (jumlah > maxBalance) {
            showTempAlert("Saldo tidak cukup! Maksimal: Rp " + maxBalance.toLocaleString('id-ID'), "danger");
            inputJumlah.value = "Rp " + maxBalance.toLocaleString('id-ID');
            return;
        }

        const newRow = document.createElement('tr');
        newRow.className = 'data-row';
        newRow.innerHTML = `
            <td class="text-center">${tanggal}
                <input type="hidden" name="items[${rowCount}][tanggal]" value="${tanggal}">
            </td>
            <td class="wrap-text">${keterangan}
                <input type="hidden" name="items[${rowCount}][keterangan]" value="${keterangan}">
            </td>
            <td class="text-end">Rp ${jumlah.toLocaleString('id-ID')}
                <input type="hidden" name="items[${rowCount}][jumlah]" value="${jumlah}">
            </td>
        `;

        const firstPlaceholder = tableBody.querySelector('.placeholder-row');
        if (firstPlaceholder) {
            tableBody.insertBefore(newRow, firstPlaceholder);
            firstPlaceholder.remove();
        } else {
            tableBody.appendChild(newRow);
        }

        rowCount++;
        
        inputKeterangan.value = '';
        inputJumlah.value = '';
        inputKeterangan.focus();
    }

    function showTempAlert(message, type = 'warning') {
        const existingAlert = document.querySelector('.temp-alert');
        if (existingAlert) existingAlert.remove();

        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show position-fixed temp-alert`;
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

    [inputKeterangan, inputJumlah].forEach(item => {
        item.addEventListener('keypress', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault(); 
                if (this === inputKeterangan && this.value) {
                    inputJumlah.focus(); 
                } else if (this === inputJumlah) {
                    addRow(); 
                }
            }
        });
    });

    // --- LOGIC TOMBOL BERSIHKAN ---
    document.getElementById('btnBersihkan').addEventListener('click', function() {
        if (document.querySelectorAll('.data-row').length === 0 && !inputKeterangan.value && !inputJumlah.value) {
            return;
        }
        var myModal = new bootstrap.Modal(document.getElementById('clearModal'));
        myModal.show();
    });

    document.getElementById('confirmClearBtn').addEventListener('click', function() {
        clearTable();
        var el = document.getElementById('clearModal');
        var modal = bootstrap.Modal.getInstance(el);
        if (modal) modal.hide();
    });

    function clearTable() {
        const dataRows = tableBody.querySelectorAll('.data-row');
        dataRows.forEach(row => row.remove());

        const currentPlaceholders = tableBody.querySelectorAll('.placeholder-row');
        const placeholderCount = currentPlaceholders.length;
        
        // UPDATED TO 5
        if (placeholderCount < 5) {
            for (let i = placeholderCount; i < 5; i++) {
                const tr = document.createElement('tr');
                tr.className = 'placeholder-row';
                tr.innerHTML = '<td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>';
                tableBody.appendChild(tr);
            }
        }

        rowCount = 0;
        inputKeterangan.value = '';
        inputJumlah.value = '';
        inputKeterangan.focus();
    }
</script>
@endsection