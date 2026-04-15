@extends('layouts.app')

@section('styles')
<style>
    .customer-table-container {
        max-height: 500px; 
        overflow-y: auto;  
        border: 1px solid #dee2e6;
        border-radius: 0.25rem;
        background-color: #f8f9fa; 
    }
    .table thead th {
        position: sticky; top: 0; background-color: #f8f9fa; z-index: 10;
        text-align: left !important; vertical-align: middle;
    }
    .table tbody td { vertical-align: middle; background-color: #ffffff; }

    input[type=number]::-webkit-inner-spin-button, 
    input[type=number]::-webkit-outer-spin-button { 
        -webkit-appearance: none; 
        margin: 0; 
    }
    input[type=number] {
        -moz-appearance: textfield;
        appearance: textfield;
    }
</style>
@endsection

@section('content')
    <div class="container-fluid">
        
        <div id="flash-message" data-success="{{ session('success') }}" data-error="{{ session('error') }}" style="display: none;"></div>
        @if($errors->any())
            <div id="validation-error" data-message="{{ $errors->first() }}" style="display: none;"></div>
        @endif

        <h4 class="text-center mb-4">Master Pelanggan</h4>
        
        <div class="d-flex justify-content-between align-items-center mb-2">
            <div>
                @if(!$showTrash)
                    @if(Auth::user()->role === 'owner')
                    <button class="btn btn-sm btn-outline-secondary me-2 p-0 px-2" style="font-size: 1.2rem;" data-bs-toggle="modal" data-bs-target="#addPelangganModal" title="Tambah Pelanggan">
                        <i class="bi bi-plus-lg"></i>
                    </button>
                    <a href="{{ route('master.pelanggan', ['status' => 'trash']) }}" class="btn btn-sm btn-outline-danger me-2" title="Lihat Sampah">
                        <i class="bi bi-trash"></i> Sampah
                    </a>
                    @endif
                    <span class="fw-bold">Daftar Pelanggan</span>
                @else
                     @if(Auth::user()->role === 'owner')
                     <a href="{{ route('master.pelanggan') }}" class="btn btn-sm btn-outline-primary me-2" title="Kembali ke Aktif">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    @endif
                    <span class="fw-bold">Daftar Pelanggan (Sampah)</span>
                @endif
            </div>

            <form action="{{ route('master.pelanggan') }}" method="GET" class="input-group w-auto" style="width: 300px;">
                @if($showTrash) <input type="hidden" name="status" value="trash"> @endif
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control border-start-0" placeholder="Cari pelanggan..." value="{{ request('search') }}">
            </form>
        </div>

        <div class="table-responsive customer-table-container">
            <table class="table table-bordered table-striped mb-0">
                <thead>
                    <tr>
                        <th style="width: 10%;">Kode</th>
                        <th style="width: 20%;">Nama Pelanggan</th>
                        <th style="width: 15%;">Alamat</th>
                        <th style="width: 25%;">Email</th>
                        <th style="width: 15%;">Telepon</th>
                        <th style="width: 15%;" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pelanggan as $cust)
                    <tr>
                        <td>{{ $cust->kode_pelanggan }}</td>
                        <td>{{ $cust->nama_pelanggan }}</td>
                        <td>{{ $cust->alamat }}</td>
                        <td>{{ $cust->email }}</td>
                        <td>{{ $cust->kontak }}</td>
                        <td class="text-center">
                            @if($showTrash)
                                @if(Auth::user()->role === 'owner')
                                <button type="button" class="btn btn-sm btn-success btn-restore" 
                                    data-url="{{ route('master.pelanggan.restore', $cust->id) }}"
                                    data-name="{{ $cust->nama_pelanggan }}">
                                    <i class="bi bi-arrow-counterclockwise"></i> Pulihkan
                                </button>
                                @endif
                            @else
                                @if(Auth::user()->role === 'owner')
                                    <button class="btn btn-sm btn-outline-secondary me-1 btn-edit-pelanggan"
                                        data-bs-toggle="modal" data-bs-target="#editPelangganModal"
                                        data-id="{{ $cust->id }}"
                                        data-kode="{{ $cust->kode_pelanggan }}"
                                        data-nama="{{ $cust->nama_pelanggan }}"
                                        data-alamat="{{ $cust->alamat }}"
                                        data-email="{{ $cust->email }}"
                                        data-telepon="{{ $cust->kontak }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-delete"
                                        data-url="{{ route('master.pelanggan.destroy', $cust->id) }}"
                                        data-name="{{ $cust->nama_pelanggan }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                @else
                                    <span class="text-muted" title="Akses Terbatas"><i class="bi bi-lock-fill"></i></span>
                                @endif
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data pelanggan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="p-3 border-top d-flex justify-content-center align-items-center">
            <div class="d-flex align-items-center gap-2">
                <a href="{{ $pelanggan->appends(request()->query())->previousPageUrl() }}" class="btn btn-sm btn-outline-secondary p-0 px-2 {{ $pelanggan->onFirstPage() ? 'disabled' : '' }}" style="display: flex; align-items: center; justify-content: center; height: 31px;"><i class="bi bi-chevron-left"></i></a>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white text-secondary border-end-0">Page</span>
                    <input type="number" class="form-control text-center px-1" style="width: 50px;" value="{{ $pelanggan->currentPage() }}" min="1" max="{{ $pelanggan->lastPage() }}" onkeydown="handlePageJump(event)">
                    <span class="input-group-text bg-white text-secondary border-start-0">of {{ $pelanggan->lastPage() }}</span>
                </div>
                <a href="{{ $pelanggan->appends(request()->query())->nextPageUrl() }}" class="btn btn-sm btn-outline-secondary p-0 px-2 {{ $pelanggan->hasMorePages() ? '' : 'disabled' }}" style="display: flex; align-items: center; justify-content: center; height: 31px;"><i class="bi bi-chevron-right"></i></a>
            </div>
        </div>
    </div>

    {{-- 1. ADD PELANGGAN MODAL --}}
    <div class="modal fade" id="addPelangganModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Tambah Data Pelanggan</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <form action="{{ route('master.pelanggan.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        {{-- HIDDEN AUTO-INCREMENT ID --}}
                        <input type="hidden" name="kode_pelanggan" value="{{ $autoKodePelanggan }}">
                        
                        <div class="row mb-3 align-items-center"><label class="col-sm-4 col-form-label">Nama Pelanggan<span class="text-danger">*</span></label><div class="col-sm-8"><input type="text" name="nama_pelanggan" class="form-control" placeholder="Masukan Nama" maxlength="50" required></div></div>
                        <div class="row mb-3 align-items-center"><label class="col-sm-4 col-form-label">Alamat<span class="text-danger">*</span></label><div class="col-sm-8"><textarea name="alamat" class="form-control" rows="2" placeholder="Alamat lengkap..." maxlength="100" required></textarea></div></div>
                        <div class="row mb-3 align-items-center"><label class="col-sm-4 col-form-label">Email</label><div class="col-sm-8"><input type="email" name="email" class="form-control" placeholder="email@contoh.com" maxlength="50"></div></div>
                        <div class="row mb-3 align-items-center"><label class="col-sm-4 col-form-label">No. Telepon<span class="text-danger">*</span></label><div class="col-sm-8"><input type="text" name="kontak" class="form-control" placeholder="081xxx" maxlength="20" required></div></div>
                    </div>
                    <div class="modal-footer"><button type="button" class="btn btn-danger" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-success">Simpan</button></div>
                </form>
            </div>
        </div>
    </div>

    {{-- EDIT PELANGGAN MODAL --}}
    <div class="modal fade" id="editPelangganModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Ubah Data Pelanggan</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <form id="editPelangganForm" method="POST">
                    @csrf @method('PUT')
                    <div class="modal-body">
                        <div class="row mb-3 align-items-center"><label class="col-sm-4 col-form-label">Kode Pelanggan</label><div class="col-sm-8"><input type="text" id="edit_kode" name="kode_pelanggan" class="form-control bg-light" readonly></div></div>
                        <div class="row mb-3 align-items-center"><label class="col-sm-4 col-form-label">Nama Pelanggan<span class="text-danger">*</span></label><div class="col-sm-8"><input type="text" id="edit_nama" name="nama_pelanggan" class="form-control" maxlength="50" required></div></div>
                        <div class="row mb-3 align-items-center"><label class="col-sm-4 col-form-label">Alamat<span class="text-danger">*</span></label><div class="col-sm-8"><textarea id="edit_alamat" name="alamat" class="form-control" rows="2" maxlength="100" required></textarea></div></div>
                        <div class="row mb-3 align-items-center"><label class="col-sm-4 col-form-label">Email</label><div class="col-sm-8"><input type="email" id="edit_email" name="email" class="form-control" maxlength="50"></div></div>
                        <div class="row mb-3 align-items-center"><label class="col-sm-4 col-form-label">No. Telepon<span class="text-danger">*</span></label><div class="col-sm-8"><input type="text" id="edit_telepon" name="kontak" class="form-control" maxlength="20" required></div></div>
                    </div>
                    <div class="modal-footer"><button type="button" class="btn btn-danger" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-success">Simpan</button></div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deleteWarningModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content text-center p-4">
                <div class="mb-3"><i class="bi bi-exclamation-circle text-danger" style="font-size: 3rem;"></i></div>
                <h5 class="fw-bold mb-2">Hapus Data?</h5>
                <p class="text-muted small mb-4">Apakah anda yakin ingin menghapus data pelanggan ini? Data akan dipindahkan ke sampah.</p>
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-light" data-bs-dismiss=\"modal\">Tidak</button>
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
                <p class="text-muted small mb-4">Kembalikan data pelanggan ini ke daftar aktif?</p>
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
                <div class="modal-header bg-success text-white"><h5 class="modal-title">Berhasil!</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
                <div class="modal-body p-4 text-center">
                    <i class="bi bi-check-circle-fill text-success fs-1 mb-3 d-block"></i>
                    <h5 class="mb-3">Berhasil!</h5><p class="text-muted" id="successMessageText">Data berhasil diproses.</p>
                </div>
                <div class="modal-footer justify-content-center"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button></div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="errorModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-danger">
                <div class="modal-header bg-danger text-white"><h5 class="modal-title">Gagal Menyimpan</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
                <div class="modal-body text-center p-4">
                    <i class="bi bi-exclamation-circle-fill text-danger" style="font-size: 3rem;"></i>
                    <p class="mt-3 fw-bold" id="errorMessageText"></p>
                </div>
                <div class="modal-footer justify-content-center"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button></div>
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
            const validationErrorEl = document.getElementById('validation-error');
            if (successMsg) { document.getElementById('successMessageText').textContent = successMsg; new bootstrap.Modal(document.getElementById('successModal')).show(); }
            if (errorMsg) { document.getElementById('errorMessageText').textContent = errorMsg; new bootstrap.Modal(document.getElementById('errorModal')).show(); }
            if (validationErrorEl) { document.getElementById('errorMessageText').textContent = validationErrorEl.getAttribute('data-message'); new bootstrap.Modal(document.getElementById('errorModal')).show(); }
        }
        const phoneInputs = document.querySelectorAll('input[name="kontak"]');
        phoneInputs.forEach(input => {
            input.addEventListener('keydown', function(event) {
                const key = event.key;
                if (['Backspace', 'Delete', 'Tab', 'ArrowLeft', 'ArrowRight', 'Enter'].includes(key)) return;
                if (!/^[0-9\+\-\ \(\)]$/.test(key)) event.preventDefault();
            });
        });
    });

    document.body.addEventListener('click', function(e) {
        if (e.target.closest('.btn-delete')) {
            e.preventDefault();
            document.getElementById('deleteForm').action = e.target.closest('.btn-delete').getAttribute('data-url');
            new bootstrap.Modal(document.getElementById('deleteWarningModal')).show();
        }
    });

    document.body.addEventListener('click', function(e) {
        if (e.target.closest('.btn-restore')) {
            e.preventDefault();
            document.getElementById('restoreLink').href = e.target.closest('.btn-restore').getAttribute('data-url');
            new bootstrap.Modal(document.getElementById('restoreWarningModal')).show();
        }
    });

    const editBtns = document.querySelectorAll('.btn-edit-pelanggan');
    editBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('edit_kode').value = this.getAttribute('data-kode');
            document.getElementById('edit_nama').value = this.getAttribute('data-nama');
            document.getElementById('edit_alamat').value = this.getAttribute('data-alamat');
            document.getElementById('edit_email').value = this.getAttribute('data-email');
            document.getElementById('edit_telepon').value = this.getAttribute('data-telepon');
            document.getElementById('editPelangganForm').action = '/master_pelanggan/' + this.getAttribute('data-id');
        });
    });

    function handlePageJump(event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            const url = new URL(window.location.href);
            url.searchParams.set('page', event.target.value); 
            window.location.href = url.toString();
        }
    }
</script>
@endsection