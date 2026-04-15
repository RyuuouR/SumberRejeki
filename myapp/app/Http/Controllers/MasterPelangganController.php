<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelanggan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class MasterPelangganController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $perPage = 10;
        
        // 1. CEK TRASH STATUS
        $showTrash = $request->get('status') === 'trash';

        // 🔒 SECURITY OVERRIDE: Jika bukan OWNER, paksa Matikan Mode Trash
        if (Auth::user()->role !== 'owner') {
            $showTrash = false;
        }

        $query = Pelanggan::oldest();

        if ($showTrash) {
            $query->onlyTrashed();
        }

        $pelanggan = $query->when($search, function ($q) use ($search) {
                $q->where('nama_pelanggan', 'like', "%{$search}%")
                      ->orWhere('kode_pelanggan', 'like', "%{$search}%");
            })
            ->paginate($perPage)
            ->withQueryString();

        // Auto Code
        $lastPelanggan = Pelanggan::withTrashed()->latest('id')->first();
        $nextNum = $lastPelanggan ? intval(substr($lastPelanggan->kode_pelanggan, 1)) + 1 : 1;
        $autoKodePelanggan = 'P' . str_pad($nextNum, 3, '0', STR_PAD_LEFT);

        return view('master_pelanggan', compact('pelanggan', 'autoKodePelanggan', 'showTrash'));
    }

    // ⭐ RESTORE (PROTECTED)
    public function restore($id)
    {
        if (Auth::user()->role !== 'owner') return back()->with('error', 'Akses ditolak! Hanya Owner.');

        $pelanggan = Pelanggan::onlyTrashed()->find($id);
        if ($pelanggan) {
            $pelanggan->restore();
            return redirect()->back()->with('success', 'Pelanggan berhasil dipulihkan!');
        }
        return redirect()->back()->with('error', 'Data tidak ditemukan.');
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'owner') return redirect()->back()->with('error', 'Hanya Owner yang boleh menambah pelanggan!');

        $request->validate([
            'kode_pelanggan' => 'required|unique:pelanggan,kode_pelanggan',
            'nama_pelanggan' => 'required|string|max:50',
            'alamat' => 'required|string|max:100',
            'kontak' => ['required', 'regex:/^([0-9\s\-\+\(\)]*)$/', 'min:8', 'max:20'],
            'email' => 'nullable|email|max:50'
        ]);

        DB::statement('CALL sp_TambahPelanggan(?, ?, ?, ?, ?)', [
            $request->kode_pelanggan, $request->nama_pelanggan, $request->alamat, $request->kontak, $request->email
        ]);

        return redirect()->back()->with('success', 'Pelanggan berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        if (Auth::user()->role !== 'owner') return redirect()->back()->with('error', 'Hanya Owner yang boleh mengubah pelanggan!');

        $request->validate([
            'nama_pelanggan' => 'required|string|max:50',
            'alamat' => 'required|string|max:100',
            'kontak' => ['required', 'regex:/^([0-9\s\-\+\(\)]*)$/', 'min:8', 'max:20'],
            'email' => 'nullable|email|max:50'
        ]);

        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->update([
            'nama_pelanggan' => $request->nama_pelanggan,
            'alamat'         => $request->alamat,
            'email'          => $request->email, 
            'kontak'         => $request->kontak,
        ]);

        return redirect()->back()->with('success', 'Pelanggan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        if (Auth::user()->role !== 'owner') return redirect()->back()->with('error', 'Hanya Owner yang boleh menghapus pelanggan!');
        DB::statement('CALL sp_HapusPelanggan(?)', [$id]);
        return redirect()->back()->with('success', 'Pelanggan berhasil dihapus!');
    }
}