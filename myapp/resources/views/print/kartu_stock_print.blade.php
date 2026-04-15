<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kartu Stok - {{ $barang->nama_barang }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 0; padding: 20px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h2, .header h4 { margin: 5px 0; }
        .meta-info { margin-bottom: 15px; width: 100%; border-collapse: collapse; }
        .meta-info td { padding: 3px; }
        
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table.data th, table.data td { border: 1px solid #000; padding: 5px; text-align: center; }
        table.data th { background-color: #f0f0f0; }
        
        .text-left { text-align: left !important; }
        .text-right { text-align: right !important; }
        
        .signatures { width: 100%; margin-top: 50px; display: flex; justify-content: space-between; }
        .sig-box { text-align: center; width: 30%; }
        .sig-line { margin-top: 60px; border-top: 1px solid #000; width: 80%; margin-left: auto; margin-right: auto; }

        /* Styles copied from Nota Pembelian for consistency */
        .btn-print { padding: 8px 16px; background: #28a745; color: white; border: none; cursor: pointer; border-radius: 4px; }
        .btn-close { padding: 8px 16px; background: #6c757d; color: white; border: none; cursor: pointer; border-radius: 4px; margin-left: 5px; }

        /* Print Settings */
        @media print {
            @page { size: A4; margin: 10mm; }
            .no-print { display: none !important; }
        }

        table.data {
            page-break-inside: auto;
        }
        table.data tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }
        table.data thead {
            display: table-header-group;
        }
    </style>
</head>
<body onload="window.print()">

    {{-- UPDATE: Mengubah tombol kembali menjadi tombol Cetak & Tutup --}}
    <div class="no-print" style="margin-bottom: 20px; text-align: right;">
        <button onclick="window.print()" class="btn-print">🖨️ Cetak</button>
        <button onclick="window.close()" class="btn-close">❌ Tutup</button>
    </div>

    <div class="header">
        <h2>LAPORAN KARTU STOK</h2>
        <h4>Sumber Rejeki</h4>
        <small>Jl. Raya Prambon No.18, Sidoarjo, 083831122622</small>
    </div>

    <hr style="border: 1px solid #000; margin-bottom: 20px;">

    <table class="meta-info">
        <tr>
            <td width="150"><strong>Nama Barang</strong></td>
            <td>: {{ $barang->nama_barang }}</td>
            <td width="150"><strong>Kode Barang</strong></td>
            <td>: {{ $barang->kode_barang ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>Periode</strong></td>
            <td>: 
                @if($request->start_date && $request->end_date)
                    {{ \Carbon\Carbon::parse($request->start_date)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($request->end_date)->format('d/m/Y') }}
                @else
                    Semua Data
                @endif
            </td>
            <td><strong>Dicetak Oleh</strong></td>
            <td>: {{ Auth::user()->name ?? 'Admin' }}</td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="12%">Tanggal</th>
                <th width="15%">No Referensi</th>
                <th width="20%">Keterangan</th>
                <th width="10%">Masuk</th>
                <th width="10%">Keluar</th>
                <th width="10%">Sisa Stok</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @forelse($kartuStok as $row)
                <tr>
                    <td>{{ $no++ }}</td>
                    <td>{{ \Carbon\Carbon::parse($row->tanggal)->format('d-m-Y') }}</td>
                    <td>{{ $row->no_referensi }}</td>
                    <td class="text-left">
                        {{-- LOGIKA LABEL --}}
                        @if($row->jenis_transaksi == 'masuk') Pembelian
                        @elseif($row->jenis_transaksi == 'keluar') Penjualan
                        @elseif($row->jenis_transaksi == 'retur_beli') Retur Pembelian
                        @elseif($row->jenis_transaksi == 'retur_jual') Retur Penjualan
                        @elseif($row->jenis_transaksi == 'pemusnahan') Pemusnahan Barang
                        @elseif($row->jenis_transaksi == 'manual') Penyesuaian Stok
                        @elseif($row->jenis_transaksi == 'adjustment') Stock Opname
                        @else {{ ucfirst(str_replace('_', ' ', $row->jenis_transaksi)) }}
                        @endif
                    </td>
                    <td class="text-right">{{ $row->masuk > 0 ? number_format($row->masuk) : '-' }}</td>
                    <td class="text-right">{{ $row->keluar > 0 ? number_format($row->keluar) : '-' }}</td>
                    <td class="text-right"><strong>{{ number_format($row->stok_akhir) }}</strong></td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Tidak ada data transaksi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="signatures">
        <div class="sig-box">
            <p>Disiapkan Oleh,</p>
            <div class="sig-line"></div>
            <p></p>
        </div>
        <div class="sig-box">
            <p>Diperiksa Oleh,</p>
            <div class="sig-line"></div>
            <p>Supervisor / Manajer</p>
        </div>
    </div>

</body>
</html>