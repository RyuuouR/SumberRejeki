<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kas;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Str;

class MutasiKeuanganController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->month ?? date('m'); // Adjusted to match view input name='month'
        $tahun = $request->year ?? date('Y');   // Adjusted to match view input name='year'

        // 1. Calculate Opening Balance (Everything before start of this month)
        $start_date = Carbon::createFromDate($tahun, $bulan, 1)->startOfDay();
        $saldoAwalMasuk = Kas::where('tanggal', '<', $start_date)->where('jenis', 'masuk')->sum('jumlah');
        $saldoAwalKeluar = Kas::where('tanggal', '<', $start_date)->where('jenis', 'keluar')->sum('jumlah');
        $saldoAwal = $saldoAwalMasuk - $saldoAwalKeluar;

        // 2. Fetch Data for Current Month
        $mutasi = Kas::whereMonth('tanggal', $bulan)
                    ->whereYear('tanggal', $tahun)
                    ->orderBy('tanggal', 'asc')
                    ->orderBy('created_at', 'asc')
                    ->get();

        // 3. Categorize Data (Logic shared with Print)
        // Pemasukan
        $totalPemasukan = $mutasi->where('jenis', 'masuk')->sum('jumlah');
        $b1_penjualan   = $mutasi->where('jenis', 'masuk')->filter(fn($i) => Str::contains(strtolower($i->keterangan), ['penjualan', 'pj-']))->sum('jumlah');
        $b2_retur_beli  = $mutasi->where('jenis', 'masuk')->filter(fn($i) => Str::contains(strtolower($i->keterangan), ['retur pembelian', 'rb-']))->sum('jumlah');
        $b3_kas_lain    = $totalPemasukan - $b1_penjualan - $b2_retur_beli;

        // Pengeluaran
        $totalPengeluaran = $mutasi->where('jenis', 'keluar')->sum('jumlah');
        $c1_pembelian     = $mutasi->where('jenis', 'keluar')->filter(fn($i) => Str::contains(strtolower($i->keterangan), ['pembelian', 'pb-']))->sum('jumlah');
        $c2_retur_jual    = $mutasi->where('jenis', 'keluar')->filter(fn($i) => Str::contains(strtolower($i->keterangan), ['retur penjualan', 'rl-']))->sum('jumlah');
        $c3_kas_lain      = $totalPengeluaran - $c1_pembelian - $c2_retur_jual;

        // Totals
        $hasilUsaha = $totalPemasukan - $totalPengeluaran;
        $saldoAkhir = $saldoAwal + $hasilUsaha;
        
        // Use real DB balance if looking at current month/year, otherwise use calculated
        if ($bulan == date('m') && $tahun == date('Y')) {
            $saldoAkhir = DB::table('dompet_toko')->value('saldo_saat_ini') ?? 0;
        }

        return view('mutasi_keuangan', compact(
            'mutasi', 'bulan', 'tahun', 'saldoAwal', 'saldoAkhir',
            'b1_penjualan', 'b2_retur_beli', 'b3_kas_lain', 'totalPemasukan',
            'c1_pembelian', 'c2_retur_jual', 'c3_kas_lain', 'totalPengeluaran',
            'hasilUsaha'
        ));
    }

    public function print(Request $request)
    {
        $bulan = $request->month ?? date('m');
        $tahun = $request->year ?? date('Y');

        // 1. Calculate Opening Balance
        $start_date = Carbon::createFromDate($tahun, $bulan, 1)->startOfDay();
        $saldoAwalMasuk = Kas::where('tanggal', '<', $start_date)->where('jenis', 'masuk')->sum('jumlah');
        $saldoAwalKeluar = Kas::where('tanggal', '<', $start_date)->where('jenis', 'keluar')->sum('jumlah');
        $saldoAwal = $saldoAwalMasuk - $saldoAwalKeluar;

        // 2. Fetch Data
        $mutasi = Kas::whereMonth('tanggal', $bulan)
                    ->whereYear('tanggal', $tahun)
                    ->orderBy('tanggal', 'asc')
                    ->orderBy('created_at', 'asc')
                    ->get();

        // 3. Categorize Data
        // Pemasukan
        $totalPemasukan = $mutasi->where('jenis', 'masuk')->sum('jumlah');
        $b1_penjualan   = $mutasi->where('jenis', 'masuk')->filter(fn($i) => Str::contains(strtolower($i->keterangan), ['penjualan', 'pj-']))->sum('jumlah');
        $b2_retur_beli  = $mutasi->where('jenis', 'masuk')->filter(fn($i) => Str::contains(strtolower($i->keterangan), ['retur pembelian', 'rb-']))->sum('jumlah');
        $b3_kas_lain    = $totalPemasukan - $b1_penjualan - $b2_retur_beli;

        // Pengeluaran
        $totalPengeluaran = $mutasi->where('jenis', 'keluar')->sum('jumlah');
        $c1_pembelian     = $mutasi->where('jenis', 'keluar')->filter(fn($i) => Str::contains(strtolower($i->keterangan), ['pembelian', 'pb-']))->sum('jumlah');
        $c2_retur_jual    = $mutasi->where('jenis', 'keluar')->filter(fn($i) => Str::contains(strtolower($i->keterangan), ['retur penjualan', 'rl-']))->sum('jumlah');
        $c3_kas_lain      = $totalPengeluaran - $c1_pembelian - $c2_retur_jual;

        // Totals
        $hasilUsaha = $totalPemasukan - $totalPengeluaran;
        $saldoAkhir = $saldoAwal + $hasilUsaha;

        // Return the specific Print View
        return view('print.mutasi_print', compact(
            'mutasi', 'saldoAwal', 'saldoAkhir', 'bulan', 'tahun',
            'b1_penjualan', 'b2_retur_beli', 'b3_kas_lain', 'totalPemasukan',
            'c1_pembelian', 'c2_retur_jual', 'c3_kas_lain', 'totalPengeluaran',
            'hasilUsaha'
        ));
    }
}