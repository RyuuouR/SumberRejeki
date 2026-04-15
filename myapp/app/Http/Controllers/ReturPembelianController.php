<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Supplier;
use App\Models\NotaPembelian;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReturPembelianController extends Controller
{
    private function generateNoRetur()
    {
        $today = date('dmY');
        $prefix = 'RB-' . $today . '-';
        
        $lastRetur = DB::table('retur_pembelian')
            ->where('no_retur', 'like', $prefix . '%')
            ->select(DB::raw('SUBSTRING(no_retur, -3) as last_number'))
            ->orderBy('last_number', 'desc')
            ->first();

        if ($lastRetur) {
            $lastNumber = intval($lastRetur->last_number);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }
        
        return $prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
    }
    
    public function index()
    {
        $suppliers = Supplier::all();
        $barangs = Barang::all(); 
        $autoNoRetur = $this->generateNoRetur();

        return view('retur_pembelian', compact('suppliers', 'barangs', 'autoNoRetur'));
    }

    public function store(Request $request)
        {
            $request->validate([
                'supplier' => 'required', 
                'items'    => 'required|array|min:1',
                'items.*.klaim_harga' => 'required', 
            ]);
            
            try {
                $supplierName = $request->supplier;
                $supplier = Supplier::where('nama_supplier', $supplierName)->first();
                
                if (!$supplier) throw new \Exception("Supplier tidak ditemukan.");

                // Check stock for all items before processing
                foreach ($request->items as $item) {
                    $qty = floatval($item['qty']);
                    $barang = DB::table('barang')->where('kode_barang', $item['kode_barang'])->first();
                    $sumber = $item['sumber'] ?? 'stok_utama';

                    if (!$barang) throw new \Exception("Barang tidak ditemukan.");

                    if ($sumber === 'stok_rusak') {
                        if ($barang->stok_rusak < $qty) {
                            throw new \Exception("Stok Rusak {$barang->nama_barang} tidak cukup. Tersedia: {$barang->stok_rusak}, Diminta: {$qty}");
                        }
                    } else {
                        if ($barang->stok < $qty) {
                            throw new \Exception("Stok Toko {$barang->nama_barang} tidak cukup. Tersedia: {$barang->stok}, Diminta: {$qty}");
                        }
                    }
                }

                $latestNota = NotaPembelian::where('id_supplier', $supplier->id)
                                ->orderBy('created_at', 'desc')
                                ->first();

                if (!$latestNota) {
                    throw new \Exception("Gagal: Tidak ditemukan riwayat pembelian untuk supplier ini.");
                }

                $noNotaAsal = $latestNota->no_nota;
                $noReturBaru = $this->generateNoRetur();

                DB::transaction(function () use ($request, $noReturBaru, $noNotaAsal) {
                    
                    foreach ($request->items as $index => $item) {
                        $qty = floatval($item['qty']);
                        if($qty <= 0) continue;

                        $barang = DB::table('barang')->where('kode_barang', $item['kode_barang'])->first();
                        $sumber = $item['sumber'] ?? 'stok_utama';

                        if (!$barang) throw new \Exception("Barang tidak ditemukan.");

                        // Double-check stock (in case of concurrent requests)
                        if ($sumber === 'stok_rusak') {
                            if ($barang->stok_rusak < $qty) throw new \Exception("Stok Rusak {$barang->nama_barang} tidak cukup.");
                        } else {
                            if ($barang->stok < $qty) throw new \Exception("Stok Toko {$barang->nama_barang} tidak cukup.");
                        }

                        $klaimHargaString = preg_replace('/[^0-9]/', '', $item['klaim_harga']);
                        $klaimHarga = floatval($klaimHargaString); 

                        $itemTotal = $qty * $klaimHarga; 
                        $ongkirToSave = ($index === 0) ? floatval($request->ongkir_raw) : 0;
                        $userId = Auth::id();
                        
                        DB::statement('CALL sp_TambahReturPembelian(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                            $noReturBaru,                   
                            $noNotaAsal, 
                            $item['kode_barang'],
                            $request->tanggal,
                            $qty,
                            $sumber,
                            $item['catatan'] ?? '-',
                            'pending',
                            $itemTotal, 
                            $ongkirToSave,
                            $userId
                        ]);
                    }
                });

                return response()->json([
                    'success' => true,
                    'message' => 'Retur Pembelian Berhasil Disimpan (Menunggu Approval)',
                    'no_retur' => $noReturBaru
                ]);

            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan: ' . $e->getMessage()
                ], 500);
            }
        }
}