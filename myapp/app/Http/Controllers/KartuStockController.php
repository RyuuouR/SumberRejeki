<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Barang;
use App\Models\User;

class KartuStockController extends Controller
{
    public function index(Request $request)
    {
        // CHANGED: Fetch ALL items including soft-deleted ones for the search list
        $barangs = Barang::withTrashed()
            ->select('id', 'nama_barang', 'kode_barang', 'deleted_at')
            ->orderBy('nama_barang', 'asc')
            ->get();

        // Get selected ID or default to first item (checking existence)
        $selectedId = $request->barang_id;
        if (!$selectedId && $barangs->isNotEmpty()) {
            $selectedId = $barangs->first()->id;
        }
        
        $user = Auth::user();

        $kartuStok = collect([]);
        $currentBarang = null; 

        if ($selectedId) {
            // CHANGED: Find current barang using withTrashed() to support deleted items
            $currentBarang = Barang::withTrashed()->find($selectedId);

            // If barang not found (e.g. invalid ID), reset
            if (!$currentBarang && $barangs->isNotEmpty()) {
                $currentBarang = $barangs->first();
                $selectedId = $currentBarang->id;
            }

            if ($currentBarang) {
                // 2. Prepare Stock Card Query
                $query = DB::table('kartu_stok')->where('id_barang', $selectedId);

                // --- LOGIC: Filter for Staff ---
                if ($user->role === 'staff') {
                    $query->where(function($q) {
                        $q->where('jenis_transaksi', 'penjualan')
                          ->orWhere('jenis_transaksi', 'keluar') // In case 'keluar' is used
                          // Logic to include legacy data where transaction type might be null but items went out
                          ->orWhere(function($sub) {
                              $sub->where(function($t) {
                                  $t->whereNull('jenis_transaksi')
                                    ->orWhere('jenis_transaksi', '');
                              })->where('keluar', '>', 0);
                          });
                    });
                }
                // --------------------------------

                // 3. Apply Filters
                if ($request->has('search') && $request->search != '') {
                    $query->where('no_referensi', 'like', '%' . $request->search . '%');
                }
                if ($request->has('start_date') && $request->start_date != '') {
                    $query->whereDate('tanggal', '>=', $request->start_date);
                }
                if ($request->has('end_date') && $request->end_date != '') {
                    $query->whereDate('tanggal', '<=', $request->end_date);
                }

                // 4. Pagination & User Mapping
                $kartuStok = $query->orderBy('created_at', 'desc')->paginate(15);
                
                $userIds = $kartuStok->pluck('id_user')->unique();
                $users = User::whereIn('id', $userIds)->pluck('name', 'id');
                
                $kartuStok->getCollection()->transform(function($item) use ($users) {
                    $item->user = (object)['name' => $users[$item->id_user] ?? 'Sistem'];
                    return $item;
                });
            }
        }

        // Pass data to the view
        return view('kartu_stock', compact('barangs', 'kartuStok', 'selectedId', 'currentBarang'));
    }

    public function getDetail(Request $request)
    {
        $noNotaRaw = $request->no_nota; 
        $type = $request->type;
        $user = Auth::user();
        $isStaff = $user->role === 'staff';

        // SECURITY CHECK: Block Staff from inspecting non-sales details via Network/API
        if ($isStaff && $type !== 'penjualan' && $type !== 'keluar') {
            return response()->json([
                'title' => 'Akses Dibatasi',
                'items' => [[
                    'kode_barang' => '-',
                    'nama_barang' => 'Detail transaksi ini disembunyikan untuk akun Staff.',
                    'jumlah' => 0,
                    'harga' => 0,
                    'subtotal' => 0
                ]]
            ]);
        }

        $noNota = preg_replace('/\s*\(.*\)$/', '', $noNotaRaw);

        $data = [
            'title' => 'Detail Transaksi',
            'date' => '-',
            'related_name' => '-', 
            'payment_type' => '-',
            'items' => [],
            'additional_info' => [
                'subtotal' => 0,
                'grand_total' => 0,
                'diskon' => 0,
                'ongkos_kirim' => 0
            ],
            'print_url' => '#',
            'is_staff' => $isStaff
        ];

        try {
            // --- KATEGORI 1: Pembelian (Staff will be blocked by security check above anyway) ---
            if (in_array($type, ['pembelian', 'masuk']) && strpos($noNota, 'PB') === 0) {
                $nota = DB::table('nota_pembelian')
                    ->join('supplier', 'nota_pembelian.id_supplier', '=', 'supplier.id')
                    ->where('nota_pembelian.no_nota', $noNota)
                    ->select('nota_pembelian.*', 'supplier.nama_supplier')
                    ->first();

                if ($nota) {
                    $data['title'] = 'Detail Pembelian';
                    $data['date'] = date('d-m-Y', strtotime($nota->tanggal));
                    $data['related_name'] = $isStaff ? 'Supplier (Disensor)' : $nota->nama_supplier;
                    $data['payment_type'] = ucfirst($nota->jenis_pembayaran);
                    
                    if (!$isStaff) $data['print_url'] = route('nota.pembelian.reprint', $nota->id);
                    
                    if (!$isStaff) {
                        $data['additional_info'] = [
                            'subtotal' => $nota->subtotal,
                            'diskon' => $nota->diskon,
                            'ongkos_kirim' => $nota->ongkir,
                            'grand_total' => $nota->grand_total
                        ];
                    }

                    // Use withTrashed for barang join in case item is deleted
                    $items = DB::table('detail_pembelian')
                        ->join('barang', 'detail_pembelian.id_barang', '=', 'barang.id')
                        ->where('detail_pembelian.id_nota_pembelian', $nota->id)
                        ->select('barang.kode_barang', 'barang.nama_barang', 'detail_pembelian.jumlah', 'detail_pembelian.harga_beli as harga', 'detail_pembelian.subtotal')
                        ->get();

                    foreach($items as $item) {
                        $data['items'][] = [
                            'kode_barang' => $item->kode_barang,
                            'nama_barang' => $item->nama_barang,
                            'jumlah' => $item->jumlah,
                            'harga' => $isStaff ? 0 : $item->harga,
                            'subtotal' => $isStaff ? 0 : $item->subtotal
                        ];
                    }
                }
            }
            // --- KATEGORI 2: Penjualan ---
            elseif (in_array($type, ['penjualan', 'keluar']) && strpos($noNota, 'PJ') === 0) {
                $nota = DB::table('nota_penjualan')
                    ->leftJoin('pelanggan', 'nota_penjualan.id_pelanggan', '=', 'pelanggan.id')
                    ->where('nota_penjualan.no_nota', $noNota)
                    ->select('nota_penjualan.*', 'pelanggan.nama_pelanggan')
                    ->first();

                if ($nota) {
                    $data['title'] = 'Detail Penjualan';
                    $data['date'] = date('d-m-Y', strtotime($nota->tanggal));
                    $data['related_name'] = $nota->nama_pelanggan ?? 'Umum';
                    $data['payment_type'] = ucfirst($nota->jenis_pembayaran);
                    
                    $data['print_url'] = route('nota.penjualan.print', $nota->id);
                    
                    if (!$isStaff) {
                        $data['additional_info']['grand_total'] = $nota->grand_total;
                        $data['additional_info']['ongkos_kirim'] = $nota->ongkir;
                        $data['additional_info']['subtotal'] = $nota->subtotal;
                    }

                    $items = DB::table('detail_penjualan')
                        ->join('barang', 'detail_penjualan.id_barang', '=', 'barang.id')
                        ->where('detail_penjualan.id_nota_penjualan', $nota->id)
                        ->select('barang.kode_barang', 'barang.nama_barang', 'detail_penjualan.jumlah', 'detail_penjualan.harga_jual as harga', 'detail_penjualan.subtotal')
                        ->get();

                    foreach($items as $item) {
                        $data['items'][] = [
                            'kode_barang' => $item->kode_barang,
                            'nama_barang' => $item->nama_barang,
                            'jumlah' => $item->jumlah,
                            'harga' => $item->harga,
                            'subtotal' => $isStaff ? 0 : $item->subtotal
                        ];
                    }
                }
            }
            // --- KATEGORI 3: Lainnya (Retur, dll) ---
            else {
                $stockMovements = DB::table('kartu_stok')
                    ->join('barang', 'kartu_stok.id_barang', '=', 'barang.id')
                    ->where('kartu_stok.no_referensi', $noNotaRaw) 
                    ->select(
                        'kartu_stok.*',
                        'barang.kode_barang',
                        'barang.nama_barang',
                        'barang.harga_beli',
                        'barang.harga_jual'
                    )
                    ->get();

                if ($stockMovements->count() > 0) {
                    $firstData = $stockMovements->first();
                    $data['date'] = date('d-m-Y', strtotime($firstData->tanggal));
                    
                    if (str_contains($type, 'retur')) {
                        $data['title'] = 'Detail Retur Barang';
                        $data['related_name'] = 'Retur (Beli/Jual)';
                        
                        $returInfo = null;
                        if(str_contains($type, 'retur_beli')) {
                            $returInfo = DB::table('retur_pembelian')->where('no_retur', $noNota)->first();
                            if($returInfo) $data['print_url'] = url('/pembelian/print_retur/' . $noNota); 
                        } else {
                            $returInfo = DB::table('retur_penjualan')->where('no_retur', $noNota)->first();
                            if($returInfo) $data['print_url'] = url('/penjualan/print_retur/' . $noNota); 
                        }
                        
                        if($returInfo) {
                            $data['related_name'] .= ' - Status: ' . ($returInfo->status ?? '-');
                        }

                    } elseif ($type == 'pemusnahan') {
                        $data['title'] = 'Berita Acara Pemusnahan';
                        $data['related_name'] = 'Penghapusan Aset';
                    } else {
                        $data['title'] = 'Penyesuaian Stok';
                        $data['related_name'] = 'Koreksi Admin';
                    }

                    $totalEstimasi = 0;

                    foreach ($stockMovements as $move) {
                        $qty = $move->masuk > 0 ? $move->masuk : $move->keluar;
                        $hargaRef = $move->harga_beli; 
                        $subtotalRef = $qty * $hargaRef;
                        
                        $arah = $move->masuk > 0 ? '(Masuk)' : '(Keluar)';
                        $itemName = $move->nama_barang . ' ' . $arah; 

                        // Special Logic for Returns
                        if (str_contains($type, 'retur_jual')) {
                            if ($move->keluar > 0) {
                                $hargaRef = 0; $subtotalRef = 0;
                                $itemName = $move->nama_barang . ' [Tukar]'; 
                            } else {
                                $itemDetail = DB::table('retur_penjualan')
                                    ->where('no_retur', $noNota)
                                    ->where('id_barang', $move->id_barang)
                                    ->first();

                                if ($itemDetail) {
                                    if ($itemDetail->jenis_retur === 'tukar_barang') {
                                        $hargaRef = 0; $subtotalRef = 0;
                                        $itemName = $move->nama_barang . ' [Tukar]'; 
                                    } elseif ($itemDetail->jenis_retur === 'refund') {
                                        if ($itemDetail->total_refund > 0) {
                                            $subtotalRef = $itemDetail->total_refund;
                                            $hargaRef = $subtotalRef / max($qty, 1);
                                        }
                                        $itemName = $move->nama_barang . ' [Refund]'; 
                                    }
                                }
                            }
                        }

                        $totalEstimasi += $subtotalRef;

                        $data['items'][] = [
                            'kode_barang' => $move->kode_barang,
                            'nama_barang' => $itemName,
                            'jumlah' => $qty,
                            'harga' => $isStaff ? 0 : $hargaRef,
                            'subtotal' => $isStaff ? 0 : $subtotalRef
                        ];
                    }

                    if (!$isStaff) {
                        $data['additional_info']['subtotal'] = $totalEstimasi;
                        $data['additional_info']['grand_total'] = $totalEstimasi;
                    }
                }
            }

        } catch (\Exception $e) {
            $data['items'][] = [
                'kode_barang' => 'ERR',
                'nama_barang' => 'Data tidak dapat dimuat: ' . $e->getMessage(),
                'jumlah' => 0,
                'harga' => 0,
                'subtotal' => 0
            ];
        }

        return response()->json($data);
    }

    public function print(Request $request)
    {
        $barangs = Barang::withTrashed()->orderBy('nama_barang', 'asc')->get();
        $selectedId = $request->barang_id ?? ($barangs->first() ? $barangs->first()->id : null);
        $user = Auth::user();

        $barang = Barang::withTrashed()->find($selectedId);
        
        if(!$barang) {
            return redirect()->back()->with('error', 'Barang tidak ditemukan.');
        }

        $query = DB::table('kartu_stok')->where('id_barang', $selectedId);

        // --- FILTER STAFF (Same as Index) ---
        if ($user->role === 'staff') {
            $query->where(function($q) {
                $q->where('jenis_transaksi', 'penjualan')
                  ->orWhere('jenis_transaksi', 'keluar')
                  ->orWhere(function($sub) {
                      $sub->where(function($t) {
                          $t->whereNull('jenis_transaksi')
                            ->orWhere('jenis_transaksi', '');
                      })->where('keluar', '>', 0);
                  });
            });
        }
        // ------------------------------------

        if ($request->has('search') && $request->search != '') {
            $query->where('no_referensi', 'like', '%' . $request->search . '%');
        }
        if ($request->has('start_date') && $request->start_date != '') {
            $query->whereDate('tanggal', '>=', $request->start_date);
        }
        if ($request->has('end_date') && $request->end_date != '') {
            $query->whereDate('tanggal', '<=', $request->end_date);
        }

        $kartuStok = $query->orderBy('created_at', 'desc')->get();

        return view('print.kartu_stock_print', compact('barang', 'kartuStok', 'request'));
    }
}