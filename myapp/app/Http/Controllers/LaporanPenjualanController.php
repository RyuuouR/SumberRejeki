<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class LaporanPenjualanController extends Controller
{
    /**
     * Display the sales report list.
     */
    public function index(Request $request)
    {
        // 1. Validate inputs to prevent database errors
        $validator = Validator::make($request->all(), [
            'start_jual' => 'nullable|date',
            'end_jual'   => 'nullable|date',
            'start_retur'=> 'nullable|date',
            'end_retur'  => 'nullable|date',
        ]);

        // Redirect if invalid (Prevents query with bad data)
        if ($validator->fails()) {
            return redirect()->route('laporan.penjualan')->withErrors($validator)->withInput();
        }

        // --- QUERY 1: Sales Report ---
        $queryJual = DB::table('nota_penjualan')
            ->leftJoin('pelanggan', 'nota_penjualan.id_pelanggan', '=', 'pelanggan.id')
            ->select(
                'nota_penjualan.id', 
                'nota_penjualan.no_nota', 
                'nota_penjualan.tanggal', 
                DB::raw('COALESCE(pelanggan.nama_pelanggan, "Umum") as nama_pelanggan'), 
                'nota_penjualan.grand_total'
            );

        if ($request->search_jual) {
            $search = $request->search_jual;
            $queryJual->where(function($q) use ($search) {
                $q->where('nota_penjualan.no_nota', 'like', "%$search%")
                  ->orWhere('pelanggan.nama_pelanggan', 'like', "%$search%");
            });
        }
        
        if ($request->start_jual && $request->end_jual) {
            $queryJual->whereBetween('nota_penjualan.tanggal', [$request->start_jual, $request->end_jual]);
        }

        // OPTIMIZATION: Sort by Date directly (avoiding complex ID calculations)
        $laporanPenjualan = $queryJual->orderBy('nota_penjualan.tanggal', 'desc')
            ->orderBy('nota_penjualan.id', 'desc')
            ->paginate(5, ['*'], 'page_jual')
            ->withQueryString();

        // --- QUERY 2: Returns Report ---
        $queryRetur = DB::table('retur_penjualan')
            ->join('nota_penjualan', 'retur_penjualan.id_nota_penjualan', '=', 'nota_penjualan.id')
            ->leftJoin('pelanggan', 'nota_penjualan.id_pelanggan', '=', 'pelanggan.id')
            ->select(
                'retur_penjualan.no_retur', 
                'retur_penjualan.tanggal', 
                DB::raw('COALESCE(pelanggan.nama_pelanggan, "Umum") as nama_pelanggan'), 
                'retur_penjualan.status', 
                DB::raw('SUM(retur_penjualan.total_refund) as grand_total')
            )
            ->groupBy('retur_penjualan.no_retur', 'retur_penjualan.tanggal', 'pelanggan.nama_pelanggan', 'retur_penjualan.status');

        if ($request->search_retur) {
            $search = $request->search_retur;
            $queryRetur->where(function($q) use ($search) {
                $q->where('retur_penjualan.no_retur', 'like', "%$search%")
                  ->orWhere('pelanggan.nama_pelanggan', 'like', "%$search%");
            });
        }

        if ($request->start_retur && $request->end_retur) {
            $queryRetur->whereBetween('retur_penjualan.tanggal', [$request->start_retur, $request->end_retur]);
        }

        // OPTIMIZATION: Sort by Date directly.
        // Removed `orderBy(MAX(id))` which causes timeouts on large data.
        $laporanRetur = $queryRetur->orderBy('retur_penjualan.tanggal', 'desc')
            ->paginate(5, ['*'], 'page_retur')
            ->withQueryString();

        return view('laporan_penjualan', compact('laporanPenjualan', 'laporanRetur'));
    }

    /**
     * Get Sales Details (Safe Mode)
     */
    public function getDetailPenjualan(Request $request)
    {
        try {
            $no_nota = $request->no_nota;
            $penjualan = DB::table('nota_penjualan')
                ->leftJoin('pelanggan', 'nota_penjualan.id_pelanggan', '=', 'pelanggan.id')
                ->where('nota_penjualan.no_nota', $no_nota)
                ->select('nota_penjualan.*', DB::raw('COALESCE(pelanggan.nama_pelanggan, "Umum") as nama_pelanggan'))
                ->first();

            if (!$penjualan) return response()->json(['error' => 'Data nota tidak ditemukan'], 404);

            $items = DB::table('detail_penjualan')
                ->join('barang', 'detail_penjualan.id_barang', '=', 'barang.id')
                ->where('detail_penjualan.id_nota_penjualan', $penjualan->id)
                ->select('barang.nama_barang', 'barang.kode_barang', 'detail_penjualan.jumlah', 'detail_penjualan.harga_jual as harga', 'detail_penjualan.subtotal')
                ->get();

            return response()->json([
                'id'    => $penjualan->id,
                'title' => "Detail Penjualan - " . $penjualan->nama_pelanggan,
                'date'  => \Carbon\Carbon::parse($penjualan->tanggal)->format('d-m-Y'),
                'total' => number_format($penjualan->grand_total, 0, ',', '.'),
                'items' => $items,
                'additional_info' => ['diskon' => 0, 'ongkos_kirim' => $penjualan->ongkir ?? 0, 'subtotal' => $penjualan->subtotal ?? 0]
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Server Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Get Return Details (Safe Mode)
     */
    public function getDetailReturPenjualan(Request $request)
    {
        try {
            $no_retur = $request->no_retur;
            $items = DB::table('retur_penjualan')
                ->join('barang', 'retur_penjualan.id_barang', '=', 'barang.id')
                ->join('nota_penjualan', 'retur_penjualan.id_nota_penjualan', '=', 'nota_penjualan.id')
                ->leftJoin('pelanggan', 'nota_penjualan.id_pelanggan', '=', 'pelanggan.id')
                ->where('retur_penjualan.no_retur', $no_retur)
                ->select(
                    'retur_penjualan.tanggal',
                    'retur_penjualan.status',
                    'retur_penjualan.kondisi_barang', 
                    'retur_penjualan.jenis_retur', 
                    DB::raw('COALESCE(pelanggan.nama_pelanggan, "Umum") as nama_pelanggan'),
                    'barang.kode_barang',
                    'barang.nama_barang',
                    'retur_penjualan.jumlah',
                    'retur_penjualan.total_refund',
                    DB::raw('(retur_penjualan.total_refund / NULLIF(retur_penjualan.jumlah,0)) as harga'),
                    'retur_penjualan.total_refund as subtotal'
                )
                ->get();

            if ($items->isEmpty()) return response()->json(['error' => 'Data retur tidak ditemukan'], 404);

            $firstItem = $items->first();
            $grandTotal = $items->sum('subtotal');

            return response()->json([
                'title' => "Detail Retur - " . $firstItem->nama_pelanggan,
                'date'  => \Carbon\Carbon::parse($firstItem->tanggal)->format('d-m-Y'),
                'status'=> $firstItem->status, 
                'total' => number_format($grandTotal, 0, ',', '.'),
                'items' => $items
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Server Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Process Return Status (Owner Only)
     */
    public function updateStatusRetur(Request $request)
    {
        if (Auth::user()->role !== 'owner') return response()->json(['error' => 'Unauthorized action.'], 403);

        $no_retur = $request->no_retur;
        $new_status = $request->status; 
        $items = DB::table('retur_penjualan')->where('no_retur', $no_retur)->get();

        if ($items->isEmpty()) return response()->json(['error' => 'Data retur tidak ditemukan.'], 404);

        $old_status = $items->first()->status;

        if ($old_status !== 'pending') {
            return response()->json(['error' => 'Status sudah final (' . ucfirst($old_status) . ') dan tidak dapat diubah lagi.'], 403);
        }

        if ($old_status === $new_status) return response()->json(['message' => 'Status tidak berubah.']);

        DB::beginTransaction();
        try {
            $totalRefundValue = $items->sum('total_refund') + $items->sum('ongkir');

            foreach ($items as $item) {
                $qty = $item->jumlah;
                $barangId = $item->id_barang;
                $kondisi = $item->kondisi_barang ?? 'bagus'; 
                $jenisRetur = $item->jenis_retur ?? 'refund';

                if ($new_status === 'diterima') {
                    
                    // 1. Handle Stock In
                    if ($kondisi === 'rusak') {
                        DB::table('barang')->where('id', $barangId)->increment('stok_rusak', $qty);
                        $currentStok = DB::table('barang')->where('id', $barangId)->value('stok_rusak'); 
                        
                        DB::table('kartu_stok')->insert([
                            'id_barang' => $barangId, 'id_user' => Auth::id(), 'tanggal' => now(),
                            'jenis_transaksi' => 'retur_jual', 'no_referensi' => $no_retur . ' (Masuk Rusak)',
                            'masuk' => $qty, 'keluar' => 0, 'stok_akhir' => $currentStok,
                            'created_at' => now(), 'updated_at' => now()
                        ]);
                    } else {
                        DB::table('barang')->where('id', $barangId)->increment('stok', $qty);
                        $currentStok = DB::table('barang')->where('id', $barangId)->value('stok'); 
                        
                        DB::table('kartu_stok')->insert([
                            'id_barang' => $barangId, 'id_user' => Auth::id(), 'tanggal' => now(),
                            'jenis_transaksi' => 'retur_jual', 'no_referensi' => $no_retur . ' (Masuk Bagus)',
                            'masuk' => $qty, 'keluar' => 0, 'stok_akhir' => $currentStok,
                            'created_at' => now(), 'updated_at' => now()
                        ]);
                    }

                    // 2. Handle Exchange (Swap)
                    if ($jenisRetur === 'tukar_barang') {
                        $barang = DB::table('barang')->where('id', $barangId)->first();
                        if ($barang->stok < $qty) {
                            throw new \Exception("Stok tidak cukup untuk menukar barang " . $barang->nama_barang);
                        }

                        DB::table('barang')->where('id', $barangId)->decrement('stok', $qty);
                        $currentStok = DB::table('barang')->where('id', $barangId)->value('stok');
                        
                        DB::table('kartu_stok')->insert([
                            'id_barang' => $barangId, 'id_user' => Auth::id(), 'tanggal' => now(),
                            'jenis_transaksi' => 'retur_jual', 'no_referensi' => $no_retur . ' (Tukar Keluar)',
                            'masuk' => 0, 'keluar' => $qty, 'stok_akhir' => $currentStok,
                            'created_at' => now(), 'updated_at' => now()
                        ]);
                    }
                }
            }

            // 3. Handle Cash Refund
            if ($totalRefundValue > 0 && $new_status === 'diterima') {
                 DB::statement('CALL sp_TambahKasKeluar(?, ?, ?)', [now(), 'Refund Retur Penjualan: ' . $no_retur, $totalRefundValue]);
            }

            DB::table('retur_penjualan')->where('no_retur', $no_retur)->update(['status' => $new_status, 'updated_at' => now()]);
            DB::commit();
            return response()->json(['message' => 'Status berhasil diperbarui dan dikunci.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Gagal: ' . $e->getMessage()], 500);
        }
    }

    public function printReturPenjualan($no_retur)
    {
        $items = DB::table('retur_penjualan')
            ->join('barang', 'retur_penjualan.id_barang', '=', 'barang.id')
            ->join('nota_penjualan', 'retur_penjualan.id_nota_penjualan', '=', 'nota_penjualan.id')
            ->leftJoin('pelanggan', 'nota_penjualan.id_pelanggan', '=', 'pelanggan.id')
            ->where('retur_penjualan.no_retur', $no_retur)
            ->select('retur_penjualan.*', 'nota_penjualan.no_nota as no_nota_asal', DB::raw('COALESCE(pelanggan.nama_pelanggan, "Umum") as nama_pelanggan'), 'barang.kode_barang', 'barang.nama_barang')
            ->get();

        if ($items->isEmpty()) abort(404);

        $header = $items->first();
        $totalItems = $items->sum('total_refund');
        $totalOngkir = $items->sum('ongkir');
        $grandTotal = $totalItems + $totalOngkir;

        return view('print.print_retur_penjualan', compact('items', 'header', 'grandTotal', 'totalOngkir'));
    }
}