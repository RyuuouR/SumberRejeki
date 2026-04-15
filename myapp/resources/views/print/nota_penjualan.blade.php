<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Penjualan {{ $nota->no_nota }}</title>
    <style>
        /* LANDSCAPE 4x6 (15cm x 10cm) */
        @page { 
            size: 6in 4in; 
            margin: 5mm; 
        }

        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 8pt;
            color: #000;
            padding: 0;
            margin: 0;
        }

        .text-center { text-align: center; }
        .text-end { text-align: right; }
        .fw-bold { font-weight: bold; }
        
        /* --- ORIGINAL DESIGN HEADER --- */
        .header-section { 
            border-bottom: 2px double #000; 
            margin-bottom: 5px; 
            padding-bottom: 3px; 
            width: 100%; 
        }
        .company-info h2 { margin: 0; font-size: 14pt; font-weight: bold; } 
        .company-info p { margin: 0; font-size: 8pt; }

        /* Customer Info Section (Separate, like original) */
        .customer-section {
            width: 100%;
            margin-bottom: 5px;
            font-size: 8pt;
        }

        /* --- TABLE STYLE --- */
        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 5px; }
        .items-table thead { display: table-header-group; }
        .items-table th { 
            border-top: 1px dashed #000; 
            border-bottom: 1px dashed #000; 
            padding: 2px; 
            font-size: 8pt; 
        }
        .items-table td { 
            padding: 2px; 
            vertical-align: top; 
            font-size: 8pt;
        }
        /* Prevent row content from breaking */
        .items-table tr { page-break-inside: avoid; }

        /* --- FOOTER & SIGNATURE --- */
        .footer-wrapper { 
            page-break-inside: avoid; 
            width: 100%; 
            margin-top: 5px; 
        }

        .terbilang-box { 
            border: 1px solid #000; 
            padding: 3px; 
            font-style: italic; 
            background-color: #f8f8f8; 
            font-size: 7pt; 
            margin-bottom: 5px;
            -webkit-print-color-adjust: exact; 
        }

        .summary-table { width: 100%; }
        .summary-table td { font-size: 8pt; padding: 1px; }

        .signature-section { 
            display: flex; 
            justify-content: space-between; 
            padding: 0 30px; 
            margin-top: 5px;
        }
        .sign-box { text-align: center; width: 30%; font-size: 8pt; }
        .sign-line { margin-top: 35px; border-bottom: 1px solid #000; }
        
        .print-timestamp { font-size: 6pt; font-style: italic; text-align: right; margin-top: 5px; color: #555; }

        @media print { .no-print { display: none !important; } }
        
        .btn-print { padding: 5px 10px; background: #28a745; color: white; border: none; cursor: pointer; border-radius: 4px; font-size: 11px; }
        .btn-close { padding: 5px 10px; background: #6c757d; color: white; border: none; cursor: pointer; border-radius: 4px; margin-left: 5px; font-size: 11px; }
    </style>
</head>
<body onload="window.print()">

    <div class="no-print" style="margin-bottom: 5px; text-align: right;">
        <button onclick="window.print()" class="btn-print">🖨️ Cetak</button>
        <button onclick="window.close()" class="btn-close">❌ Tutup</button>
    </div>

    <!-- ORIGINAL HEADER LAYOUT (2 Columns) -->
    <table class="header-section">
        <tr>
            <td width="60%" class="company-info">
                <h2 style="text-transform: uppercase;">SUMBER REJEKI</h2>
                <p>Jl. Raya Prambon No.18</p>
                <p>WA: 083831122622</p>
            </td>
            <td width="40%" valign="bottom">
                <h2 class="text-end" style="margin:0 0 2px 0; font-size: 12pt;">NOTA PENJUALAN</h2>
                <table align="right" style="font-size: 8pt;">
                    <tr><td class="text-end">No Nota :</td><td class="fw-bold" style="padding-left: 5px;">{{ $nota->no_nota }}</td></tr>
                    <tr><td class="text-end">Tanggal :</td><td style="padding-left: 5px;">{{ date('d-m-Y', strtotime($nota->tanggal)) }}</td></tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- SEPARATE CUSTOMER INFO (Like Original) -->
    <table class="customer-section">
        <tr>
            <td width="15%">Pelanggan</td>
            <td width="2%">:</td>
            <td class="fw-bold">{{ $nota->nama_pelanggan }}</td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td>:</td>
            <td>{{ $nota->alamat_pelanggan ?? '-' }}</td>
        </tr>
    </table>

    <!-- TABLE -->
    <table class="items-table">
        <thead>
            <tr>
                <th width="5%" class="text-center">No</th>
                <th class="text-left">Nama Barang</th>
                <th width="10%" class="text-center">Jml</th>
                <th width="20%" class="text-end">Harga</th>
                <th width="20%" class="text-end">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($details as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $item->nama_barang }}</td>
                <td class="text-center">{{ $item->jumlah }}</td>
                <td class="text-end">{{ number_format($item->harga_jual ?? $item->harga, 0, ',', '.') }}</td>
                <td class="text-end">{{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- FOOTER -->
    <div class="footer-wrapper">
        <table class="summary-table">
            <tr>
                <td width="60%" valign="top" style="padding-right: 10px;">
                    <div class="terbilang-box">
                        <strong>Terbilang:</strong><br>
                        # {{ ucwords($terbilang) }} Rupiah #
                    </div>
                    @if(isset($nota->pembayaran))
                    <div style="font-size: 7pt; margin-top: 2px;">
                        <strong>Pembayaran:</strong> {{ ucfirst($nota->pembayaran) }}
                    </div>
                    @endif
                </td>
                
                <td width="40%" valign="top">
                    <table style="width: 100%;">
                        <tr>
                            <td class="text-end">Subtotal :</td>
                            <td class="text-end fw-bold">{{ number_format($nota->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @if(isset($nota->diskon) && $nota->diskon > 0)
                        <tr>
                            <td class="text-end">Diskon :</td>
                            <td class="text-end">- {{ number_format($nota->diskon, 0, ',', '.') }}</td>
                        </tr>
                        @endif
                        @if(isset($nota->ongkir) && $nota->ongkir > 0)
                        <tr>
                            <td class="text-end">Ongkir :</td>
                            <td class="text-end">{{ number_format($nota->ongkir, 0, ',', '.') }}</td>
                        </tr>
                        @endif
                        <tr>
                            <td class="text-end" style="border-top: 1px dashed #000; padding-top: 3px;"><strong>Grand Total :</strong></td>
                            <td class="text-end" style="border-top: 1px dashed #000; padding-top: 3px;">
                                <strong>Rp. {{ number_format($nota->grand_total, 0, ',', '.') }}</strong>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <div class="signature-section">
            <div class="sign-box">
                <div>Penerima</div>
                <div class="sign-line"></div>
                <div>(Pelanggan)</div>
            </div>
            <div class="sign-box">
                <div>Hormat Kami</div>
                <div class="sign-line"></div>
                <div>(Admin)</div>
            </div>
        </div>

        <div class="print-timestamp">
            Dicetak pada: {{ date('d-m-Y H:i:s') }}
        </div>
    </div>
</body>
</html>