@extends('layouts.app')

@section('styles')
<style>
    /* Scrollable table containers */
    .item-table-container { 
        max-height: 400px; 
        overflow-y: auto; 
    }
    .category-table-container { 
        max-height: 250px; 
        overflow-y: auto; 
    }
    
    /* Sticky Header */
    .table thead th { 
        position: sticky; 
        top: 0; 
        background-color: #f8f9fa; 
        z-index: 10; 
    }

    /* Fixed: Standard CSS for removing spinners */
    input[type=number]::-webkit-inner-spin-button, 
    input[type=number]::-webkit-outer-spin-button { 
        -webkit-appearance: none; 
        margin: 0; 
    }

    input[type=number] {
        -moz-appearance: textfield;
        appearance: textfield; 
    }

    /* CUSTOM AUTOCOMPLETE STYLING */
    .autocomplete-wrapper { 
        position: relative; 
        width: 100%; 
    }
    
    .autocomplete-list {
        position: absolute; 
        top: 100%; 
        left: 0; 
        width: 100%; 
        z-index: 1055;
        background: white; 
        border: 1px solid #ced4da; 
        border-top: none;
        border-bottom-left-radius: 0.375rem; 
        border-bottom-right-radius: 0.375rem;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); 
        max-height: 200px; 
        overflow-y: auto; 
        display: none;
    }

    .autocomplete-item { 
        padding: 0.5rem 0.75rem; 
        cursor: pointer; 
        font-size: 1rem; 
        color: #212529; 
        transition: background-color 0.15s ease-in-out; 
    }

    .autocomplete-item:hover { 
        background-color: #e9ecef; 
    }
</style>
@endsection

@section('content')
    <div class="container-fluid">
        
        {{-- DATA HOLDERS --}}
        <div id="category-data" data-categories="{{ $allKategori->pluck('nama_kategori') }}" style="display: none;"></div>
        {{-- Hidden Flash Data for JS --}}
        <div id="flash-message" 
             data-success="{{ session('success') }}" 
             data-error="{{ session('error') }}"
             data-validation-error="{{ $errors->any() ? $errors->first() : '' }}"
             style="display: none;">
        </div>

        <h4 class="text-center mb-4">Master Barang & Kategori</h4>
        
        {{-- ALERT BOOTSTRAP --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        
        {{-- 1. DAFTAR BARANG TABLE --}}
        <div class="card shadow-sm mb-5">
            <div class="card-header bg-white d-flex align-items-center">
                <h5 class="mb-0 me-3">Daftar Barang {{ $showTrashBarang ? '(Sampah)' : '' }}</h5>
                
                {{-- TOMBOL HANYA UNTUK OWNER --}}
                @if(Auth::user()->role === 'owner')
                    @if(!$showTrashBarang)
                        <button class="btn btn-sm btn-outline-secondary me-2 p-0 px-2" style="font-size: 1.2rem;" data-bs-toggle="modal" data-bs-target="#addBarangModal" title="Tambah Barang">
                            <i class="bi bi-plus-lg"></i>
                        </button>
                        <a href="{{ route('master.barang', array_merge(request()->query(), ['status_barang' => 'trash'])) }}" class="btn btn-sm btn-outline-danger me-2" title="Lihat Sampah Barang">
                            <i class="bi bi-trash"></i> Sampah
                        </a>
                    @else
                        <a href="{{ route('master.barang', array_merge(request()->except('status_barang'))) }}" class="btn btn-sm btn-outline-primary me-2" title="Kembali ke Aktif">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    @endif
                @endif

                <form action="{{ route('master.barang') }}" method="GET" class="input-group w-auto flex-grow-1">
                    @if($showTrashBarang) <input type="hidden" name="status_barang" value="trash"> @endif
                    @if($showTrashKategori) <input type="hidden" name="status_kategori" value="trash"> @endif
                    @if(request('kategori_page')) <input type="hidden" name="kategori_page" value="{{ request('kategori_page') }}"> @endif
                    
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="search_barang" class="form-control border-start-0" placeholder="Cari barang..." value="{{ request('search_barang') }}">
                </form>
            </div>
            
            <div class="card-body p-0">
                <div class="table-responsive item-table-container">
                    <table class="table table-bordered table-striped mb-0">
                        <thead>
                            <tr>
                                <th style="width: 10%;">Kode</th>
                                <th style="width: 25%;">Nama</th>
                                <th style="width: 15%;">Kategori</th>
                                <th style="width: 15%;">Harga Beli</th>
                                <th style="width: 15%;">Harga Jual</th>
                                <th style="width: 15%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($barang as $item)
                            <tr>
                                <td>{{ $item->kode_barang }}</td>
                                <td>{{ $item->nama_barang }}</td>
                                <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                                <td>Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    @if($showTrashBarang)
                                        @if(Auth::user()->role === 'owner')
                                        <button type="button" class="btn btn-sm btn-success btn-restore" 
                                           data-url="{{ route('master.barang.restore', $item->id) }}"
                                           data-name="{{ $item->nama_barang }}">
                                           <i class="bi bi-arrow-counterclockwise"></i> Pulihkan
                                        </button>
                                        @endif
                                    @else
                                        @if(Auth::user()->role === 'owner')
                                            <button class="btn btn-sm btn-outline-secondary me-1 btn-edit-barang" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#editBarangModal"
                                                data-id="{{ $item->id }}"
                                                data-kode="{{ $item->kode_barang }}"
                                                data-nama="{{ $item->nama_barang }}"
                                                data-kategori="{{ $item->kategori->nama_kategori ?? '' }}"
                                                data-beli="{{ $item->harga_beli }}"
                                                data-jual="{{ $item->harga_jual }}">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-danger btn-delete" 
                                                data-url="{{ route('master.barang.destroy', $item->id) }}"
                                                data-name="{{ $item->nama_barang }}">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        @else
                                            <span class="text-muted" title="Hanya Owner"><i class="bi bi-lock-fill"></i></span>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center text-muted py-3">Belum ada data barang.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="p-3 border-top d-flex justify-content-center align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ $barang->appends(request()->query())->previousPageUrl() }}" 
                           class="btn btn-sm btn-outline-secondary p-0 px-2 {{ $barang->onFirstPage() ? 'disabled' : '' }}"
                           style="display: flex; align-items: center; justify-content: center; height: 31px;">
                           <i class="bi bi-chevron-left"></i>
                        </a>
                        
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white text-secondary border-end-0">Page</span>
                            <input type="number" 
                                   class="form-control text-center px-1" 
                                   style="width: 50px;" 
                                   value="{{ $barang->currentPage() }}" 
                                   min="1" 
                                   max="{{ $barang->lastPage() }}"
                                   onkeydown="handlePageJump(event, 'barang_page')">
                            <span class="input-group-text bg-white text-secondary border-start-0">of {{ $barang->lastPage() }}</span>
                        </div>

                        <a href="{{ $barang->appends(request()->query())->nextPageUrl() }}" 
                           class="btn btn-sm btn-outline-secondary p-0 px-2 {{ $barang->hasMorePages() ? '' : 'disabled' }}"
                           style="display: flex; align-items: center; justify-content: center; height: 31px;">
                           <i class="bi bi-chevron-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- 2. KATEGORI TABLE --}}
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex align-items-center">
                <h5 class="mb-0 me-3">Kategori Barang {{ $showTrashKategori ? '(Sampah)' : '' }}</h5>
                
                @if(Auth::user()->role === 'owner')
                    @if(!$showTrashKategori)
                        <button class="btn btn-sm btn-outline-secondary me-2 p-0 px-2" style="font-size: 1.2rem;" data-bs-toggle="modal" data-bs-target="#addKategoriModal" title="Tambah Kategori">
                            <i class="bi bi-plus-lg"></i>
                        </button>
                        <a href="{{ route('master.barang', array_merge(request()->query(), ['status_kategori' => 'trash'])) }}" class="btn btn-sm btn-outline-danger me-2" title="Lihat Sampah Kategori">
                            <i class="bi bi-trash"></i> Sampah
                        </a>
                    @else
                        <a href="{{ route('master.barang', array_merge(request()->except('status_kategori'))) }}" class="btn btn-sm btn-outline-primary me-2" title="Kembali ke Aktif">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    @endif
                @endif

                <form action="{{ route('master.barang') }}" method="GET" class="input-group w-auto flex-grow-1">
                    @if($showTrashBarang) <input type="hidden" name="status_barang" value="trash"> @endif
                    @if($showTrashKategori) <input type="hidden" name="status_kategori" value="trash"> @endif
                    @if(request('barang_page')) <input type="hidden" name="barang_page" value="{{ request('barang_page') }}"> @endif

                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="search_kategori" class="form-control border-start-0" placeholder="Cari kategori..." value="{{ request('search_kategori') }}">
                </form>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive category-table-container">
                    <table class="table table-bordered table-striped mb-0">
                        <thead>
                            <tr>
                                <th style="width: 20%;">Kode</th>
                                <th style="width: 60%;">Nama Kategori</th>
                                <th style="width: 20%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kategoriList as $kat)
                            <tr>
                                <td>{{ $kat->kode_kategori }}</td>
                                <td>{{ $kat->nama_kategori }}</td>
                                <td class="text-center">
                                    @if($showTrashKategori)
                                        @if(Auth::user()->role === 'owner')
                                        <button type="button" class="btn btn-sm btn-success btn-restore" 
                                           data-url="{{ route('master.kategori.restore', $kat->id) }}"
                                           data-name="{{ $kat->nama_kategori }}">
                                           <i class="bi bi-arrow-counterclockwise"></i> Pulihkan
                                        </button>
                                        @endif
                                    @else
                                        @if(Auth::user()->role === 'owner')
                                            <button class="btn btn-sm btn-outline-secondary me-1 btn-edit-kategori" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#editKategoriModal"
                                                data-id="{{ $kat->id }}"
                                                data-kode="{{ $kat->kode_kategori }}"
                                                data-nama="{{ $kat->nama_kategori }}">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger btn-delete" 
                                                data-url="{{ route('master.kategori.destroy', $kat->id) }}"
                                                data-name="{{ $kat->nama_kategori }}">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        @else
                                            <span class="text-muted" title="Hanya Owner"><i class="bi bi-lock-fill"></i></span>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="text-center text-muted py-3">Belum ada kategori.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-3 border-top d-flex justify-content-center align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ $kategoriList->appends(request()->query())->previousPageUrl() }}" 
                           class="btn btn-sm btn-outline-secondary p-0 px-2 {{ $kategoriList->onFirstPage() ? 'disabled' : '' }}"
                           style="display: flex; align-items: center; justify-content: center; height: 31px;">
                           <i class="bi bi-chevron-left"></i>
                        </a>
                        
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white text-secondary border-end-0">Page</span>
                            <input type="number" 
                                   class="form-control text-center px-1" 
                                   style="width: 50px;" 
                                   value="{{ $kategoriList->currentPage() }}" 
                                   min="1" 
                                   max="{{ $kategoriList->lastPage() }}"
                                   onkeydown="handlePageJump(event, 'kategori_page')">
                            <span class="input-group-text bg-white text-secondary border-start-0">of {{ $kategoriList->lastPage() }}</span>
                        </div>

                        <a href="{{ $kategoriList->appends(request()->query())->nextPageUrl() }}" 
                           class="btn btn-sm btn-outline-secondary p-0 px-2 {{ $kategoriList->hasMorePages() ? '' : 'disabled' }}"
                           style="display: flex; align-items: center; justify-content: center; height: 31px;">
                           <i class="bi bi-chevron-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

    {{-- MODALS SECTION --}}
    
    {{-- 1. ADD BARANG MODAL --}}
    <div class="modal fade" id="addBarangModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Tambah Data Barang</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <form action="{{ route('master.barang.store') }}" method="POST" autocomplete="off" id="addBarangForm">
                    @csrf
                    <div class="modal-body">
                        {{-- HIDDEN AUTO-INCREMENT ID --}}
                        <input type="hidden" name="kode_barang" value="{{ $autoKodeBarang ?? 'BR001' }}">
                        
                        <div class="row mb-3 align-items-center"><label class="col-sm-4 col-form-label">Nama Barang</label><div class="col-sm-8"><input type="text" name="nama_barang" class="form-control" maxlength="50" required></div></div>
                        <div class="row mb-3 align-items-center"><label class="col-sm-4 col-form-label">Kategori</label><div class="col-sm-8"><div class="autocomplete-wrapper"><input type="text" class="form-control" id="add_kategori_input" name="nama_kategori" placeholder="Pilih/Ketik..." required><div id="add_kategori_list" class="autocomplete-list"></div></div></div></div>
                        <div class="row mb-3 align-items-center"><label class="col-sm-4 col-form-label">Harga Beli</label><div class="col-sm-8"><input type="text" name="harga_beli" class="form-control rupiah-input" value="Rp 0" required></div></div>
                        <div class="row mb-3 align-items-center"><label class="col-sm-4 col-form-label">Harga Jual</label><div class="col-sm-8"><input type="text" name="harga_jual" class="form-control rupiah-input" value="Rp 0" required></div></div>
                    </div>
                    <div class="modal-footer"><button type="button" class="btn btn-danger" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-success">Simpan</button></div>
                </form>
            </div>
        </div>
    </div>

    {{-- EDIT BARANG MODAL --}}
    <div class="modal fade" id="editBarangModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Ubah Data Barang</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <form id="editBarangForm" method="POST" autocomplete="off">
                    @csrf @method('PUT')
                    <div class="modal-body">
                        <div class="row mb-3 align-items-center"><label class="col-sm-4 col-form-label">Kode Barang</label><div class="col-sm-8"><input type="text" id="edit_kode_barang" name="kode_barang" class="form-control bg-light" readonly></div></div>
                        <div class="row mb-3 align-items-center"><label class="col-sm-4 col-form-label">Nama Barang</label><div class="col-sm-8"><input type="text" id="edit_nama_barang" name="nama_barang" class="form-control" maxlength="50" required></div></div>
                        <div class="row mb-3 align-items-center"><label class="col-sm-4 col-form-label">Kategori</label><div class="col-sm-8"><div class="autocomplete-wrapper"><input type="text" class="form-control" id="edit_kategori_input" name="nama_kategori" placeholder="Pilih/Ketik..." required><div id="edit_kategori_list" class="autocomplete-list"></div></div></div></div>
                        <div class="row mb-3 align-items-center"><label class="col-sm-4 col-form-label">Harga Beli</label><div class="col-sm-8"><input type="text" id="edit_harga_beli" name="harga_beli" class="form-control rupiah-input" required></div></div>
                        <div class="row mb-3 align-items-center"><label class="col-sm-4 col-form-label">Harga Jual</label><div class="col-sm-8"><input type="text" id="edit_harga_jual" name="harga_jual" class="form-control rupiah-input" required></div></div>
                    </div>
                    <div class="modal-footer"><button type="button" class="btn btn-danger" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-success">Simpan</button></div>
                </form>
            </div>
        </div>
    </div>

    {{-- ADD KATEGORI MODAL --}}
    <div class="modal fade" id="addKategoriModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Tambah Data Kategori</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <form action="{{ route('master.kategori.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        {{-- HIDDEN AUTO-INCREMENT ID --}}
                        <input type="hidden" name="kode_kategori" value="{{ $autoKodeKategori ?? 'K001' }}">
                        <div class="row mb-3 align-items-center"><label class="col-sm-4 col-form-label">Nama Kategori</label><div class="col-sm-8"><input type="text" name="nama_kategori" class="form-control" maxlength="50" required></div></div>
                    </div>
                    <div class="modal-footer"><button type="button" class="btn btn-danger" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-success">Simpan</button></div>
                </form>
            </div>
        </div>
    </div>

    {{-- EDIT KATEGORI MODAL --}}
    <div class="modal fade" id="editKategoriModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Ubah Data Kategori</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <form id="editKategoriForm" method="POST">
                    @csrf @method('PUT')
                    <div class="modal-body">
                        <div class="row mb-3 align-items-center"><label class="col-sm-4 col-form-label">Kode Kategori</label><div class="col-sm-8"><input type="text" id="edit_kode_kategori" name="kode_kategori" class="form-control bg-light" readonly></div></div>
                        <div class="row mb-3 align-items-center"><label class="col-sm-4 col-form-label">Nama Kategori</label><div class="col-sm-8"><input type="text" id="edit_input_nama_kategori" name="nama_kategori" class="form-control" maxlength="50" required></div></div>
                    </div>
                    <div class="modal-footer"><button type="button" class="btn btn-danger" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-success">Simpan</button></div>
                </form>
            </div>
        </div>
    </div>

    {{-- NOTIFICATION MODALS --}}
    
    <div class="modal fade" id="deleteWarningModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content text-center p-4">
                <div class="mb-3"><i class="bi bi-exclamation-circle text-danger" style="font-size: 3rem;"></i></div>
                <h5 class="fw-bold mb-2">Hapus Data?</h5>
                <p class="text-muted small mb-4">Apakah anda yakin ingin menghapus data ini? Data akan dipindahkan ke sampah.</p>
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tidak</button>
                    <form id="deleteForm" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="restoreWarningModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content text-center p-4">
                <div class="mb-3"><i class="bi bi-arrow-counterclockwise text-success" style="font-size: 3rem;"></i></div>
                <h5 class="fw-bold mb-2">Pulihkan Data?</h5>
                <p class="text-muted small mb-4">Kembalikan data ini ke daftar aktif?</p>
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tidak</button>
                    <a href="#" id="restoreLink" class="btn btn-success text-white">Ya, Pulihkan</a>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">Berhasil!</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 text-center">
                    <i class="bi bi-check-circle-fill text-success fs-1 mb-3 d-block"></i>
                    <h5 class="mb-3">Data berhasil diproses!</h5>
                    <p class="text-muted" id="successMessageText">Perubahan telah disimpan ke database.</p>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="errorModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-danger">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Gagal Menyimpan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center p-4">
                    <i class="bi bi-exclamation-circle-fill text-danger" style="font-size: 3rem;"></i>
                    <p class="mt-3 fw-bold" id="errorMessageText"></p>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const flashEl = document.getElementById('flash-message');
        if(flashEl) {
            const successMsg = flashEl.getAttribute('data-success');
            const errorMsg = flashEl.getAttribute('data-error');
            const validationError = flashEl.getAttribute('data-validation-error');

            if (successMsg) {
                document.getElementById('successMessageText').textContent = successMsg;
                new bootstrap.Modal(document.getElementById('successModal')).show();
            }
            if (errorMsg) {
                document.getElementById('errorMessageText').textContent = errorMsg;
                new bootstrap.Modal(document.getElementById('errorModal')).show();
            }
            if (validationError) {
                document.getElementById('errorMessageText').textContent = validationError;
                new bootstrap.Modal(document.getElementById('errorModal')).show();
            }
        }

        const rupiahInputs = document.querySelectorAll('.rupiah-input');
        rupiahInputs.forEach(input => {
            if (!input.value) {
                input.value = "Rp 0";
            } else {
                input.value = formatRupiah(input.value);
            }
            input.addEventListener('keyup', function(e) { this.value = formatRupiah(this.value); });
            input.addEventListener('focus', function(e) { if (this.value === '' || this.value === 'Rp ') { this.value = "Rp 0"; } });
        });
    });

    function formatRupiah(angka, prefix = 'Rp. ') {
        var number_string = angka.toString().replace(/[^,\d]/g, '');
        if(number_string.includes(',')) number_string = number_string.split(',')[0];
        var intVal = parseInt(number_string);
        if (isNaN(intVal)) intVal = 0;
        number_string = intVal.toString();
        var split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiah = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);
        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }
        rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
        return prefix + rupiah;
    }

    function cleanRupiah(str) { return str.replace(/[^0-9]/g, ''); }

    var categoryDataEl = document.getElementById('category-data');
    var allCategories = categoryDataEl ? JSON.parse(categoryDataEl.getAttribute('data-categories')) : [];

    function setupAutocomplete(inputId, listId) {
        const input = document.getElementById(inputId);
        const list = document.getElementById(listId);
        if(!input || !list) return;
        function renderList(filterText = '') {
            list.innerHTML = '';
            const filtered = allCategories.filter(cat => cat.toLowerCase().includes(filterText.toLowerCase()));
            if (filtered.length === 0) { list.style.display = 'none'; return; }
            filtered.forEach(cat => {
                const item = document.createElement('div');
                item.classList.add('autocomplete-item');
                item.textContent = cat;
                item.addEventListener('click', function() { input.value = cat; list.style.display = 'none'; });
                list.appendChild(item);
            });
            list.style.display = 'block';
        }
        input.addEventListener('click', function() { renderList(input.value); });
        input.addEventListener('input', function() { renderList(input.value); });
        document.addEventListener('click', function(e) { if (!input.contains(e.target) && !list.contains(e.target)) { list.style.display = 'none'; } });
    }
    setupAutocomplete('add_kategori_input', 'add_kategori_list');
    setupAutocomplete('edit_kategori_input', 'edit_kategori_list');

    const editBarangBtns = document.querySelectorAll('.btn-edit-barang');
    editBarangBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            document.getElementById('edit_kode_barang').value = this.getAttribute('data-kode');
            document.getElementById('edit_nama_barang').value = this.getAttribute('data-nama');
            document.getElementById('edit_kategori_input').value = this.getAttribute('data-kategori'); 
            let intBeli = parseInt(this.getAttribute('data-beli'));
            let intJual = parseInt(this.getAttribute('data-jual'));
            document.getElementById('edit_harga_beli').value = formatRupiah(intBeli);
            document.getElementById('edit_harga_jual').value = formatRupiah(intJual);
            document.getElementById('editBarangForm').action = '/master_barang/' + id;
        });
    });

    const editKategoriBtns = document.querySelectorAll('.btn-edit-kategori');
    editKategoriBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            document.getElementById('edit_kode_kategori').value = this.getAttribute('data-kode');
            document.getElementById('edit_input_nama_kategori').value = this.getAttribute('data-nama');
            document.getElementById('editKategoriForm').action = '/master_kategori/' + id;
        });
    });

    const forms = ['addBarangForm', 'editBarangForm'];
    forms.forEach(formId => {
        const form = document.getElementById(formId);
        if (form) {
            form.addEventListener('submit', function(e) {
                const beliInput = form.querySelector('input[name="harga_beli"]');
                const jualInput = form.querySelector('input[name="harga_jual"]');
                const hargaBeli = parseInt(cleanRupiah(beliInput.value)) || 0;
                const hargaJual = parseInt(cleanRupiah(jualInput.value)) || 0;
                if (hargaJual <= hargaBeli) {
                    e.preventDefault();
                    document.getElementById('errorMessageText').textContent = "Harga Jual harus lebih besar dari Harga Beli!";
                    new bootstrap.Modal(document.getElementById('errorModal')).show();
                    return false;
                }
                const priceInputs = form.querySelectorAll('.rupiah-input');
                priceInputs.forEach(input => { input.value = cleanRupiah(input.value); });
            });
        }
    });

    document.body.addEventListener('click', function(e) {
        if (e.target.closest('.btn-delete')) {
            e.preventDefault();
            const btn = e.target.closest('.btn-delete');
            document.getElementById('deleteForm').action = btn.getAttribute('data-url');
            new bootstrap.Modal(document.getElementById('deleteWarningModal')).show();
        }
    });

    document.body.addEventListener('click', function(e) {
        if (e.target.closest('.btn-restore')) {
            e.preventDefault();
            const btn = e.target.closest('.btn-restore');
            document.getElementById('restoreLink').href = btn.getAttribute('data-url');
            new bootstrap.Modal(document.getElementById('restoreWarningModal')).show();
        }
    });

    function handlePageJump(event, paramName) {
        if (event.key === 'Enter') {
            event.preventDefault(); 
            const page = event.target.value;
            const url = new URL(window.location.href);
            url.searchParams.set(paramName, page);
            window.location.href = url.toString();
        }
    }
</script>
@endsection