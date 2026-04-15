<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class LaporanPembelianController extends Controller
{
    // ... (Index Functions same as before) ...
    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'start_beli' => 'nullable|date|before_or_equal:today',
            'end_beli' => 'nullable|date|before_or_equal:today',
            'start_retur' => 'nullable|date|before_or_equal:today',
            'end_retur' => 'nullable|date|before_or_equal:today',
        ]);

        if ($validator->fails()) {
            $request->merge([
                'start_beli' => $request->start_beli && strtotime($request->start_beli) > time() ? null : $request->start_beli,
                'end_beli' => $request->end_beli && strtotime($request->end_beli) > time() ? null : $request->end_beli,
                'start_retur' => $request->start_retur && strtotime($request->start_retur) > time() ? null : $request->start_retur,
                'end_retur' => $request->end_retur && strtotime($request->end_retur) > time() ? null : $request->end_retur,
            ]);
        }

        $queryBeli = DB::table('nota_pembelian')
            ->join('supplier', 'nota_pembelian.id_supplier', '=', 'supplier.id')
            ->select('nota_pembelian.id', 'nota_pembelian.no_nota', 'nota_pembelian.tanggal', 'supplier.nama_supplier', 'nota_pembelian.grand_total');

        if ($request->search_beli) {
            $search = $request->search_beli;
            $queryBeli->where(function($q) use ($search) {
                $q->where('nota_pembelian.no_nota', 'like', "%$search%")->orWhere('supplier.nama_supplier', 'like', "%$search%");
            });
        }
        if ($request->start_beli && $request->end_beli) {
            $queryBeli->whereBetween('nota_pembelian.tanggal', [$request->start_beli, $request->end_beli]);
        }

        $laporanPembelian = $queryBeli->orderBy('nota_pembelian.tanggal', 'desc')->orderBy('nota_pembelian.id', 'desc')->paginate(5, ['*'], 'page_beli')->withQueryString();

        $queryRetur = DB::table('retur_pembelian')
            ->join('nota_pembelian', 'retur_pembelian.id_nota_pembelian', '=', 'nota_pembelian.id')
            ->join('supplier', 'nota_pembelian.id_supplier', '=', 'supplier.id')
            ->select('retur_pembelian.no_retur', 'retur_pembelian.tanggal', 'supplier.nama_supplier', 'retur_pembelian.status', DB::raw('SUM(retur_pembelian.total_refund) as grand_total'))
            ->groupBy('retur_pembelian.no_retur', 'retur_pembelian.tanggal', 'supplier.nama_supplier', 'retur_pembelian.status');

        if ($request->search_retur) {
            $search = $request->search_retur;
            $queryRetur->where(function($q) use ($search) {
                $q->where('retur_pembelian.no_retur', 'like', "%$search%")->orWhere('supplier.nama_supplier', 'like', "%$search%");
            });
        }
        if ($request->start_retur && $request->end_retur) {
            $queryRetur->whereBetween('retur_pembelian.tanggal', [$request->start_retur, $request->end_retur]);
        }

        $laporanRetur = $queryRetur->orderBy(DB::raw('MAX(retur_pembelian.id)'), 'desc')->paginate(5, ['*'], 'page_retur')->withQueryString();
        
        return view('laporan_pembelian', compact('laporanPembelian', 'laporanRetur'));
    }

    public function getDetailPembelian(Request $request)
    {
        // ... (Same as before) ...
        $no_nota = $request->no_nota;
        $pembelian = DB::table('nota_pembelian')
            ->join('supplier', 'nota_pembelian.id_supplier', '=', 'supplier.id')
            ->where('nota_pembelian.no_nota', $no_nota)
            ->select('nota_pembelian.*', 'supplier.nama_supplier')
            ->first();

        if (!$pembelian) return response()->json(['error' => 'Data not found'], 404);

        $items = DB::table('detail_pembelian')
            ->join('barang', 'detail_pembelian.id_barang', '=', 'barang.id')
            ->where('detail_pembelian.id_nota_pembelian', $pembelian->id)
            ->select('barang.nama_barang', 'barang.kode_barang', 'detail_pembelian.jumlah', 'detail_pembelian.harga_beli as harga', 'detail_pembelian.subtotal')
            ->get();

        return response()->json([
            'id'    => $pembelian->id,
            'title' => "Detail Pembelian - Supplier: " . $pembelian->nama_supplier,
            'date'  => \Carbon\Carbon::parse($pembelian->tanggal)->format('d-m-Y'),
            'total' => number_format($pembelian->grand_total, 0, ',', '.'),
            'items' => $items,
            'additional_info' => ['diskon' => $pembelian->diskon ?? 0, 'ongkos_kirim' => $pembelian->ongkir ?? 0, 'subtotal' => $pembelian->subtotal ?? 0]
        ]);
    }

    public function getDetailReturPembelian(Request $request)
    {
        $no_retur = $request->no_retur;
        $items = DB::table('retur_pembelian')
            ->join('barang', 'retur_pembelian.id_barang', '=', 'barang.id')
            ->join('nota_pembelian', 'retur_pembelian.id_nota_pembelian', '=', 'nota_pembelian.id')
            ->join('supplier', 'nota_pembelian.id_supplier', '=', 'supplier.id')
            ->where('retur_pembelian.no_retur', $no_retur)
            ->select(
                'retur_pembelian.tanggal',
                'retur_pembelian.status',
                'retur_pembelian.sumber_stok', 
                'supplier.nama_supplier',
                'barang.kode_barang',
                'barang.nama_barang',
                'retur_pembelian.jumlah',
                'retur_pembelian.ongkir',
                DB::raw('(retur_pembelian.total_refund / NULLIF(retur_pembelian.jumlah,0)) as harga'),
                'retur_pembelian.total_refund as subtotal'
            )
            ->get();

        if ($items->isEmpty()) return response()->json(['error' => 'Data not found'], 404);

        $firstItem = $items->first();
        $grandTotal = $items->sum('subtotal');
        
        return response()->json([
            'title' => "Detail Retur - " . $firstItem->nama_supplier,
            'date'  => \Carbon\Carbon::parse($firstItem->tanggal)->format('d-m-Y'),
            'status'=> $firstItem->status, 
            'total' => number_format($grandTotal, 0, ',', '.'),
            'items' => $items
        ]);
    }

    // --- LOGIC UTAMA: APPROVAL RETUR PEMBELIAN ---
    public function updateStatusRetur(Request $request)
    {
        if (Auth::user()->role !== 'owner') return response()->json(['error' => 'Unauthorized action.'], 403);

        $no_retur = $request->no_retur;
        $new_status = $request->status;
        $items = DB::table('retur_pembelian')->where('no_retur', $no_retur)->get();

        if ($items->isEmpty()) return response()->json(['error' => 'Data retur tidak ditemukan.'], 404);

        $old_status = $items->first()->status;

        // ⭐ STRICT RULE: Hanya boleh update jika status masih 'pending'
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
                $sumber = $item->sumber_stok ?? 'stok_utama'; 

                // --- HANYA MENANGANI PERUBAHAN DARI PENDING KE DITERIMA/DITOLAK ---
                
                if ($new_status === 'diterima') {
                    // Logic Stock Adjustment
                    if ($sumber === 'stok_rusak') {
                        $stokRusakSaatIni = DB::table('barang')->where('id', $barangId)->value('stok_rusak');
                        if ($stokRusakSaatIni < $qty) {
                             throw new \Exception("Stok Rusak untuk barang ID $barangId tidak mencukupi!");
                        }
                        DB::table('barang')->where('id', $barangId)->decrement('stok_rusak', $qty);
                    } else {
                        DB::table('barang')->where('id', $barangId)->decrement('stok', $qty);
                    }

                    $currentStok = DB::table('barang')->where('id', $barangId)->value('stok');
                    DB::table('kartu_stok')->insert([
                        'id_barang' => $barangId, 'id_user' => Auth::id(), 'tanggal' => now(),
                        'jenis_transaksi' => 'retur_beli', 'no_referensi' => $no_retur . ' (' . ucfirst(str_replace('_',' ', $sumber)) . ')',
                        'masuk' => 0, 'keluar' => $qty, 'stok_akhir' => $currentStok,
                        'created_at' => now(), 'updated_at' => now()
                    ]);
                }
            }

            if ($totalRefundValue > 0 && $new_status === 'diterima') {
                 DB::statement('CALL sp_TambahKasMasuk(?, ?, ?)', [now(), 'Refund Retur Pembelian: ' . $no_retur, $totalRefundValue]);
            }

            DB::table('retur_pembelian')->where('no_retur', $no_retur)->update(['status' => $new_status, 'updated_at' => now()]);
            DB::commit();
            return response()->json(['message' => 'Status berhasil diperbarui dan dikunci.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Gagal: ' . $e->getMessage()], 500);
        }
    }

    public function printReturPembelian($no_retur)
    {
        $items = DB::table('retur_pembelian')
            ->join('barang', 'retur_pembelian.id_barang', '=', 'barang.id')
            ->join('nota_pembelian', 'retur_pembelian.id_nota_pembelian', '=', 'nota_pembelian.id')
            ->join('supplier', 'nota_pembelian.id_supplier', '=', 'supplier.id')
            ->where('retur_pembelian.no_retur', $no_retur)
            ->select('retur_pembelian.*', 'nota_pembelian.no_nota as no_nota_asal', 'supplier.nama_supplier', 'barang.kode_barang', 'barang.nama_barang')
            ->get();

        if ($items->isEmpty()) abort(404);

        $header = $items->first();
        $totalItems = $items->sum('total_refund');
        $totalOngkir = $items->sum('ongkir');
        $grandTotal = $totalItems + $totalOngkir;

        return view('print.print_retur_pembelian', compact('items', 'header', 'grandTotal', 'totalOngkir'));
    }
}