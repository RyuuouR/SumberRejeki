<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Arus Kas - {{ $bulan }}/{{ $tahun }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 0; padding: 20px; }
        
        .header { text-align: center; margin-bottom: 20px; }
        .header h2, .header h4 { margin: 5px 0; }
        
        .meta-info { margin-bottom: 15px; width: 100%; border-collapse: collapse; }
        .meta-info td { padding: 3px; }

        table.data { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table.data th, table.data td { border: 1px solid #000; padding: 6px 10px; }
        
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .fw-bold { font-weight: bold; }
        .pl-4 { padding-left: 25px !important; }
        
        .bg-gray { background-color: #f0f0f0; }
        .bg-dark { background-color: #ddd; }
        
        .signatures { width: 100%; margin-top: 50px; display: flex; justify-content: space-between; }
        .sig-box { text-align: center; width: 30%; }
        .sig-line { margin-top: 60px; border-top: 1px solid #000; width: 80%; margin-left: auto; margin-right: auto; }

        @media print {
            @page { size: A4; margin: 10mm; }
            .no-print { display: none; }
            body { -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="no-print" style="margin-bottom: 20px;">
        <button onclick="window.close()" style="padding: 8px 15px; cursor: pointer; border: 1px solid #ccc; background: #fff;">&times; Tutup</button>
        <button onclick="window.print()" style="padding: 8px 15px; cursor: pointer; border: 1px solid #007bff; background: #007bff; color: white;">Cetak</button>
    </div>

    <div class="header">
        <h2>LAPORAN ARUS KAS & MUTASI</h2>
        <h4>Sumber Rejeki</h4>
        <small>Jl. Raya Prambon No.18, Sidoarjo, 083831122622</small>
    </div>

    <hr style="border: 1px solid #000; margin-bottom: 20px;">

    @php
        $indonesianMonths = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $namaBulan = $indonesianMonths[(int)$bulan] ?? '-';
    @endphp

    <table class="meta-info">
        <tr>
            <td width="150"><strong>Periode Laporan</strong></td>
            <td>: {{ $namaBulan }} {{ $tahun }}</td>
            <td width="150" class="text-right"><strong>Tanggal Cetak</strong></td>
            <td width="150" class="text-right">: {{ date('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <td><strong>Dicetak Oleh</strong></td>
            <td>: {{ Auth::user()->name ?? 'Admin' }}</td>
            <td></td>
            <td></td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr class="bg-gray">
                <th width="10%" class="text-center">Kode</th>     
                <th width="60%" class="text-left">Keterangan Transaksi</th>         
                <th width="30%" class="text-right">Nominal (Rp)</th>
            </tr>
        </thead>
        <tbody>
            {{-- A. SALDO AWAL --}}
            <tr class="bg-gray fw-bold">
                <td class="text-center">A</td>
                <td>SALDO AWAL (Awal Bulan)</td>
                <td class="text-right">{{ number_format($saldoAwal, 0, ',', '.') }}</td>
            </tr>

            {{-- B. PEMASUKAN --}}
            <tr>
                <td class="text-center fw-bold">B</td>
                <td class="fw-bold">PEMASUKAN (IN)</td>
                <td></td>
            </tr>
            <tr>
                <td class="text-center">1</td>
                <td class="pl-4">Penjualan Barang</td>
                <td class="text-right">{{ number_format($b1_penjualan, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="text-center">2</td>
                <td class="pl-4">Refund Retur Pembelian</td>
                <td class="text-right">{{ number_format($b2_retur_beli, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="text-center">3</td>
                <td class="pl-4">Pemasukan Lainnya (Injeksi Modal/Kas)</td>
                <td class="text-right">{{ number_format($b3_kas_lain, 0, ',', '.') }}</td>
            </tr>
            <tr class="bg-gray fw-bold">
                <td></td>
                <td class="text-right">Total Pemasukan</td>
                <td class="text-right">{{ number_format($totalPemasukan, 0, ',', '.') }}</td>
            </tr>

            {{-- C. PENGELUARAN --}}
            <tr>
                <td class="text-center fw-bold">C</td>
                <td class="fw-bold">PENGELUARAN (OUT)</td>
                <td></td>
            </tr>
            <tr>
                <td class="text-center">1</td>
                <td class="pl-4">Pembelian Stok Barang</td>
                <td class="text-right">{{ number_format($c1_pembelian, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="text-center">2</td>
                <td class="pl-4">Refund Retur Penjualan</td>
                <td class="text-right">{{ number_format($c2_retur_jual, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="text-center">3</td>
                <td class="pl-4">Pengeluaran Lainnya (Kas/Pemusnahan)</td> {{-- LABEL DIUBAH DISINI --}}
                <td class="text-right">{{ number_format($c3_kas_lain, 0, ',', '.') }}</td>
            </tr>
            <tr class="bg-gray fw-bold">
                <td></td>
                <td class="text-right">Total Pengeluaran</td>
                <td class="text-right">({{ number_format($totalPengeluaran, 0, ',', '.') }})</td>
            </tr>
            
            {{-- D. HASIL USAHA --}}
            <tr class="fw-bold">
                <td class="text-center">D</td>
                <td>Arus Kas Bersih (B - C)</td>
                <td class="text-right">
                    {{ $hasilUsaha >= 0 ? '+' : '' }} {{ number_format($hasilUsaha, 0, ',', '.') }}
                </td>
            </tr>

            {{-- E. SALDO AKHIR --}}
            <tr class="bg-dark fw-bold">
                <td class="text-center">E</td>
                <td>SALDO AKHIR</td>
                <td class="text-right">Rp {{ number_format($saldoAkhir, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="signatures">
        <div class="sig-box">
            <p>Dibuat Oleh,</p>
            <div class="sig-line"></div>
            <p>Admin Keuangan</p>
        </div>
        <div class="sig-box">
            <p>Diketahui Oleh,</p>
            <div class="sig-line"></div>
            <p>Pemilik Toko</p>
        </div>
    </div>

</body>
</html>