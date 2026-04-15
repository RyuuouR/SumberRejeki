@extends('layouts.app')

@section('styles')
<style>
    /* Matches your Laporan Pembelian Style */
    .table thead th {
        position: sticky; top: 0; background-color: #ffffff; 
        z-index: 10; vertical-align: middle; text-align: center;
        border-bottom: 2px solid #dee2e6;
    }
    .table tbody td {
        background-color: #ffffff; vertical-align: middle;
        border-right: 1px solid #dee2e6;
    }
    .table tbody td:last-child { border-right: none; }
    
    .table-title-label {
        border: 1px solid #dee2e6; padding: 0.375rem 0.75rem;
        border-radius: 0.25rem; display: inline-block; background-color: #f8f9fa;
        font-weight: bold;
    }
    
    /* Scrollable Container */
    .table-container {
        max-height: 350px; overflow-y: auto;
        border: 1px solid #dee2e6; border-radius: 0.25rem;
    }
    
    /* Inputs */
    .date-input-group { width: 150px; }
    .form-control-sm { border: 1px solid #ced4da; border-radius: 0.2rem; }
    .input-group-text { background-color: #f8f9fa; border: 1px solid #ced4da; }

    /* Colors */
    .text-success { color: #198754 !important; }
    .text-danger { color: #dc3545 !important; }

    /* --- Pagination Styles --- */
    .pagination { all: revert !important; }
    .page-link { all: revert !important; padding: 0.375rem 0.75rem !important; font-size: 0.875rem !important; }
    input[type=number]::-webkit-inner-spin-button, input[type=number]::-webkit-outer-spin-button { -webkit-appearance: none; margin: 0; }
    input[type=number] { -moz-appearance: textfield; }
</style>
@endsection

@section('content')
    <div class="container-fluid">
        <h4 class="text-center mb-4">Laporan Kas</h4>
        
        {{-- =========================================== --}}
        {{-- 1. TABEL KAS PEMASUKAN --}}
        {{-- =========================================== --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white d-flex align-items-center flex-wrap">
                <h5 class="mb-0 table-title-label me-3">Tabel Kas Pemasukan</h5>
                
                {{-- Filter Form --}}
                <form action="{{ route('laporan.kas') }}" method="GET" class="d-flex flex-wrap align-items-center gap-2">
                    {{-- Keep Keluar params hidden --}}
                    <input type="hidden" name="search_keluar" value="{{ request('search_keluar') }}">
                    <input type="hidden" name="start_keluar" value="{{ request('start_keluar') }}">
                    <input type="hidden" name="end_keluar" value="{{ request('end_keluar') }}">
                    <input type="hidden" name="page_keluar" value="{{ request('page_keluar') }}">

                    {{-- Search --}}
                    <div class="input-group w-auto me-3" style="max-width: 250px;">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                        <input type="text" name="search_masuk" class="form-control border-start-0" placeholder="Cari Keterangan..." value="{{ request('search_masuk') }}">
                    </div>

                    {{-- Date Range --}}
                    <div class="input-group date-input-group me-2">
                        <input type="date" name="start_masuk" id="start_masuk" class="form-control" value="{{ request('start_masuk') }}">
                    </div>
                    <div class="input-group date-input-group me-3">
                        <input type="date" name="end_masuk" id="end_masuk" class="form-control" value="{{ request('end_masuk') }}">
                    </div>

                    <button type="submit" class="btn btn-sm btn-secondary me-2"><i class="bi bi-filter"></i> Filter</button>
                    
                    {{-- PRINT REPORT BUTTON (List View) --}}
                    <button type="submit" 
                            formaction="{{ route('laporan.kas.print') }}" 
                            formtarget="_blank" 
                            name="print_type" 
                            value="masuk" 
                            class="btn btn-sm btn-success">
                        <i class="bi bi-printer"></i> Cetak Laporan
                    </button>
                </form>
            </div>
            
            <div class="card-body p-0">
                <div class="table-responsive table-container">
                    <table class="table table-bordered table-striped mb-0">
                        <thead>
                            <tr>
                                <th style="width: 20%;">Tanggal</th>
                                <th style="width: 60%;">Keterangan</th>
                                <th style="width: 20%;">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kasMasuk as $row)
                            <tr>
                                <td class="text-center">{{ \Carbon\Carbon::parse($row->tanggal)->format('d-m-Y') }}</td>
                                <td>{{ $row->keterangan }}</td>
                                <td class="text-end text-success fw-bold">+ Rp {{ number_format($row->jumlah, 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="text-center py-4 text-muted">Tidak ada data pemasukan.</td></tr>
                            @endforelse

                            {{-- Filler Rows --}}
                            @php $remM = 6 - $kasMasuk->count(); @endphp
                            @if($remM > 0 && $kasMasuk->count() > 0)
                                @for($i=0; $i<$remM; $i++) <tr><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr> @endfor
                            @elseif($kasMasuk->count() == 0)
                                @for($i=0; $i<5; $i++) <tr><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr> @endfor
                            @endif
                        </tbody>
                    </table>
                </div>
                {{-- Pagination (Pemasukan) --}}
                <div class="p-3 border-top d-flex justify-content-center align-items-center">
                    <div class="d-flex align-items-center gap-2">
                         <a href="{{ $kasMasuk->appends(request()->query())->previousPageUrl() }}" class="btn btn-sm btn-outline-secondary p-0 px-2 {{ $kasMasuk->onFirstPage() ? 'disabled' : '' }}"><i class="bi bi-chevron-left"></i></a>
                        <div class="input-group input-group-sm">
                            <input type="number" class="form-control text-center px-1" style="width: 50px;" value="{{ $kasMasuk->currentPage() }}" min="1" max="{{ $kasMasuk->lastPage() }}" onkeydown="handlePageJump(event, 'page_masuk')">
                            <span class="input-group-text bg-white text-secondary">of {{ $kasMasuk->lastPage() }}</span>
                        </div>
                        <a href="{{ $kasMasuk->appends(request()->query())->nextPageUrl() }}" class="btn btn-sm btn-outline-secondary p-0 px-2 {{ $kasMasuk->hasMorePages() ? '' : 'disabled' }}"><i class="bi bi-chevron-right"></i></a>
                    </div>
                </div>
            </div>
        </div>

        {{-- =========================================== --}}
        {{-- 2. TABEL KAS PENGELUARAN --}}
        {{-- =========================================== --}}
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex align-items-center flex-wrap">
                <h5 class="mb-0 table-title-label me-3">Tabel Kas Pengeluaran</h5>

                <form action="{{ route('laporan.kas') }}" method="GET" class="d-flex flex-wrap align-items-center gap-2">
                    {{-- Keep Masuk params hidden --}}
                    <input type="hidden" name="search_masuk" value="{{ request('search_masuk') }}">
                    <input type="hidden" name="start_masuk" value="{{ request('start_masuk') }}">
                    <input type="hidden" name="end_masuk" value="{{ request('end_masuk') }}">
                    <input type="hidden" name="page_masuk" value="{{ request('page_masuk') }}">

                    {{-- Search --}}
                    <div class="input-group w-auto me-3" style="max-width: 250px;">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                        <input type="text" name="search_keluar" class="form-control border-start-0" placeholder="Cari Keterangan..." value="{{ request('search_keluar') }}">
                    </div>

                    {{-- Date Range --}}
                    <div class="input-group date-input-group me-2">
                        <input type="date" name="start_keluar" id="start_keluar" class="form-control" value="{{ request('start_keluar') }}">
                    </div>
                    <div class="input-group date-input-group me-3">
                        <input type="date" name="end_keluar" id="end_keluar" class="form-control" value="{{ request('end_keluar') }}">
                    </div>

                    <button type="submit" class="btn btn-sm btn-secondary me-2"><i class="bi bi-filter"></i> Filter</button>

                    {{-- PRINT REPORT BUTTON (List View) --}}
                    <button type="submit" 
                            formaction="{{ route('laporan.kas.print') }}" 
                            formtarget="_blank" 
                            name="print_type" 
                            value="keluar" 
                            class="btn btn-sm btn-danger">
                        <i class="bi bi-printer"></i> Cetak Laporan
                    </button>
                </form>
            </div>
            
            <div class="card-body p-0">
                <div class="table-responsive table-container">
                    <table class="table table-bordered table-striped mb-0">
                        <thead>
                            <tr>
                                <th style="width: 20%;">Tanggal</th>
                                <th style="width: 60%;">Keterangan</th>
                                <th style="width: 20%;">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kasKeluar as $row)
                            <tr>
                                <td class="text-center">{{ \Carbon\Carbon::parse($row->tanggal)->format('d-m-Y') }}</td>
                                <td>{{ $row->keterangan }}</td>
                                <td class="text-end text-danger fw-bold">
                                    {{ $row->jumlah < 0 ? '' : '- ' }}Rp {{ number_format(abs($row->jumlah), 0, ',', '.') }}
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="text-center py-4 text-muted">Tidak ada data pengeluaran.</td></tr>
                            @endforelse

                            {{-- Filler Rows --}}
                            @php $remK = 6 - $kasKeluar->count(); @endphp
                            @if($remK > 0 && $kasKeluar->count() > 0)
                                @for($i=0; $i<$remK; $i++) <tr><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr> @endfor
                            @elseif($kasKeluar->count() == 0)
                                @for($i=0; $i<5; $i++) <tr><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr> @endfor
                            @endif
                        </tbody>
                    </table>
                </div>
                {{-- Pagination (Pengeluaran) --}}
                <div class="p-3 border-top d-flex justify-content-center align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ $kasKeluar->appends(request()->query())->previousPageUrl() }}" class="btn btn-sm btn-outline-secondary p-0 px-2 {{ $kasKeluar->onFirstPage() ? 'disabled' : '' }}"><i class="bi bi-chevron-left"></i></a>
                        <div class="input-group input-group-sm">
                            <input type="number" class="form-control text-center px-1" style="width: 50px;" value="{{ $kasKeluar->currentPage() }}" min="1" max="{{ $kasKeluar->lastPage() }}" onkeydown="handlePageJump(event, 'page_keluar')">
                            <span class="input-group-text bg-white text-secondary">of {{ $kasKeluar->lastPage() }}</span>
                        </div>
                        <a href="{{ $kasKeluar->appends(request()->query())->nextPageUrl() }}" class="btn btn-sm btn-outline-secondary p-0 px-2 {{ $kasKeluar->hasMorePages() ? '' : 'disabled' }}"><i class="bi bi-chevron-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    // Handle Page Jump Function
    function handlePageJump(event, paramName) {
        if (event.key === 'Enter') {
            event.preventDefault();
            const url = new URL(window.location.href);
            url.searchParams.set(paramName, event.target.value);
            window.location.href = url.toString();
        }
    }

    // Fungsi utama untuk mengatur batasan tanggal
    function setupDateValidation(startId, endId) {
        const startInput = document.getElementById(startId);
        const endInput = document.getElementById(endId);
        const today = new Date().toISOString().split('T')[0];

        // 1. Inisialisasi awal
        startInput.setAttribute('max', today);
        endInput.setAttribute('max', today);

        // Jika sudah ada nilai (misal setelah filter), set batasan min/max
        if (startInput.value) {
            endInput.setAttribute('min', startInput.value);
        }
        if (endInput.value) {
            startInput.setAttribute('max', endInput.value);
        }

        // 2. Event saat Start Date berubah
        startInput.addEventListener('change', function() {
            if (this.value) {
                // End date minimal harus sama dengan Start date
                endInput.setAttribute('min', this.value);
                
                // Jika nilai End date saat ini lebih kecil dari Start date yang baru dipilih, kosongkan End date
                if (endInput.value && endInput.value < this.value) {
                    endInput.value = '';
                }
            } else {
                endInput.removeAttribute('min');
            }
        });

        // 3. Event saat End Date berubah
        endInput.addEventListener('change', function() {
            if (this.value) {
                // Start date maksimal harus sama dengan End date (dan tidak boleh > today)
                startInput.setAttribute('max', this.value);

                // Jika nilai Start date saat ini lebih besar dari End date yang baru dipilih, kosongkan Start date
                if (startInput.value && startInput.value > this.value) {
                    startInput.value = '';
                }
            } else {
                // Jika end date dikosongkan, batas max start date kembali ke 'today'
                startInput.setAttribute('max', today);
            }
            
            // Validasi tambahan untuk 'today'
            if (this.value > today) {
                alert('Tidak dapat memilih tanggal lebih dari hari ini!');
                this.value = today;
            }
        });
    }

    // Jalankan saat DOM siap
    document.addEventListener('DOMContentLoaded', function() {
        setupDateValidation('start_masuk', 'end_masuk');
        setupDateValidation('start_keluar', 'end_keluar');
    });
</script>
@endsection