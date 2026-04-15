<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kas;
use App\Models\DompetToko;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DompetController extends Controller
{
    public function index()
    {
        // 1. Get Current Balance (Saldo)
        // We assume ID 1 is the main store wallet. Auto-create if missing.
        $dompet = DompetToko::firstOrCreate(['id' => 1], ['saldo_saat_ini' => 0]);
        $saldoSaatIni = $dompet->saldo_saat_ini;

        // 2. Get Monthly Data for Chart (Current Year)
        $currentYear = date('Y');
        
        // Group by Month
        $monthlyStats = Kas::select(
            DB::raw('MONTH(tanggal) as month'),
            DB::raw('SUM(CASE WHEN jenis = "masuk" THEN jumlah ELSE 0 END) as pemasukan'),
            DB::raw('SUM(CASE WHEN jenis = "keluar" THEN ABS(jumlah) ELSE 0 END) as pengeluaran')
        )
        ->whereYear('tanggal', $currentYear)
        ->groupBy(DB::raw('MONTH(tanggal)')) // Group by Expression, not Alias
        ->orderBy(DB::raw('MONTH(tanggal)')) // Order by Expression
        ->get();

        // 3. Format for Chart.js (Ensure all 12 months exist)
        $labels = [];
        $dataPemasukan = [];
        $dataPengeluaran = [];

        for ($i = 1; $i <= 12; $i++) {
            $date = Carbon::createFromDate($currentYear, $i, 1);
            $labels[] = $date->format('F'); // "January", "February"...
            
            $stat = $monthlyStats->firstWhere('month', $i);
            $dataPemasukan[] = $stat ? $stat->pemasukan : 0;
            $dataPengeluaran[] = $stat ? $stat->pengeluaran : 0;
        }

        return view('dompet', compact('saldoSaatIni', 'labels', 'dataPemasukan', 'dataPengeluaran'));
    }
}