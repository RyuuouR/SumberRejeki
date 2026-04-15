<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\KartuStok;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. STATISTIK KARTU
        $totalBarang = Barang::count(); 
        $jmlKategori = Kategori::count();
        
        // Stok Minimum & Habis
        $jmlMin = Barang::where('stok', '<', 10)->where('stok', '>', 0)->count();
        $listMin = Barang::where('stok', '<', 10)->where('stok', '>', 0)->get();

        $jmlHabis = Barang::where('stok', '<=', 0)->count();
        $listHabis = Barang::where('stok', '<=', 0)->get();

        // Traffic
        $totalMasuk = KartuStok::sum('masuk');
        $totalKeluar = KartuStok::sum('keluar');

        // 2. DATA STAFF (Strictly for True Owners only)
        $totalStaff = 0;
        $listStaff = [];
        $trashedStaff = [];

        /**
         * CRITICAL SECURITY CHECK:
         * We check the raw database 'role' value.
         * Staff with temporary owner access will NOT trigger this block.
         */
        if (Auth::check() && Auth::user()->role === 'owner') {
            $totalStaff = User::where('role', 'staff')->count();
            
            // Staff Aktif
            $listStaff = User::where('role', 'staff')
                             ->orderBy('created_at', 'desc')
                             ->get();

            // Staff Terhapus (Recycle Bin)
            $trashedStaff = User::onlyTrashed()
                                ->where('role', 'staff')
                                ->orderBy('deleted_at', 'desc')
                                ->get();
        }

        // 3. CHART DATA
        $chartItems = Barang::orderBy('stok', 'desc')->take(5)->get();
        $chartLabels = $chartItems->pluck('nama_barang');
        $chartValues = $chartItems->pluck('stok');

        return view('dashboard', compact(
            'totalBarang', 'jmlKategori', 'jmlMin', 'listMin',
            'jmlHabis', 'listHabis', 'totalMasuk', 'totalKeluar',
            'chartLabels', 'chartValues', 'totalStaff', 'listStaff', 'trashedStaff'
        ));
    }

    // --- FITUR STORE (Only allowed for True Owners via middleware usually) ---
    public function store(Request $request)
    {
        // Re-verify role in logic for safety
        if (Auth::user()->role !== 'owner') {
            return back()->with('error', 'Akses ditolak. Hanya owner utama yang bisa menambah staff.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|unique:users,username', 
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ], [
            'username.unique' => 'Username sudah digunakan.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.min' => 'Password minimal 6 karakter.'
        ]);

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'staff'
        ]);

        return back()->with('success', 'Staff berhasil ditambahkan.');
    }

    public function destroyStaff($id)
    {
        if (Auth::user()->role !== 'owner') return back()->with('error', 'Akses ditolak.');

        $user = User::find($id);
        if ($user) {
            $user->delete();
            return back()->with('success', 'Staff berhasil dihapus.');
        }
        return back()->with('error', 'Staff tidak ditemukan.');
    }

    public function restoreStaff($id)
    {
        if (Auth::user()->role !== 'owner') return back()->with('error', 'Akses ditolak.');

        $user = User::onlyTrashed()->find($id);
        if ($user) {
            $user->restore();
            return back()->with('success', 'Akun staff berhasil dipulihkan.');
        }
        return back()->with('error', 'Data tidak ditemukan di sampah.');
    }

    public function forceDeleteStaff($id)
    {
        if (Auth::user()->role !== 'owner') return back()->with('error', 'Akses ditolak.');

        $user = User::onlyTrashed()->find($id);
        if ($user) {
            $user->forceDelete();
            return back()->with('success', 'Data dihapus permanen.');
        }
        return back()->with('error', 'Gagal menghapus.');
    }
}