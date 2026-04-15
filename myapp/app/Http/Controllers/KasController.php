<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kas;
use Illuminate\Support\Facades\DB;

class KasController extends Controller
{
    // --- KAS PEMASUKAN ---
    public function indexPemasukan(Request $request)
    {
        $query = Kas::where('jenis', 'masuk');

        if ($request->search) {
            $query->where('keterangan', 'like', '%' . $request->search . '%');
        }

        $kasData = $query->latest('tanggal')->paginate(8)->withQueryString();

        return view('kas_pemasukan', compact('kasData'));
    }

    public function storePemasukan(Request $request)
    {
        // 1. Validate that 'items' exists and is an array
        $request->validate([
            'items' => 'required|array|min:1', // Must have at least 1 item
        ], [
            'items.required' => 'Harap tambahkan minimal 1 data ke dalam tabel sebelum menyimpan.',
            'items.min' => 'Harap tambahkan minimal 1 data ke dalam tabel sebelum menyimpan.',
        ]);

        // 2. Validate content of items
        $request->validate([
            'items.*.tanggal' => 'required|date',
            'items.*.keterangan' => 'required|string|max:255', 
            'items.*.jumlah' => 'required|numeric|min:1|max:50000000',
        ]);

        DB::transaction(function () use ($request) {
            foreach ($request->items as $item) {
                DB::statement('CALL sp_TambahKasMasuk(?, ?, ?)', [
                    $item['tanggal'],
                    $item['keterangan'],
                    $item['jumlah']
                ]);
            }
        });

        return redirect()->route('kas.pemasukan')->with('success', 'Kas Pemasukan Berhasil Disimpan!');
    }

    // --- KAS PENGELUARAN ---
    public function indexPengeluaran(Request $request)
    {
        $query = Kas::where('jenis', 'keluar');

        if ($request->search) {
            $query->where('keterangan', 'like', '%' . $request->search . '%');
        }

        $kasData = $query->latest('tanggal')->paginate(8)->withQueryString();

        // Get Wallet Balance
        $saldoDompet = DB::table('dompet_toko')->value('saldo_saat_ini') ?? 0;

        return view('kas_pengeluaran', compact('kasData', 'saldoDompet'));
    }

    public function storePengeluaran(Request $request)
    {
        // 1. Validate 'items' existence
        $request->validate([
            'items' => 'required|array|min:1',
        ], [
            'items.required' => 'Harap tambahkan minimal 1 data ke dalam tabel sebelum menyimpan.',
            'items.min' => 'Harap tambahkan minimal 1 data ke dalam tabel sebelum menyimpan.',
        ]);

        // 2. Validate content
        $request->validate([
            'items.*.tanggal' => 'required|date',
            'items.*.keterangan' => 'required|string|max:255',
            'items.*.jumlah' => 'required|numeric|min:1',
        ]);

        // 3. Server-Side Balance Check
        $totalRequest = collect($request->items)->sum('jumlah');
        $currentBalance = DB::table('dompet_toko')->value('saldo_saat_ini') ?? 0;

        if ($totalRequest > $currentBalance) {
            return redirect()->back()
                ->withErrors(['msg' => 'Gagal! Saldo tidak cukup. Total: Rp ' . number_format($totalRequest, 0, ',', '.') . ', Saldo: Rp ' . number_format($currentBalance, 0, ',', '.')])
                ->withInput();
        }

        DB::transaction(function () use ($request) {
            foreach ($request->items as $item) {
                DB::statement('CALL sp_TambahKasKeluar(?, ?, ?)', [
                    $item['tanggal'],
                    $item['keterangan'],
                    $item['jumlah']
                ]);
            }
        });

        return redirect()->route('kas.pengeluaran')->with('success', 'Kas Pengeluaran Berhasil Disimpan!');
    }
}