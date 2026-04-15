<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota Retur Penjualan - {{ $header->no_retur }}</title>
    <style>
        /* LANDSCAPE 4x6 (15cm x 10cm) - Same as nota_pembelian */
        @page { 
            size: 6in 4in; 
            margin: 5mm; 
        }

        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 8pt; /* Small font to fit height */
            color: #000;
            padding: 0;
            margin: 0;
        }

        .text-center { text-align: center; }
        .text-end { text-align: right; }
        .text-left { text-align: left; }
        .fw-bold { font-weight: bold; }
        
        /* --- HEADER DESIGN --- */
        .header-section { 
            border-bottom: 2px double #000; 
            margin-bottom: 5px; 
            padding-bottom: 3px; 
            width: 100%; 
        }
        .company-info h2 { margin: 0; font-size: 14pt; font-weight: bold; } 
        .company-info p { margin: 0; font-size: 8pt; }

        /* Info Section (Separate row) */
        .info-section {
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
            text-align: left;
        }
        .items-table td { 
            padding: 2px; 
            vertical-align: top; 
            font-size: 8pt;
        }
        
        /* Prevent page break inside rows */
        .items-table tr { page-break-inside: avoid; }

        /* --- FOOTER --- */
        .footer-wrapper { 
            page-break-inside: avoid; 
            width: 100%; 
            margin-top: 5px; 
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
    </style>
</head>
<body onload="window.print()">

    <!-- HEADER (Company Left, Nota Right) -->
    <table class="header-section">
        <tr>
            <td width="60%" class="company-info">
                <h2 style="text-transform: uppercase;">SUMBER REJEKI</h2>
                <p>Jl. Raya Prambon No.18</p>
                <p>WA: 083831122622</p>
            </td>
            <td width="40%" valign="bottom">
                <h2 class="text-end" style="margin:0 0 2px 0; font-size: 12pt;">RETUR PENJUALAN</h2>
                <table align="right" style="font-size: 8pt;">
                    <tr><td class="text-end">No Retur :</td><td class="fw-bold" style="padding-left: 5px;">{{ $header->no_retur }}</td></tr>
                    <tr><td class="text-end">Tanggal :</td><td style="padding-left: 5px;">{{ \Carbon\Carbon::parse($header->tanggal)->format('d-m-Y') }}</td></tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- CUSTOMER INFO -->
    <table class="info-section">
        <tr>
            <td width="15%">Pelanggan</td>
            <td width="2%">:</td>
            <td class="fw-bold">{{ $header->nama_pelanggan }}</td>
            <td width="15%" class="text-end">Nota Asal</td>
            <td width="2%">:</td>
            <td width="20%">{{ $header->no_nota_asal }}</td>
        </tr>
    </table>

    <!-- ITEMS TABLE -->
    <table class="items-table">
        <thead>
            <tr>
                <th width="40%">Barang</th>
                <th width="15%">Ket</th>
                <th width="10%" class="text-center">Jml</th>
                <th width="20%" class="text-end">Refund</th>
                <th width="15%" class="text-end">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $item)
            @php
                $isSwap = ($item->jenis_retur === 'tukar_barang');
                $unitPrice = $item->total_refund > 0 ? ($item->total_refund / max($item->jumlah, 1)) : 0;
            @endphp
            <tr>
                <td>
                    {{ $item->nama_barang }} 
                    @if($item->catatan && $item->catatan !== '-') 
                        <br><i style="font-size: 7pt;">({{ $item->catatan }})</i> 
                    @endif
                </td>
                <td>
                    {{ $isSwap ? 'Tukar' : 'Refund' }}<br>
                    <span style="font-size: 7pt;">[{{ substr(ucfirst($item->kondisi_barang),0,1) }}]</span>
                </td>
                <td class="text-center">{{ $item->jumlah }}</td>
                <td class="text-end">
                    @if($isSwap) - @else {{ number_format($unitPrice, 0, ',', '.') }} @endif
                </td>
                <td class="text-end">
                    @if($isSwap) 0 @else {{ number_format($item->total_refund, 0, ',', '.') }} @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- FOOTER WRAPPER -->
    <div class="footer-wrapper">
        <table class="summary-table">
            <tr>
                <!-- Left Side: Empty or Terbilang (Optional) -->
                <td width="60%" valign="top" style="padding-right: 10px;">
                    <!-- You can add Terbilang here if needed, keeping it empty for now to save space -->
                </td>
                
                <!-- Right Side: Totals -->
                <td width="40%" valign="top">
                    <table style="width: 100%;">
                        <tr>
                            <td class="text-end">Total Barang :</td>
                            <td class="text-end">{{ number_format($items->sum('total_refund'), 0, ',', '.') }}</td>
                        </tr>
                        @if($totalOngkir > 0)
                        <tr>
                            <td class="text-end">Ongkir :</td>
                            <td class="text-end">{{ number_format($totalOngkir, 0, ',', '.') }}</td>
                        </tr>
                        @endif
                        <tr>
                            <td class="text-end" style="border-top: 1px dashed #000; padding-top: 3px;"><strong>Grand Total :</strong></td>
                            <td class="text-end" style="border-top: 1px dashed #000; padding-top: 3px; font-size: 10pt;">
                                <strong>Rp. {{ number_format($grandTotal, 0, ',', '.') }}</strong>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <!-- Signature -->
        <div class="signature-section">
            <div class="sign-box">
                <div>( Owner )</div>
                <div class="sign-line"></div>
            </div>
            <div class="sign-box">
                <div>Penerima</div>
                <div class="sign-line"></div>
                <div>( {{ $header->nama_pelanggan }} )</div>
            </div>
        </div>

        <div class="print-timestamp">
            Dicetak pada: {{ date('d-m-Y H:i:s') }}
        </div>
    </div>

</body>
</html>