<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Pelanggan;
use App\Models\DompetToko;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class NotaPenjualanController extends Controller
{
    public function index()
    {
        $pelanggan = Pelanggan::all();
        $barangs = Barang::all();
        
        // Auto-Generate Invoice Number (PJ-dmY-001)
        $today = date('dmY');
        $prefix = 'PJ-' . $today . '-';
        
        $lastNota = DB::table('nota_penjualan')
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

        return view('nota_penjualan', compact('pelanggan', 'barangs', 'autoNoNota'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pelanggan' => 'required',
            'no_nota'  => 'required|unique:nota_penjualan,no_nota',
            'items'    => 'required|array|min:1',
        ]);

        try {
            // Variable to store the ID of the new transaction
            $newId = null;

            DB::transaction(function () use ($request, &$newId) {
                // Get Pelanggan
                $pelanggan = Pelanggan::where('nama_pelanggan', $request->pelanggan)->firstOrFail();

                // Parse numbers
                $ongkir = floatval(str_replace(['Rp. ', '.', ','], '', $request->ongkir));
                $subtotal = floatval($request->subtotal_raw);
                $grandTotal = floatval($request->total_raw);

                // 1. Create Header (Stored Procedure)
                DB::statement('CALL sp_TambahNotaPenjualan(?, ?, ?, ?, ?, ?, ?)', [
                    $request->no_nota,
                    $pelanggan->id,
                    $request->tanggal,
                    $request->pembayaran,
                    $subtotal,
                    $ongkir,
                    $grandTotal
                ]);

                // --- UPDATE: Retrieve the ID of the newly created Nota ---
                // We use the unique 'no_nota' to find the ID immediately after insertion
                $newId = DB::table('nota_penjualan')
                            ->where('no_nota', $request->no_nota)
                            ->value('id');
                // --------------------------------------------------------

                // 2. Process Items
                foreach ($request->items as $item) {
                    $barang = Barang::where('nama_barang', $item['nama_barang'])->first();
                    
                    if ($barang) {
                        // 3. Add Detail & Update Stock
                        DB::statement('CALL sp_TambahDetailPenjualan(?, ?, ?, ?, ?, ?)', [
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
                    'saldo_saat_ini' => DB::raw('saldo_saat_ini + ' . $grandTotal),
                    'updated_at' => now()
                ]);
            });

            return response()->json([
                'success' => true,
                'message' => 'Transaksi Penjualan Berhasil Disimpan!',
                'id'      => $newId // Send ID back to frontend for printing
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    // --- NEW: Print Function ---
    public function print($id)
    {
        $nota = DB::table('nota_penjualan')
            ->join('pelanggan', 'nota_penjualan.id_pelanggan', '=', 'pelanggan.id')
            ->where('nota_penjualan.id', $id)
            ->select(
                'nota_penjualan.*', 
                'pelanggan.nama_pelanggan', 
                'pelanggan.alamat as alamat_pelanggan',
                'pelanggan.kontak as kontak_pelanggan' // <--- ADDED THIS
            )
            ->first();

        if (!$nota) abort(404);

        $details = DB::table('detail_penjualan')
            ->join('barang', 'detail_penjualan.id_barang', '=', 'barang.id')
            ->where('detail_penjualan.id_nota_penjualan', $nota->id)
            ->select('detail_penjualan.*', 'barang.nama_barang')
            ->get();

        $terbilang = $this->terbilang($nota->grand_total);

        return view('print.nota_penjualan', compact('nota', 'details', 'terbilang'));
    }

    // FIX: Updated Terbilang Function (Uses floor() to fix calculation errors)
    private function terbilang($nilai) {
        $nilai = abs($nilai);
        $huruf = array("", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas");
        $temp = "";
        
        if ($nilai < 12) {
            $temp = " ". $huruf[$nilai];
        } else if ($nilai < 20) {
            $temp = $this->terbilang($nilai - 10). " belas";
        } else if ($nilai < 100) {
            // Use floor() to get the main digit (e.g., 24/10 = 2)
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