<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Kas {{ ucfirst($kas->jenis) }} - #{{ $kas->id }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 0; padding: 20px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h2, .header h4 { margin: 5px 0; }
        .voucher-title {
            text-align: center; border: 2px solid #000; padding: 8px;
            width: 250px; margin: 0 auto 20px auto;
            font-weight: bold; font-size: 16px; text-transform: uppercase;
        }
        .meta-info { margin-bottom: 15px; width: 100%; border-collapse: collapse; }
        .meta-info td { padding: 5px; vertical-align: top; }
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 20px; margin-top: 10px; }
        table.data th, table.data td { border: 1px solid #000; padding: 10px; }
        table.data th { background-color: #f0f0f0; text-align: center; }
        .text-right { text-align: right !important; }
        .fw-bold { font-weight: bold; }
        .signatures { width: 100%; margin-top: 50px; display: flex; justify-content: space-between; }
        .sig-box { text-align: center; width: 30%; }
        .sig-line { margin-top: 60px; border-top: 1px solid #000; width: 80%; margin-left: auto; margin-right: auto; }
        @media print { .no-print { display: none !important; } @page { size: A5 landscape; margin: 10mm; } }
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
    </div>
    <hr style="border: 1px solid #000; margin-bottom: 20px;">
    <div class="voucher-title">BUKTI KAS {{ $kas->jenis == 'masuk' ? 'MASUK' : 'KELUAR' }}</div>
    <table class="meta-info">
        <tr>
            <td width="15%"><strong>No. ID</strong></td><td width="35%">: #{{ $kas->id }}</td>
            <td width="15%"><strong>Tanggal</strong></td><td width="35%">: {{ \Carbon\Carbon::parse($kas->tanggal)->format('d-m-Y') }}</td>
        </tr>
    </table>
    <table class="data">
        <thead><tr><th width="70%">Keterangan Transaksi</th><th width="30%">Jumlah (Rp)</th></tr></thead>
        <tbody>
            <tr>
                <td style="height: 60px; vertical-align: top;">{{ $kas->keterangan }}</td>
                <td class="text-right fw-bold" style="vertical-align: top; font-size: 14px;">Rp {{ number_format(abs($kas->jumlah), 0, ',', '.') }}</td>
            </tr>
            <tr style="background-color: #f9f9f9;"><td class="text-right"><strong>Total</strong></td><td class="text-right fw-bold">Rp {{ number_format(abs($kas->jumlah), 0, ',', '.') }}</td></tr>
        </tbody>
    </table>
    <div class="signatures">
        <div class="sig-box"><p>Disetujui Oleh,</p><div class="sig-line"></div><p>Pemilik / Manager</p></div>
        <div class="sig-box"><p>{{ $kas->jenis == 'masuk' ? 'Diterima Oleh,' : 'Dibayar Oleh,' }}</p><div class="sig-line"></div><p>Admin / Kasir</p></div>
    </div>
</body>
</html>