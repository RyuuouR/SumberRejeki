<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Supplier;
use App\Models\DompetToko;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class NotaPembelianController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::all();
        $barangs = Barang::with(['kategori', 'supplier'])->get(); 

        // Auto-Generate Invoice Number (PB-dmY-001)
        $today = date('dmY');
        $prefix = 'PB-' . $today . '-';
        
        $lastNota = DB::table('nota_pembelian')
            ->where('no_nota', 'like', $prefix . '%')
            ->orderBy('id', 'desc')
            ->first();

        if ($lastNota) {
            $lastNumber = intval(substr($lastNota->no_nota, -3));
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }
        
        $autoNoNota = $prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        // Get wallet balance
        $saldoDompet = DompetToko::first()->saldo_saat_ini ?? 0;

        return view('nota_pembelian', compact('suppliers', 'barangs', 'autoNoNota', 'saldoDompet'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier' => 'required',
            'no_nota'  => 'required|unique:nota_pembelian,no_nota',
            'items'    => 'required|array|min:1',
        ]);

        try {
            $newId = null;

            DB::transaction(function () use ($request, &$newId) {
                // Get Supplier
                $supplier = Supplier::where('nama_supplier', $request->supplier)->firstOrFail();

                // Parse numbers
                $ongkir = floatval(str_replace(['Rp. ', '.', ','], '', $request->ongkir));
                $subtotal = floatval($request->subtotal_raw);
                $diskon = floatval($request->diskon_raw);
                $grandTotal = floatval($request->total_raw);

                // 1. Create Header
                DB::statement('CALL sp_TambahNotaPembelian(?, ?, ?, ?, ?, ?, ?, ?)', [
                    $request->no_nota,
                    $supplier->id,
                    $request->tanggal,
                    $request->pembayaran,
                    $subtotal,
                    $diskon,
                    $ongkir,
                    $grandTotal
                ]);

                // 2. Get the ID of the new Invoice
                $newId = DB::table('nota_pembelian')
                            ->where('no_nota', $request->no_nota)
                            ->value('id');

                // 3. Process Items
                foreach ($request->items as $item) {
                    $barang = Barang::where('nama_barang', $item['nama_barang'])->first();
                    
                    if ($barang) {
                        DB::statement('CALL sp_TambahDetailPembelian(?, ?, ?, ?, ?, ?)', [
                            $request->no_nota,
                            $barang->id,
                            $item['qty'],
                            $item['harga'],
                            $item['total'],
                            Auth::id()
                        ]);
                    }
                }

                DB::table('dompet_toko')
                ->where('id', 1)
                ->update([
                    'saldo_saat_ini' => DB::raw('saldo_saat_ini - ' . $grandTotal),
                    'updated_at' => now()
                ]);
            });

            return response()->json([
                'success' => true,
                'message' => 'Transaksi Pembelian Berhasil Disimpan!',
                'id'      => $newId
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    // --- UPDATED PRINT FUNCTION ---
    public function print($id)
    {
        $nota = DB::table('nota_pembelian')
            ->join('supplier', 'nota_pembelian.id_supplier', '=', 'supplier.id')
            ->where('nota_pembelian.id', $id)
            ->select(
                'nota_pembelian.*', 
                'supplier.nama_supplier', 
                'supplier.alamat as alamat_supplier',
                'supplier.kontak as kontak_supplier' // <--- ADDED THIS
            )
            ->first();

        if (!$nota) abort(404);

        $details = DB::table('detail_pembelian')
            ->join('barang', 'detail_pembelian.id_barang', '=', 'barang.id')
            ->where('detail_pembelian.id_nota_pembelian', $nota->id)
            ->select('detail_pembelian.*', 'barang.nama_barang')
            ->get();

        $terbilang = $this->terbilang($nota->grand_total);

        return view('print.nota_pembelian', compact('nota', 'details', 'terbilang'));
    }

    // FIX: Updated Terbilang Function
    private function terbilang($nilai) {
        $nilai = abs($nilai);
        $huruf = array("", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas");
        $temp = "";
        
        if ($nilai < 12) {
            $temp = " ". $huruf[$nilai];
        } else if ($nilai < 20) {
            $temp = $this->terbilang($nilai - 10). " belas";
        } else if ($nilai < 100) {
            $temp = $this->terbilang(floor($nilai/10))." puluh". $this->terbilang($nilai % 10);
        } else if ($nilai < 200) {
            $temp = " seratus" . $this->terbilang($nilai - 100);
        } else if ($nilai < 1000) {
            $temp = $this->terbilang(floor($nilai/100)) . " ratus" . $this->terbilang($nilai % 100);
        } else if ($nilai < 2000) {
            $temp = " seribu" . $this->terbilang($nilai - 1000);
        } else if ($nilai < 1000000) {
            $temp = $this->terbilang(floor($nilai/1000)) . " ribu" . $this->terbilang($nilai % 1000);
        } else if ($nilai < 1000000000) {
            $temp = $this->terbilang(floor($nilai/1000000)) . " juta" . $this->terbilang($nilai % 1000000);
        } else if ($nilai < 1000000000000) {
            $temp = $this->terbilang(floor($nilai/1000000000)) . " milyar" . $this->terbilang(fmod($nilai, 1000000000));
        }
        return $temp;
    }
}