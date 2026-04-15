<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kas {{ ucfirst($type) }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 0; padding: 10px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h2, .header h4 { margin: 5px 0; text-transform: uppercase; }
        .header small { font-size: 11px; font-weight: normal; }
        
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table.data th, table.data td { border: 1px solid #000; padding: 6px; }
        table.data th { background-color: #f0f0f0; text-align: center; font-weight: bold; }
        
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .fw-bold { font-weight: bold; }
        
        .signatures { width: 100%; margin-top: 40px; display: flex; justify-content: space-between; page-break-inside: avoid; }
        .sig-box { text-align: center; width: 30%; }
        .sig-line { margin-top: 60px; border-top: 1px solid #000; width: 80%; margin-left: auto; margin-right: auto; }

        @media print {
            .no-print { display: none !important; }
            @page { size: A4; margin: 15mm; }
        }
        
        .btn-print { padding: 8px 16px; background: #28a745; color: white; border: none; cursor: pointer; border-radius: 4px; }
        .btn-close { padding: 8px 16px; background: #6c757d; color: white; border: none; cursor: pointer; border-radius: 4px; margin-left: 5px; }
    </style>
</head>
<body onload="window.print()">

    <div class="no-print" style="margin-bottom: 20px; text-align: right;">
        <button onclick="window.print()" class="btn-print">🖨️ Cetak</button>
        <button onclick="window.close()" class="btn-close">❌ Tutup</button>
    </div>

    <div class="header">
        <h2>SUMBER REJEKI</h2>
        <small>Jl. Raya Prambon No.18, Sidoarjo, 083831122622</small>
        <h4>LAPORAN KAS {{ strtoupper($type) }}</h4>
        <small>Periode: {{ \Carbon\Carbon::parse($startDate)->format('d-m-Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d-m-Y') }}</small>
    </div>

    <table class="data">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Tanggal</th>
                <th width="60%">Keterangan</th>
                <th width="20%">Jumlah (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @php $grandTotal = 0; @endphp
            @forelse($data as $index => $row)
                @php $grandTotal += abs($row->jumlah); @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($row->tanggal)->format('d-m-Y') }}</td>
                    <td>{{ $row->keterangan }}</td>
                    <td class="text-right">{{ number_format(abs($row->jumlah), 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Tidak ada data transaksi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr style="background-color: #f9f9f9;">
                <td colspan="3" class="text-right fw-bold">TOTAL {{ strtoupper($type) }}</td>
                <td class="text-right fw-bold">Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="signatures">
        <div class="sig-box">
            <p>Mengetahui,</p>
            <div class="sig-line"></div>
            <p>Pemilik</p>
        </div>
        <div class="sig-box">
            <p>Dibuat Oleh,</p>
            <div class="sig-line"></div>
            <p>Admin / Kasir</p>
        </div>
    </div>

</body>
</html>