@extends('layouts.app')

@section('styles')
<style>
    .supplier-table-container {
        max-height: 500px; overflow-y: auto;  
        border: 1px solid #dee2e6; border-radius: 0.25rem; background-color: #f8f9fa; 
    }
    .table thead th {
        position: sticky; top: 0; background-color: #f8f9fa; z-index: 10;
        text-align: left !important; vertical-align: middle;
    }
    .table tbody td { vertical-align: middle; background-color: #ffffff; }

    /* Remove Spinners from Number Inputs */
    /* Chrome, Safari, Edge, Opera */
    input[type=number]::-webkit-inner-spin-button, 
    input[type=number]::-webkit-outer-spin-button { 
        -webkit-appearance: none; 
        margin: 0; 
    }
    /* Firefox */
    input[type=number] {
        -moz-appearance: textfield;
        appearance: textfield;
    }
</style>
@endsection

@section('content')
    <div class="container-fluid">
        
        {{-- Hidden Flash Data --}}
        <div id="flash-message" data-success="{{ session('success') }}" data-error="{{ session('error') }}" style="display: none;"></div>
        {{-- Validation Errors --}}
        @if($errors->any())
            <div id="validation-error" data-message="{{ $errors->first() }}" style="display: none;"></div>
        @endif

        <h4 class="text-center mb-4">Master Supplier</h4>
        
        <div class="d-flex justify-content-between align-items-center mb-2">
            <div>
                @if(!$showTrash)
                    <button class="btn btn-sm btn-outline-secondary me-2 p-0 px-2" style="font-size: 1.2rem;" data-bs-toggle="modal" data-bs-target="#addSupplierModal" title="Tambah Supplier">
                        <i class="bi bi-plus-lg"></i>
                    </button>
                    <a href="{{ route('master.supplier', ['status' => 'trash']) }}" class="btn btn-sm btn-outline-danger me-2" title="Lihat Sampah">
                        <i class="bi bi-trash"></i> Sampah
                    </a>
                    <span class="fw-bold">Daftar Supplier</span>
                @else
                    <a href="{{ route('master.supplier') }}" class="btn btn-sm btn-outline-primary me-2" title="Kembali ke Aktif">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <span class="fw-bold">Daftar Supplier (Sampah)</span>
                @endif
            </div>
            
            <form action="{{ route('master.supplier') }}" method="GET" class="input-group w-auto" style="width: 300px;">
                @if($showTrash) <input type="hidden" name="status" value="trash"> @endif
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control border-start-0" placeholder="Cari supplier..." value="{{ request('search') }}">
            </form>
        </div>

        <div class="table-responsive supplier-table-container">
            <table class="table table-bordered table-striped mb-0">
                <thead>
                    <tr>
                        <th style="width: 10%;">Kode</th>
                        <th style="width: 20%;">Nama Supplier</th>
                        <th style="width: 15%;">Alamat</th>
                        <th style="width: 15%;">Telepon</th>
                        <th style="width: 25%;">Catatan</th>
                        <th style="width: 15%;" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($supplier as $sup)
                    <tr>
                        <td>{{ $sup->kode_supplier }}</td>
                        <td>{{ $sup->nama_supplier }}</td>
                        <td>{{ $sup->alamat }}</td>
                        <td>{{ $sup->kontak }}</td>
                        <td>{{ $sup->catatan }}</td>
                        <td class="text-center">
                            @if($showTrash)
                                {{-- RESTORE BUTTON (With Modal Trigger) --}}
                                <button type="button" class="btn btn-sm btn-success btn-restore" 
                                    data-url="{{ route('master.supplier.restore', $sup->id) }}"
                                    data-name="{{ $sup->nama_supplier }}">
                                    <i class="bi bi-arrow-counterclockwise"></i> Pulihkan
                                </button>
                            @else
                                {{-- NORMAL BUTTONS --}}
                                <button class="btn btn-sm btn-outline-secondary me-1 btn-edit-supplier"
                                    data-bs-toggle="modal" data-bs-target="#editSupplierModal"
                                    data-id="{{ $sup->id }}"
                                    data-kode="{{ $sup->kode_supplier }}"
                                    data-nama="{{ $sup->nama_supplier }}"
                                    data-alamat="{{ $sup->alamat }}"
                                    data-telepon="{{ $sup->kontak }}"
                                    data-catatan="{{ $sup->catatan }}">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger btn-delete"
                                    data-url="{{ route('master.supplier.destroy', $sup->id) }}"
                                    data-name="{{ $sup->nama_supplier }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data supplier.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{-- PAGINATION --}}
        <div class="p-3 border-top d-flex justify-content-center align-items-center">
            <div class="d-flex align-items-center gap-2">
                <a href="{{ $supplier->appends(request()->query())->previousPageUrl() }}" 
                   class="btn btn-sm btn-outline-secondary p-0 px-2 {{ $supplier->onFirstPage() ? 'disabled' : '' }}"
                   style="display: flex; align-items: center; justify-content: center; height: 31px;">
                   <i class="bi bi-chevron-left"></i>
                </a>
                
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white text-secondary border-end-0">Page</span>
                    <input type="number" 
                           class="form-control text-center px-1" 
                           style="width: 50px;" 
                           value="{{ $supplier->currentPage() }}" 
                           min="1" 
                           max="{{ $supplier->lastPage() }}"
                           onkeydown="handlePageJump(event)">
                    <span class="input-group-text bg-white text-secondary border-start-0">of {{ $supplier->lastPage() }}</span>
                </div>

                <a href="{{ $supplier->appends(request()->query())->nextPageUrl() }}" 
                   class="btn btn-sm btn-outline-secondary p-0 px-2 {{ $supplier->hasMorePages() ? '' : 'disabled' }}"
                   style="display: flex; align-items: center; justify-content: center; height: 31px;">
                   <i class="bi bi-chevron-right"></i>
                </a>
            </div>
        </div>
    </div>

    {{-- MODALS SECTION --}}

    {{-- 1. ADD SUPPLIER MODAL --}}
    <div class="modal fade" id="addSupplierModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Tambah Data Supplier</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <form action="{{ route('master.supplier.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        {{-- HIDDEN AUTO-INCREMENT ID --}}
                        <input type="hidden" name="kode_supplier" value="{{ $autoKodeSupplier }}">
                        
                        <div class="row mb-3 align-items-center">
                            <label class="col-sm-4 col-form-label">Nama Supplier<span class="text-danger">*</span></label>
                            <div class="col-sm-8"><input type="text" name="nama_supplier" class="form-control" placeholder="Masukan Nama Supplier" maxlength="50" required></div>
                        </div>
                        <div class="row mb-3 align-items-center">
                            <label class="col-sm-4 col-form-label">Alamat<span class="text-danger">*</span></label>
                            <div class="col-sm-8"><textarea name="alamat" class="form-control" rows="2" placeholder="Alamat lengkap..." maxlength="100" required></textarea></div>
                        </div>
                        <div class="row mb-3 align-items-center">
                            <label class="col-sm-4 col-form-label">Telepon<span class="text-danger">*</span></label>
                            <div class="col-sm-8"><input type="text" name="kontak" class="form-control" placeholder="081xxx" maxlength="20" required></div>
                        </div>
                        <div class="row mb-3 align-items-center">
                            <label class="col-sm-4 col-form-label">Catatan</label>
                            <div class="col-sm-8"><input type="text" name="catatan" class="form-control" placeholder="Contoh: Supplier Kabel" maxlength="200"></div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- EDIT SUPPLIER MODAL --}}
    <div class="modal fade" id="editSupplierModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Ubah Data Supplier</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="editSupplierForm" method="POST">
                    @csrf @method('PUT')
                    <div class="modal-body">
                        <div class="row mb-3 align-items-center">
                            <label class="col-sm-4 col-form-label">Kode Supplier</label>
                            <div class="col-sm-8"><input type="text" id="edit_kode" name="kode_supplier" class="form-control bg-light" readonly></div>
                        </div>
                        <div class="row mb-3 align-items-center">
                            <label class="col-sm-4 col-form-label">Nama Supplier<span class="text-danger">*</span></label>
                            <div class="col-sm-8"><input type="text" id="edit_nama" name="nama_supplier" class="form-control" maxlength="50" required></div>
                        </div>
                        <div class="row mb-3 align-items-center">
                            <label class="col-sm-4 col-form-label">Alamat<span class="text-danger">*</span></label>
                            <div class="col-sm-8"><textarea id="edit_alamat" name="alamat" class="form-control" rows="2" maxlength="100" required></textarea></div>
                        </div>
                        <div class="row mb-3 align-items-center">
                            <label class="col-sm-4 col-form-label">Telepon<span class="text-danger">*</span></label>
                            <div class="col-sm-8"><input type="text" id="edit_telepon" name="kontak" class="form-control" maxlength="20" required></div>
                        </div>
                        <div class="row mb-3 align-items-center">
                            <label class="col-sm-4 col-form-label">Catatan</label>
                            <div class="col-sm-8"><input type="text" id="edit_catatan" name="catatan" class="form-control" maxlength="200"></div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- 2. NOTIFICATION & WARNING MODALS --}}

    {{-- Delete Warning Modal --}}
    <div class="modal fade" id="deleteWarningModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content text-center p-4">
                <div class="mb-3">
                    <i class="bi bi-exclamation-circle text-danger" style="font-size: 3rem;"></i>
                </div>
                <h5 class="fw-bold mb-2">Hapus Data?</h5>
                <p class="text-muted small mb-4">Apakah anda yakin ingin menghapus data supplier ini? Data akan dipindahkan ke sampah.</p>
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

    {{-- Restore Warning Modal --}}
    <div class="modal fade" id="restoreWarningModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content text-center p-4">
                <div class="mb-3">
                    <i class="bi bi-arrow-counterclockwise text-success" style="font-size: 3rem;"></i>
                </div>
                <h5 class="fw-bold mb-2">Pulihkan Data?</h5>
                <p class="text-muted small mb-4">Kembalikan data supplier ini ke daftar aktif?</p>
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tidak</button>
                    <a href="#" id="restoreLink" class="btn btn-success text-white">Ya, Pulihkan</a>
                </div>
            </div>
        </div>
    </div>

    {{-- Success Modal --}}
    <div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">Berhasil!</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 text-center">
                    <i class="bi bi-check-circle-fill text-success fs-1 mb-3 d-block"></i>
                    <h5 class="mb-3">Berhasil!</h5>
                    <p class="text-muted" id="successMessageText">Data berhasil diproses.</p>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Error Modal --}}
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
        // --- 1. HANDLE FLASH MESSAGES ---
        const flashEl = document.getElementById('flash-message');
        if(flashEl) {
            const successMsg = flashEl.getAttribute('data-success');
            const errorMsg = flashEl.getAttribute('data-error');
            const validationErrorEl = document.getElementById('validation-error');

            if (successMsg) {
                document.getElementById('successMessageText').textContent = successMsg;
                new bootstrap.Modal(document.getElementById('successModal')).show();
            }
            if (errorMsg) {
                document.getElementById('errorMessageText').textContent = errorMsg;
                new bootstrap.Modal(document.getElementById('errorModal')).show();
            }
            if (validationErrorEl) {
                document.getElementById('errorMessageText').textContent = validationErrorEl.getAttribute('data-message');
                new bootstrap.Modal(document.getElementById('errorModal')).show();
            }
        }

        // --- 2. PHONE FORMAT ---
        const phoneInputs = document.querySelectorAll('input[name="kontak"]');
        phoneInputs.forEach(input => {
            input.addEventListener('keydown', function(event) {
                const key = event.key;
                if (['Backspace', 'Delete', 'Tab', 'ArrowLeft', 'ArrowRight', 'Enter'].includes(key)) return;
                if (!/^[0-9\+\-\ \(\)]$/.test(key)) event.preventDefault();
            });
        });
    });

    // --- 3. HANDLE DELETE CLICK ---
    document.body.addEventListener('click', function(e) {
        if (e.target.closest('.btn-delete')) {
            e.preventDefault();
            const btn = e.target.closest('.btn-delete');
            const url = btn.getAttribute('data-url');
            
            document.getElementById('deleteForm').action = url;
            new bootstrap.Modal(document.getElementById('deleteWarningModal')).show();
        }
    });

    // --- 4. HANDLE RESTORE CLICK ---
    document.body.addEventListener('click', function(e) {
        if (e.target.closest('.btn-restore')) {
            e.preventDefault();
            const btn = e.target.closest('.btn-restore');
            const url = btn.getAttribute('data-url');
            
            document.getElementById('restoreLink').href = url;
            new bootstrap.Modal(document.getElementById('restoreWarningModal')).show();
        }
    });

    // --- 5. EDIT MODAL LOGIC ---
    const editBtns = document.querySelectorAll('.btn-edit-supplier');
    editBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            document.getElementById('edit_kode').value = this.getAttribute('data-kode');
            document.getElementById('edit_nama').value = this.getAttribute('data-nama');
            document.getElementById('edit_alamat').value = this.getAttribute('data-alamat');
            document.getElementById('edit_telepon').value = this.getAttribute('data-telepon');
            document.getElementById('edit_catatan').value = this.getAttribute('data-catatan');
            document.getElementById('editSupplierForm').action = '/master_supplier/' + id;
        });
    });

    function handlePageJump(event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            const page = event.target.value;
            const url = new URL(window.location.href);
            url.searchParams.set('page', page); 
            window.location.href = url.toString();
        }
    }
</script>
@endsection