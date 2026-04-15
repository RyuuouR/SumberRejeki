<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kas;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class LaporanKasController extends Controller
{
    public function index(Request $request)
    {
        // ⭐ SERVER-SIDE DATE VALIDATION
        // Menambahkan 'after_or_equal' untuk memastikan end_date >= start_date
        $validator = Validator::make($request->all(), [
            'start_masuk' => 'nullable|date|before_or_equal:today',
            'end_masuk' => 'nullable|date|before_or_equal:today|after_or_equal:start_masuk',
            'start_keluar' => 'nullable|date|before_or_equal:today',
            'end_keluar' => 'nullable|date|before_or_equal:today|after_or_equal:start_keluar',
        ]);

        if ($validator->fails()) {
            // Jika validasi gagal (misal start > end), kita reset nilai yang tidak valid menjadi null
            // agar query tetap berjalan normal tanpa error database
            $startM = $request->start_masuk;
            $endM = $request->end_masuk;
            $startK = $request->start_keluar;
            $endK = $request->end_keluar;

            // Logika pembersihan manual jika terjadi manipulasi URL
            if ($startM && $endM && strtotime($startM) > strtotime($endM)) $endM = null;
            if ($startK && $endK && strtotime($startK) > strtotime($endK)) $endK = null;
            if (strtotime($startM) > time()) $startM = null;
            if (strtotime($endM) > time()) $endM = null;
            if (strtotime($startK) > time()) $startK = null;
            if (strtotime($endK) > time()) $endK = null;

            $request->merge([
                'start_masuk' => $startM,
                'end_masuk' => $endM,
                'start_keluar' => $startK,
                'end_keluar' => $endK,
            ]);
        }

        // ===========================================
        // 1. TABLE KAS PEMASUKAN (IN)
        // ===========================================
        $queryMasuk = Kas::where('jenis', 'masuk')
             ->where('keterangan', 'not like', 'Refund Retur%') 
             ->where('keterangan', 'not like', 'Batal Refund%')
             ->where('keterangan', 'not like', 'Nota%')
             ->where('keterangan', 'not like', 'Kerugian Pemusnahan%');

        if ($request->search_masuk) {
            $queryMasuk->where('keterangan', 'like', '%' . $request->search_masuk . '%');
        }
        if ($request->start_masuk && $request->end_masuk) {
            $queryMasuk->whereBetween('tanggal', [$request->start_masuk, $request->end_masuk]);
        }
        
        $kasMasuk = $queryMasuk->orderBy('tanggal', 'desc')->paginate(6, ['*'], 'page_masuk')->withQueryString();

        // ===========================================
        // 2. TABLE KAS PENGELUARAN (OUT)
        // ===========================================
        $queryKeluar = Kas::where('jenis', 'keluar')
             ->where('keterangan', 'not like', 'Refund Retur%')
             ->where('keterangan', 'not like', 'Batal Refund%')
             ->where('keterangan', 'not like', 'Nota%')
             ->where('keterangan', 'not like', 'Kerugian Pemusnahan%');

        if ($request->search_keluar) {
            $queryKeluar->where('keterangan', 'like', '%' . $request->search_keluar . '%');
        }
        if ($request->start_keluar && $request->end_keluar) {
            $queryKeluar->whereBetween('tanggal', [$request->start_keluar, $request->end_keluar]);
        }

        $kasKeluar = $queryKeluar->orderBy('tanggal', 'desc')->paginate(6, ['*'], 'page_keluar')->withQueryString();

        return view('laporan_kas', compact('kasMasuk', 'kasKeluar'));
    }

    /**
     * Print the Report List (Laporan) for Pemasukan or Pengeluaran.
     */
    public function printReport(Request $request)
    {
        $type = $request->query('print_type'); 

        if (!in_array($type, ['masuk', 'keluar'])) {
            return redirect()->back();
        }

        $startInput = $type == 'masuk' ? $request->start_masuk : $request->start_keluar;
        $endInput   = $type == 'masuk' ? $request->end_masuk : $request->end_keluar;
        $searchInput = $type == 'masuk' ? $request->search_masuk : $request->search_keluar;

        if ($startInput && $endInput) {
            $startDate = $startInput;
            $endDate = $endInput;
        } else {
            $startDate = Carbon::now()->startOfMonth()->format('Y-m-d');
            $endDate = Carbon::now()->endOfMonth()->format('Y-m-d');
        }

        $query = Kas::where('jenis', $type)
            ->where('keterangan', 'not like', 'Refund Retur%')
            ->where('keterangan', 'not like', 'Batal Refund%')
            ->where('keterangan', 'not like', 'Nota%')
            ->where('keterangan', 'not like', 'Kerugian Pemusnahan%');

        if ($searchInput) {
            $query->where('keterangan', 'like', '%' . $searchInput . '%');
        }

        $query->whereBetween('tanggal', [$startDate, $endDate]);
        
        $data = $query->orderBy('tanggal', 'asc')->get();

        return view('print.laporan_kas_report', compact('data', 'type', 'startDate', 'endDate'));
    }

    public function printDetail($id)
    {
        $kas = Kas::findOrFail($id);
        return view('print.laporan_kas_print', compact('kas'));
    }
}