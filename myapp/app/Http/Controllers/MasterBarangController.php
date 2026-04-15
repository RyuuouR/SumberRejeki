<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class MasterBarangController extends Controller
{
    public function index(Request $request)
    {
        $perPage = 10;
        
        // 1. CEK TRASH STATUS
        $showTrashBarang = $request->get('status_barang') === 'trash';
        $showTrashKategori = $request->get('status_kategori') === 'trash';

        // 🔒 SECURITY OVERRIDE: Jika bukan OWNER, paksa Matikan Mode Trash
        if (Auth::user()->role !== 'owner') {
            $showTrashBarang = false;
            $showTrashKategori = false;
        }

        // 2. Search & Pagination (Barang)
        $searchBarang = $request->search_barang;
        $barangQuery = Barang::with('kategori');
        
        if ($showTrashBarang) {
            $barangQuery->onlyTrashed();
        }

        $barang = $barangQuery
            ->when($searchBarang, function ($query) use ($searchBarang) {
                $query->where('nama_barang', 'like', "%{$searchBarang}%")
                      ->orWhere('kode_barang', 'like', "%{$searchBarang}%");
            })
            ->oldest()
            ->paginate($perPage, ['*'], 'barang_page')
            ->withQueryString();

        // 3. Search & Pagination (Kategori)
        $searchKategori = $request->search_kategori;
        $kategoriQuery = Kategori::oldest();
        
        if ($showTrashKategori) {
            $kategoriQuery->onlyTrashed();
        }

        $kategoriList = $kategoriQuery
            ->when($searchKategori, function ($query) use ($searchKategori) {
                $query->where('nama_kategori', 'like', "%{$searchKategori}%")
                      ->orWhere('kode_kategori', 'like', "%{$searchKategori}%");
            })
            ->paginate($perPage, ['*'], 'kategori_page')
            ->withQueryString();

        // 4. Fetch active for dropdown
        $allKategori = Kategori::all(); 

        // 5. AUTO CODE
        $lastBarang = Barang::withTrashed()->latest('id')->first();
        $nextBarangNum = $lastBarang ? intval(substr($lastBarang->kode_barang, 2)) + 1 : 1;
        $autoKodeBarang = 'BR' . str_pad($nextBarangNum, 3, '0', STR_PAD_LEFT);

        $lastKategori = Kategori::withTrashed()->latest('id')->first();
        $nextKategoriNum = $lastKategori ? intval(substr($lastKategori->kode_kategori, 1)) + 1 : 1;
        $autoKodeKategori = 'K' . str_pad($nextKategoriNum, 3, '0', STR_PAD_LEFT);

        return view('master_barang', compact(
            'barang', 'kategoriList', 'allKategori', 
            'autoKodeBarang', 'autoKodeKategori',
            'showTrashBarang', 'showTrashKategori'
        ));
    }

    // ⭐ RESTORE METHODS (PROTECTED)
    public function restore($id)
    {
        if (Auth::user()->role !== 'owner') return back()->with('error', 'Akses ditolak!');

        $barang = Barang::onlyTrashed()->find($id);
        if ($barang) {
            $barang->restore();
            return redirect()->back()->with('success', 'Data Barang berhasil dipulihkan!');
        }
        return redirect()->back()->with('error', 'Data tidak ditemukan.');
    }

    public function restoreKategori($id)
    {
        if (Auth::user()->role !== 'owner') return back()->with('error', 'Akses ditolak!');

        $kategori = Kategori::onlyTrashed()->find($id);
        if ($kategori) {
            $kategori->restore();
            return redirect()->back()->with('success', 'Kategori berhasil dipulihkan!');
        }
        return redirect()->back()->with('error', 'Data tidak ditemukan.');
    }

    public function storeBarang(Request $request)
    {
        if (Auth::user()->role !== 'owner') return redirect()->back()->with('error', 'Hanya Owner yang boleh menambah barang!');

        // --- UPDATED VALIDATION ---
        $request->validate([
            'nama_kategori' => 'required|exists:kategori,nama_kategori',
            'nama_barang'   => 'required|string|max:50',
            'harga_beli'    => 'required|numeric|min:0|max:9999999', 
            'harga_jual'    => 'required|numeric|gt:harga_beli|max:9999999', // Added gt:harga_beli
        ], [
            'harga_jual.gt' => 'Harga Jual harus lebih besar dari Harga Beli!'
        ]);

        $kategori = Kategori::where('nama_kategori', $request->nama_kategori)->first();

        DB::statement('CALL sp_TambahBarang(?, ?, ?, ?, ?, ?)', [
            $request->kode_barang, $request->nama_barang, $kategori->id, $request->harga_beli, $request->harga_jual, 0 
        ]);

        return redirect()->back()->with('success', 'Data Barang berhasil disimpan!');
    }
    
    public function updateBarang(Request $request, $id)
    {
        if (Auth::user()->role !== 'owner') return redirect()->back()->with('error', 'Hanya Owner yang boleh mengubah barang!');

        // --- UPDATED VALIDATION ---
        $request->validate([
            'nama_kategori' => 'required|exists:kategori,nama_kategori',
            'nama_barang'   => 'required|string|max:50',
            'harga_beli'    => 'required|numeric|min:0|max:9999999',
            'harga_jual'    => 'required|numeric|gt:harga_beli|max:9999999', // Added gt:harga_beli
        ], [
            'harga_jual.gt' => 'Harga Jual harus lebih besar dari Harga Beli!'
        ]);

        $kategori = Kategori::where('nama_kategori', $request->nama_kategori)->first();

        DB::statement('CALL sp_UpdateBarang(?, ?, ?, ?, ?)', [
            $id, $request->nama_barang, $kategori->id, $request->harga_beli, $request->harga_jual
        ]);

        return redirect()->back()->with('success', 'Data Barang berhasil diubah!');
    }

    public function destroyBarang($id)
    {
        if (Auth::user()->role !== 'owner') return redirect()->back()->with('error', 'Hanya Owner yang boleh menghapus barang!');
        DB::statement('CALL sp_HapusBarang(?)', [$id]);
        return redirect()->back()->with('success', 'Data Barang berhasil dihapus!');
    }

    public function storeKategori(Request $request)
    {
        if (Auth::user()->role !== 'owner') return back()->with('error', 'Akses ditolak!');
        $request->validate(['kode_kategori' => 'required|unique:kategori,kode_kategori', 'nama_kategori' => 'required|string|max:50']);
        DB::statement('CALL sp_TambahKategori(?, ?)', [$request->kode_kategori, $request->nama_kategori]);
        return redirect()->back()->with('success', 'Kategori berhasil disimpan!');
    }

    public function updateKategori(Request $request, $id)
    {
        if (Auth::user()->role !== 'owner') return back()->with('error', 'Akses ditolak!');
        $request->validate(['nama_kategori' => 'required|string|max:50']);
        DB::statement('CALL sp_UpdateKategori(?, ?)', [$id, $request->nama_kategori]);
        return redirect()->back()->with('success', 'Kategori berhasil diubah!');
    }

    public function destroyKategori($id)
    {
        if (Auth::user()->role !== 'owner') return back()->with('error', 'Akses ditolak!');
        DB::statement('CALL sp_HapusKategori(?)', [$id]);
        return redirect()->back()->with('success', 'Kategori berhasil dihapus!');
    }
}