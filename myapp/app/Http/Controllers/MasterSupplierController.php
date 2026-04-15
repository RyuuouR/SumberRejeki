<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;

class MasterSupplierController extends Controller
{
    public function index(Request $request)
    {
        // 1. Check Trash Mode
        $showTrash = $request->get('status') === 'trash';

        $query = Supplier::query();

        if ($showTrash) {
            $query->onlyTrashed(); 
        }

        // 2. Search Logic
        if ($request->search) {
            $query->where('nama_supplier', 'like', '%' . $request->search . '%');
        }

        $supplier = $query->paginate(8)->withQueryString();

        // 3. Auto Code Generation
        $lastSupplier = Supplier::withTrashed()->latest('id')->first();
        if ($lastSupplier) {
            $lastNum = intval(substr($lastSupplier->kode_supplier, 1));
            $nextNum = $lastNum + 1;
        } else {
            $nextNum = 1;
        }
        
        $autoKodeSupplier = 'S' . str_pad($nextNum, 3, '0', STR_PAD_LEFT);

        return view('master_supplier', compact('supplier', 'showTrash', 'autoKodeSupplier'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_supplier' => 'required|unique:supplier,kode_supplier',
            'nama_supplier' => 'required|string|max:50',
            'alamat' => 'required|string|max:100',
            'kontak' => ['required', 'regex:/^([0-9\s\-\+\(\)]*)$/', 'min:8', 'max:20'], 
            'catatan' => 'nullable|string|max:200'
        ], [
            'nama_supplier.max' => 'Nama supplier maksimal 50 karakter.',
            'alamat.max' => 'Alamat maksimal 100 karakter.',
            'kontak.regex' => 'Format telepon tidak valid.',
            'catatan.max' => 'Catatan maksimal 200 karakter.',
        ]);

        DB::statement('CALL sp_TambahSupplier(?, ?, ?, ?, ?)', [
            $request->kode_supplier,
            $request->nama_supplier,
            $request->alamat ?? '-',
            $request->kontak ?? '-',
            $request->catatan ?? '-'
        ]);

        return redirect()->back()->with('success', 'Supplier berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_supplier' => 'required|string|max:50',
            'alamat' => 'required|string|max:100',
            'kontak' => ['required', 'regex:/^([0-9\s\-\+\(\)]*)$/', 'min:8', 'max:20'],
            'catatan' => 'nullable|string|max:200'
        ]);

        DB::statement('CALL sp_UpdateSupplier(?, ?, ?, ?, ?)', [
            $id,
            $request->nama_supplier,
            $request->alamat ?? '-',
            $request->kontak ?? '-',
            $request->catatan ?? '-'
        ]);

        return redirect()->back()->with('success', 'Supplier berhasil diperbarui!');
    }

    public function destroy($id)
    {
        DB::statement('CALL sp_HapusSupplier(?)', [$id]);
        return redirect()->back()->with('success', 'Supplier berhasil dihapus!');
    }

    // ⭐ RESTORE METHOD
    public function restore($id)
    {
        $s = Supplier::onlyTrashed()->find($id);
        if ($s) {
            $s->restore();
            return redirect()->back()->with('success', 'Supplier berhasil dipulihkan!');
        }
        return redirect()->back()->with('error', 'Data tidak ditemukan.');
    }
}