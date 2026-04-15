<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Pelanggan; 
use App\Models\NotaPenjualan; 
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReturPenjualanController extends Controller
{
    private function generateNoRetur()
    {
        $today = date('dmY');
        $prefix = 'RL-' . $today . '-';
        
        $lastRetur = DB::table('retur_penjualan')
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
        $pelanggans = Pelanggan::all();
        $barangs = Barang::all(); 
        
        // Fetch Invoices with Details + Calculate Remaining Quantities
        $notaAsalRaw = NotaPenjualan::with(['details.barang', 'pelanggan'])
                    ->orderBy('created_at', 'desc')
                    ->get();

        // Process logic to filter items with 0 remaining returnable quantity
        $notaAsal = $notaAsalRaw->map(function($nota) {
            // Filter details: Only keep items that have returnable quantity left
            $filteredDetails = $nota->details->filter(function($detail) use ($nota) {
                // 1. Get total previously returned for this item on this nota
                $totalReturned = DB::table('retur_penjualan')
                    ->where('id_nota_penjualan', $nota->id)
                    ->where('id_barang', $detail->id_barang)
                    ->where('status', '!=', 'ditolak') // Don't count rejected returns
                    ->sum('jumlah');

                // 2. Calculate remaining
                $remaining = $detail->jumlah - $totalReturned;
                
                // Attach this calculated value to the detail object for frontend use
                $detail->sisa_retur = max(0, $remaining);

                // 3. Keep only if remaining > 0
                return $remaining > 0;
            });

            // Replace details with the filtered collection
            $nota->setRelation('details', $filteredDetails);
            
            return $nota;
        });

        // Filter out invoices that have NO returnable items left at all (optional but cleaner)
        $notaAsal = $notaAsal->filter(function($nota) {
            return $nota->details->isNotEmpty();
        })->values(); // Reset keys

        $autoNoRetur = $this->generateNoRetur();

        return view('retur_penjualan', compact('pelanggans', 'barangs', 'notaAsal', 'autoNoRetur'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_nota_asal' => 'required|exists:nota_penjualan,no_nota',
            'items'        => 'required|array|min:1',
        ]);
        
        try {
            $noReturBaru = $this->generateNoRetur();
            $notaId = DB::table('nota_penjualan')->where('no_nota', $request->no_nota_asal)->value('id');

            DB::transaction(function () use ($request, $noReturBaru, $notaId) {
                
                foreach ($request->items as $index => $item) {
                    if(floatval($item['qty']) <= 0) continue;

                    $qtyReturnNow = floatval($item['qty']);
                    $kodeBarang = $item['kode_barang'];
                    
                    // 1. Get Item ID
                    $barang = DB::table('barang')->where('kode_barang', $kodeBarang)->first();
                    if (!$barang) throw new \Exception("Barang $kodeBarang tidak ditemukan.");
                    $barangId = $barang->id;

                    // 2. Get Original Purchase Quantity
                    $originalDetail = DB::table('detail_penjualan')
                        ->where('id_nota_penjualan', $notaId)
                        ->where('id_barang', $barangId)
                        ->first();

                    if (!$originalDetail) {
                        throw new \Exception("Barang $kodeBarang tidak ditemukan dalam nota asal.");
                    }
                    $qtyOriginal = $originalDetail->jumlah;

                    // 3. Calculate Total Previously Returned (Database Check for Security)
                    $qtyReturnedPreviously = DB::table('retur_penjualan')
                        ->where('id_nota_penjualan', $notaId)
                        ->where('id_barang', $barangId)
                        ->where('status', '!=', 'ditolak')
                        ->sum('jumlah');

                    // 4. Calculate Remaining
                    $qtyReturnable = $qtyOriginal - $qtyReturnedPreviously;

                    if ($qtyReturnNow > $qtyReturnable) {
                        // Throw error with data for the modal regex to catch
                        // Format: (Beli: [Orig], Sudah Retur: [Prev], Sisa Boleh Retur: [Left])
                        throw new \Exception("Gagal: Jumlah retur melebihi batas. (Beli: " . (int)$qtyOriginal . ", Sudah Retur: " . (int)$qtyReturnedPreviously . ", Sisa Boleh Retur: " . (int)$qtyReturnable . ")");
                    }

                    // Handle Total
                    $totalString = preg_replace('/[^0-9]/', '', $item['total']);
                    $itemTotal = floatval($totalString); 

                    $ongkirToSave = ($index === 0) ? floatval($request->ongkir_raw) : 0;
                    $userId = Auth::id();
                    
                    $kondisi = $item['kondisi'] ?? 'bagus'; 
                    $jenisRetur = $item['jenis_retur'] ?? 'refund';

                    // Validasi Stock Check for Swap
                    if ($jenisRetur === 'tukar_barang') {
                        if ($barang->stok < $qtyReturnNow) {
                            throw new \Exception("Gagal: Stok Toko untuk {$barang->nama_barang} tidak mencukupi untuk penukaran.");
                        }
                        $itemTotal = 0; 
                    }

                    DB::statement('CALL sp_TambahReturPenjualan(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
                        $noReturBaru,
                        $request->no_nota_asal,
                        $kodeBarang,
                        $request->tanggal,
                        $qtyReturnNow,
                        $kondisi, 
                        $jenisRetur, 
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
                'message' => 'Retur Penjualan Berhasil Disimpan (Menunggu Approval)',
                'no_retur' => $noReturBaru
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}