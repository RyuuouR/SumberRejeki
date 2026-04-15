<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Barang; 

class AdjustmentController extends Controller
{
    private function generateKodePemusnahan()
    {
        $today = date('dmY');
        $prefix = 'PM-' . $today . '-'; 
        $lastTransaction = DB::table('kartu_stok')->where('jenis_transaksi', 'pemusnahan')->where('no_referensi', 'like', $prefix . '%')->orderBy('id', 'desc')->first();
        $nextNumber = $lastTransaction ? intval(substr($lastTransaction->no_referensi, 12, 2)) + 1 : 1;
        return $prefix . str_pad($nextNumber, 2, '0', STR_PAD_LEFT);
    }

    private function generateKodeTransfer()
    {
        $today = date('dmY');
        $prefix = 'PR-' . $today . '-'; 
        $lastTransaction = DB::table('kartu_stok')->where('jenis_transaksi', 'manual')->where('no_referensi', 'like', $prefix . '%')->orderBy('id', 'desc')->first();
        $nextNumber = $lastTransaction ? intval(substr($lastTransaction->no_referensi, 12, 2)) + 1 : 1;
        return $prefix . str_pad($nextNumber, 2, '0', STR_PAD_LEFT);
    }

    public function index(Request $request)
    {
        if (Auth::user()->role !== 'owner') {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        // 1. BARANG RUSAK (Dropdown Kiri - Searchable)
        // UPDATE: Tambahkan withTrashed() agar barang terhapus yg masih punya stok rusak bisa dipilih
        $barangsRusak = Barang::withTrashed()
            ->where('stok_rusak', '>', 0)
            ->select('id', 'nama_barang', 'kode_barang', 'stok_rusak', 'deleted_at')
            ->orderBy('nama_barang', 'asc')
            ->get();

        // 2. BARANG BAGUS (Tabel Kanan - Pagination 10 + Search)
        $queryBagus = Barang::where('stok', '>', 0);

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $queryBagus->where(function($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                  ->orWhere('kode_barang', 'like', "%{$search}%");
            });
        }

        // Paginate 10 items, nama parameter page = 'stok_page'
        $barangsBagus = $queryBagus->orderBy('kode_barang', 'asc')
                                   ->paginate(10, ['*'], 'stok_page');
                                
        // 3. RIWAYAT LAPOR RUSAK - Pagination 10
        $riwayatTransfer = DB::table('kartu_stok')
            ->join('barang', 'kartu_stok.id_barang', '=', 'barang.id')
            ->where('jenis_transaksi', 'manual')
            ->where(function($q) {
                $q->where('no_referensi', 'like', 'PR-%')->orWhere('no_referensi', 'like', 'TR-%');
            })
            ->select('kartu_stok.*', 'barang.kode_barang', 'barang.nama_barang')
            ->orderBy('created_at', 'desc')
            ->paginate(10, ['*'], 'lapor_page');

        // 4. RIWAYAT PEMUSNAHAN - Pagination 10
        $riwayatPemusnahan = DB::table('kartu_stok')
            ->join('barang', 'kartu_stok.id_barang', '=', 'barang.id')
            ->where('jenis_transaksi', 'pemusnahan')
            ->select('kartu_stok.*', 'barang.kode_barang', 'barang.nama_barang')
            ->orderBy('created_at', 'desc') 
            ->paginate(10, ['*'], 'musnah_page');

        return view('inventory_adjustment', compact('barangsRusak', 'barangsBagus', 'riwayatTransfer', 'riwayatPemusnahan'));
    }

    public function storePemusnahan(Request $request)
    {
        if (Auth::user()->role !== 'owner') return response()->json(['error' => 'Unauthorized.'], 403);

        $request->validate(['id_barang'=>'required','qty'=>'required|min:1','alasan'=>'required']);
        
        // Gunakan withTrashed() juga saat validasi stok
        $barang = Barang::withTrashed()->where('id', $request->id_barang)->first();
        
        if (!$barang || $barang->stok_rusak < $request->qty) return back()->with('error', 'Stok tidak cukup');

        DB::transaction(function() use ($request, $barang) {
            $kode = $this->generateKodePemusnahan();
            $ref = $kode . ' (' . $request->alasan . ')';
            
            // Decrement stok rusak pada barang (walaupun soft deleted)
            $barang->decrement('stok_rusak', $request->qty);
            $sisa = $barang->stok_rusak; // Stok rusak sisa, bukan stok utama

            DB::table('kartu_stok')->insert([
                'id_barang' => $barang->id, 'id_user' => Auth::id(), 'tanggal' => now(),
                'jenis_transaksi' => 'pemusnahan', 'no_referensi' => $ref,
                'masuk' => 0, 'keluar' => $request->qty, 'stok_akhir' => $sisa, // Note: Stok akhir disini konteksnya stok rusak
                'created_at' => now(), 'updated_at' => now()
            ]);

            DB::statement('CALL sp_TambahKasKeluar(?, ?, ?)', [
                now()->toDateString(), "Kerugian Pemusnahan ($kode): " . $barang->nama_barang, $barang->harga_beli * $request->qty
            ]);
        });

        // Redirect ke tab history agar user tidak bingung
        return redirect()->route('adjustment.index', ['musnah_page' => 1])->with('success', 'Berhasil dimusnahkan');
    }

    public function storeTransfer(Request $request)
    {
        if (Auth::user()->role !== 'owner') return response()->json(['error' => 'Unauthorized.'], 403);

        $request->validate(['id_barang_bagus'=>'required','qty_transfer'=>'required|min:1','alasan_transfer'=>'required']);
        $barang = DB::table('barang')->where('id', $request->id_barang_bagus)->first();

        if (!$barang || $barang->stok < $request->qty_transfer) return back()->with('error', 'Stok Toko tidak cukup');

        DB::transaction(function() use ($request, $barang) {
            $kode = $this->generateKodeTransfer();
            $ref = $kode . ' (' . $request->alasan_transfer . ')';

            DB::table('barang')->where('id', $barang->id)->decrement('stok', $request->qty_transfer);
            DB::table('barang')->where('id', $barang->id)->increment('stok_rusak', $request->qty_transfer);
            $sisa = DB::table('barang')->where('id', $barang->id)->value('stok');

            DB::table('kartu_stok')->insert([
                'id_barang' => $barang->id, 'id_user' => Auth::id(), 'tanggal' => now(),
                'jenis_transaksi' => 'manual', 'no_referensi' => $ref,
                'masuk' => 0, 'keluar' => $request->qty_transfer, 'stok_akhir' => $sisa,
                'created_at' => now(), 'updated_at' => now()
            ]);
        });

        // Redirect ke tab lapor
        return redirect()->route('adjustment.index', ['lapor_page' => 1])->with('success', 'Berhasil dipindahkan ke stok rusak');
    }
}