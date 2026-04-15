@extends('layouts.app')

@section('styles')
<style>
    .table thead th {
        position: sticky; top: 0; background-color: #ffffff; z-index: 10; vertical-align: middle;
        text-align: center;
        border-bottom: 2px solid #dee2e6;
    }
    .table tbody td { background-color: #ffffff; vertical-align: middle; }
    
    .table-title-label {
        border: 1px solid #dee2e6; padding: 0.375rem 0.75rem;
        border-radius: 0.25rem; display: inline-block; background-color: #f8f9fa;
        font-weight: 600;
    }
    
    /* Styles for Mutasi Table */
    .mutasi-table .category-row td { background-color: #e9ecef; font-weight: bold; color: #495057; }
    .mutasi-table .summary-row td { font-weight: bold; background-color: #f8f9fa; border-top: 2px solid #dee2e6; }
    .mutasi-table .sub-item-row td:first-child { text-align: center; color: #6c757d; }
    .mutasi-table .sub-item-row td:nth-child(2) { padding-left: 2.5rem; }
    
    /* Colors & Highlights */
    .text-success { color: #198754 !important; }
    .text-danger { color: #dc3545 !important; }
    .text-primary { color: #0d6efd !important; }
    .bg-final { background-color: #cfe2ff !important; }
</style>
@endsection

@section('content')
    <div class="container-fluid">
        <h4 class="text-center mb-4 fw-bold text-primary">Laporan Mutasi Keuangan Toko</h4>
        
        {{-- FILTER FORM --}}
        <form action="{{ route('mutasi.keuangan') }}" method="GET" class="row align-items-center justify-content-between mb-4">
            <div class="col-auto">
                <span class="table-title-label">
                    <i class="bi bi-calendar-check me-2"></i>Periode Laporan
                </span>
            </div>
            
            <div class="col-auto d-flex bg-white p-2 rounded shadow-sm border">
                <select name="month" class="form-select me-2 border-0" style="width: 140px; font-weight: 500;">
                    @php
                        $indonesianMonths = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                    @endphp
                    @for($m=1; $m<=12; $m++)
                        <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>
                            {{ $indonesianMonths[$m] }}
                        </option>
                    @endfor
                </select>
                <select name="year" class="form-select me-2 border-0" style="width: 90px; font-weight: 500;">
                    @for($y=date('Y'); $y>=2020; $y--)
                        <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>
                            {{ $y }}
                        </option>
                    @endfor
                </select>
                <button type="submit" class="btn btn-primary btn-sm px-3 rounded-pill">Lihat Data</button>
            </div>
        </form>
        
        {{-- TABLE --}}
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card shadow-lg border-0">
                    <div class="card-header bg-primary text-white py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="mb-0"><i class="bi bi-wallet2 me-2"></i>Rincian Keuangan</h6>
                            <small>Periode: {{ $indonesianMonths[(int)$bulan] }} {{ $tahun }}</small>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 mutasi-table">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">Kode</th>     
                                        <th style="width: 60%; text-align: left; padding-left: 2rem;">Keterangan</th>         
                                        <th style="width: 35%;">Nominal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- A. SALDO AWAL --}}
                                    <tr class="category-row">
                                        <td class="text-center">A</td>
                                        <td>SALDO AWAL (Bulan Lalu)</td>
                                        <td class="text-end text-primary" style="font-size: 1.1em;">Rp {{ number_format($saldoAwal, 0, ',', '.') }}</td>
                                    </tr>

                                    {{-- B. PEMASUKAN --}}
                                    <tr class="category-row">
                                        <td class="text-center">B</td>
                                        <td>PEMASUKAN (IN)</td>
                                        <td></td>
                                    </tr>
                                    <tr class="sub-item-row">
                                        <td>1</td>
                                        <td>Penjualan Barang</td>
                                        <td class="text-end text-success">+ Rp {{ number_format($b1_penjualan, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr class="sub-item-row">
                                        <td>2</td>
                                        <td>Refund Retur Pembelian</td>
                                        <td class="text-end text-success">+ Rp {{ number_format($b2_retur_beli, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr class="sub-item-row">
                                        <td>3</td>
                                        <td>Pemasukan Lainnya (Injeksi Modal/Kas)</td>
                                        <td class="text-end text-success">+ Rp {{ number_format($b3_kas_lain, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr class="summary-row">
                                        <td></td>
                                        <td class="text-end text-muted">Total Pemasukan</td>
                                        <td class="text-end fw-bold text-success">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</td>
                                    </tr>

                                    {{-- C. PENGELUARAN --}}
                                    <tr class="category-row">
                                        <td class="text-center">C</td>
                                        <td>PENGELUARAN (OUT)</td>
                                        <td></td>
                                    </tr>
                                    <tr class="sub-item-row">
                                        <td>1</td>
                                        <td>Pembelian Stok Barang</td>
                                        <td class="text-end text-danger">- Rp {{ number_format($c1_pembelian, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr class="sub-item-row">
                                        <td>2</td>
                                        <td>Refund Retur Penjualan</td>
                                        <td class="text-end text-danger">- Rp {{ number_format($c2_retur_jual, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr class="sub-item-row">
                                        <td>3</td>
                                        <td>Pengeluaran Lainnya (Kas/Pemusnahan)</td> {{-- LABEL DIUBAH DISINI --}}
                                        <td class="text-end text-danger">- Rp {{ number_format($c3_kas_lain, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr class="summary-row">
                                        <td></td>
                                        <td class="text-end text-muted">Total Pengeluaran</td>
                                        <td class="text-end fw-bold text-danger">(Rp {{ number_format($totalPengeluaran, 0, ',', '.') }})</td>
                                    </tr>
                                    
                                    {{-- D. HASIL USAHA --}}
                                    <tr class="category-row">
                                        <td class="text-center">D</td>
                                        <td>Arus Kas Bersih (B - C)</td>
                                        <td class="text-end fw-bold {{ $hasilUsaha >= 0 ? 'text-success' : 'text-danger' }}">
                                            {{ $hasilUsaha >= 0 ? '+' : '-' }} Rp {{ number_format(abs($hasilUsaha), 0, ',', '.') }}
                                        </td>
                                    </tr>

                                    {{-- E. SALDO AKHIR --}}
                                    <tr class="category-row bg-final">
                                        <td class="text-center">E</td>
                                        <td>SALDO AKHIR (Sesuai Dompet Toko)</td>
                                        <td class="text-end fw-bold text-dark" style="font-size: 1.25em;">Rp {{ number_format($saldoAkhir, 0, ',', '.') }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="d-flex justify-content-center mt-4">
            <a href="{{ route('mutasi.print', ['month' => $bulan, 'year' => $tahun]) }}" target="_blank" class="btn btn-outline-primary px-4">
                <i class="bi bi-printer me-2"></i>Cetak Laporan
            </a>
        </div>
    </div>
@endsection