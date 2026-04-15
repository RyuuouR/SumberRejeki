@extends('layouts.app')

@section('styles')
<style>
    .saldo-box {
        background-color: #92c376; 
        color: white;
        border: 1px solid #4b7a3a;
        padding: 20px;
        font-size: 1.8rem;
        font-weight: bold;
        text-align: center;
        margin-bottom: 30px;
        border-radius: 0.5rem;
    }

    .shortcut-card {
        border: 1px solid #dee2e6;
        padding: 20px;
        text-align: center;
        color: black;
        text-decoration: none;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        background-color: white;
        height: 120px; 
        border-radius: 0.5rem;
        transition: 0.2s;
    }
    .shortcut-card:hover {
        background-color: #f8f9fa;
        transform: translateY(-2px);
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    .shortcut-icon {
        font-size: 2.5rem;
        margin-bottom: 10px;
        color: #333;
    }
    .shortcut-label {
        font-size: 1rem;
        font-weight: 600;
    }

    .chart-wrapper {
        border: 1px solid #dee2e6;
        padding: 20px;
        background-color: white;
        border-radius: 0.5rem;
        /* Overflow hidden to keep the negative margin contained */
        overflow: hidden; 
    }
</style>
@endsection

@section('content')
    <div class="container-fluid">
        <h4 class="text-center mb-4 fw-bold">Dompet Toko</h4>

        {{-- 1. SALDO BOX --}}
        <div class="saldo-box shadow-sm">
            Saldo Dompet Saat Ini: Rp {{ number_format($saldoSaatIni, 0, ',', '.') }}
        </div>

        <div class="row g-4">
            {{-- 2. SHORTCUTS (Left Side) - Updated to Laporan --}}
            <div class="col-md-5">
                <h5 class="fw-bold mb-3">Laporan Shortcut</h5>
                <div class="row g-3">
                    {{-- Laporan Pembelian --}}
                    <div class="col-6">
                        <a href="{{ route('laporan.pembelian') }}" class="shortcut-card shadow-sm">
                            <i class="bi bi-file-earmark-text-fill shortcut-icon text-primary"></i>
                            <div class="shortcut-label">Laporan Pembelian</div>
                        </a>
                    </div>
                    {{-- Laporan Penjualan --}}
                    <div class="col-6">
                        <a href="{{ route('laporan.penjualan') }}" class="shortcut-card shadow-sm">
                            <i class="bi bi-file-earmark-bar-graph-fill shortcut-icon text-success"></i>
                            <div class="shortcut-label">Laporan Penjualan</div>
                        </a>
                    </div>
                    {{-- Laporan Kas --}}
                    <div class="col-6">
                        <a href="{{ route('laporan.kas') }}" class="shortcut-card shadow-sm">
                            <i class="bi bi-wallet2 shortcut-icon text-warning"></i>
                            <div class="shortcut-label">Laporan Kas</div>
                        </a>
                    </div>
                    {{-- Mutasi Keuangan --}}
                    <div class="col-6">
                        <a href="{{ route('mutasi.keuangan') }}" class="shortcut-card shadow-sm">
                            <i class="bi bi-arrow-left-right shortcut-icon text-info"></i>
                            <div class="shortcut-label">Mutasi Keuangan</div>
                        </a>
                    </div>
                </div>
            </div>

            {{-- 3. CHART (Right Side) --}}
            <div class="col-md-7">
                {{-- Title aligned left --}}
                <h5 class="fw-bold mb-3 ps-1">Arus Pengeluaran dan Pemasukan Tiap Bulan</h5>
                <div class="chart-wrapper shadow-sm">
                    {{-- ⭐ FIX: Negative margin pulls the chart left to align Y-axis with title --}}
                    <div style="position: relative; height: 350px; width: 100%; margin-left: -10px;">
                        <canvas id="financeChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- HIDDEN DATA FOR JS --}}
    <div id="chart-data" 
         data-labels="{{ json_encode($labels) }}" 
         data-pemasukan="{{ json_encode($dataPemasukan) }}"
         data-pengeluaran="{{ json_encode($dataPengeluaran) }}"
         style="display: none;">
    </div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    window.myFinanceChart = null;

    document.addEventListener("DOMContentLoaded", function() {
        const canvas = document.getElementById('financeChart');
        const ctx = canvas.getContext('2d');
        
        if (window.myFinanceChart instanceof Chart) {
            window.myFinanceChart.destroy();
        }
        
        const dataDiv = document.getElementById('chart-data');
        const labels = JSON.parse(dataDiv.getAttribute('data-labels'));
        const incomeData = JSON.parse(dataDiv.getAttribute('data-pemasukan')).map(x => parseFloat(x));
        const expenseData = JSON.parse(dataDiv.getAttribute('data-pengeluaran')).map(x => parseFloat(x));

        window.myFinanceChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Pemasukan',
                        data: incomeData,
                        backgroundColor: '#d9d9d9', 
                        borderColor: '#333',
                        borderWidth: 1,
                        borderRadius: 3,
                        barPercentage: 0.7,
                        categoryPercentage: 0.8
                    },
                    {
                        label: 'Pengeluaran',
                        data: expenseData,
                        backgroundColor: '#8c8c8c', 
                        borderColor: '#333',
                        borderWidth: 1,
                        borderRadius: 3,
                        barPercentage: 0.7,
                        categoryPercentage: 0.8
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: {
                    padding: {
                        left: 0, 
                        right: 10, // Add space on right for rotated labels
                        top: 0,
                        bottom: 0
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { 
                            display: true, 
                            borderDash: [5, 5], 
                            color: '#e0e0e0'
                        },
                        ticks: {
                            callback: function(value) {
                                if (value >= 1000000) return (value / 1000000) + ' Jt';
                                if (value >= 1000) return (value / 1000) + ' Rb';
                                return value;
                            },
                            font: { size: 11 }
                        }
                    },
                    x: {
                        grid: { display: false },
                        // ⭐ FIX: Rotate labels to align "more to the right" visually
                        ticks: {
                            autoSkip: false,
                            maxRotation: 45,
                            minRotation: 45
                        }
                    }
                },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 20,
                            font: { size: 12, weight: 'bold' }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) { label += ': '; }
                                if (context.parsed.y !== null) {
                                    label += 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                                }
                                return label;
                            }
                        }
                    }
                }
            }
        });
    });
</script>
@endsection