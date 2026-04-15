@extends('layouts.app')

@section('styles')
<style>
    /* Card Styles */
    .dashboard-card {
        color: white;
        border-radius: 0.8rem;
        padding: 1rem;
        height: 100%;
        min-height: 140px; 
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        transition: transform 0.2s, box-shadow 0.2s;
        position: relative;
        overflow: hidden;
    }
    .dashboard-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 15px rgba(0,0,0,0.15);
    }
    
    .card-clickable { cursor: pointer; }
    .card-clickable:hover { filter: brightness(1.08); }
    .card-clickable::after {
        content: "Klik detail";
        position: absolute;
        bottom: 8px;
        font-size: 0.7rem;
        opacity: 0.8;
    }

    .card-num { font-size: 2rem; font-weight: 700; margin-bottom: 0.2rem; }
    .card-label { font-size: 0.85rem; font-weight: 500; opacity: 0.95; line-height: 1.2; }
    
    /* Colors */
    .bg-green { background: linear-gradient(135deg, #28a745, #218838); }
    .bg-blue { background: linear-gradient(135deg, #0d6efd, #0b5ed7); }
    .bg-purple { background: linear-gradient(135deg, #6f42c1, #6610f2); }
    .bg-red { background: linear-gradient(135deg, #dc3545, #c82333); }
    .bg-orange { background: linear-gradient(135deg, #fd7e14, #e36a09); }
    .bg-yellow { background: linear-gradient(135deg, #ffc107, #e0a800); color: white !important; }
    .bg-cyan { background: linear-gradient(135deg, #17a2b8, #117a8b); color: white; }

    /* Chart Container */
    .chart-container {
        background: white;
        border: none;
        border-radius: 0.8rem;
        padding: 1.5rem;
        margin-top: 1.5rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    /* Modal Icon Box */
    .status-icon-box {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
    }
    .icon-success { background-color: #e8f5e9; color: #2e7d32; }
    .icon-error { background-color: #ffebee; color: #c62828; }
    .icon-warning { background-color: #fff3cd; color: #856404; }
    .icon-access { background-color: #e3f2fd; color: #1976d2; }

    /* Custom Tabs */
    .nav-tabs .nav-link { color: #495057; }
    .nav-tabs .nav-link.active { font-weight: bold; color: #0d6efd; }
    .nav-tabs .nav-link.text-danger.active { color: #dc3545; }
    
    .hover-underline:hover { text-decoration: underline !important; color: #0d6efd !important; }

</style>
@endsection

@section('content')
    <div class="container-fluid p-4">
        
        <div id="chart-data" 
             data-labels='{{ json_encode($chartLabels) }}' 
             data-values='{{ json_encode($chartValues) }}' 
             style="display: none;">
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold m-0 text-dark">Dashboard</h4>
                <a href="{{ route('profile') }}" class="text-decoration-none text-muted small hover-underline">
                    Halo, <strong>{{ Auth::user()->name }}</strong> <i class="bi bi-pencil-square ms-1"></i>
                </a>
                
                @if(Auth::user()->role !== 'owner' && Auth::user()->temp_access_expires_at && now()->lt(Auth::user()->temp_access_expires_at))
                    <div class="badge bg-warning text-dark mt-1 border border-dark">
                        <i class="bi bi-shield-lock-fill"></i> Mode Akses Owner (Sisa: {{ now()->diffInMinutes(Auth::user()->temp_access_expires_at) }} menit)
                    </div>
                @endif
            </div>
            <span class="text-muted small">{{ date('l, d F Y') }}</span>
        </div>

        {{-- MAIN STATS ROW --}}
        <div class="row row-cols-1 {{ Auth::user()->role === 'owner' ? 'row-cols-md-3 row-cols-lg-5' : 'row-cols-md-2 row-cols-lg-4' }} g-2 mb-4">
            
            <div class="col">
                <div class="d-flex flex-column gap-2 h-100">
                    <div class="dashboard-card bg-green" style="flex:1; min-height: auto;">
                        <div class="card-num">{{ $totalBarang }}</div>
                        <div class="card-label">Total Barang</div>
                    </div>
                    <div class="dashboard-card bg-orange" style="flex:1; min-height: auto;">
                        <div class="card-num">{{ number_format($totalMasuk) }}</div>
                        <div class="card-label">Brg Masuk</div>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="d-flex flex-column gap-2 h-100">
                    <div class="dashboard-card bg-blue" style="flex:1; min-height: auto;">
                        <div class="card-num">{{ $jmlKategori }}</div>
                        <div class="card-label">Kategori</div>
                    </div>
                    <div class="dashboard-card bg-yellow" style="flex:1; min-height: auto;">
                        <div class="card-num">{{ number_format($totalKeluar) }}</div>
                        <div class="card-label">Brg Keluar</div>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="dashboard-card bg-purple card-clickable h-100" data-bs-toggle="modal" data-bs-target="#modalMin">
                    <i class="bi bi-box-seam mb-2" style="font-size: 2rem; opacity: 0.6;"></i>
                    <div class="card-num">{{ $jmlMin }}</div>
                    <div class="card-label">Stok Menipis</div>
                </div>
            </div>

            <div class="col">
                <div class="dashboard-card bg-red card-clickable h-100" data-bs-toggle="modal" data-bs-target="#modalHabis">
                    <i class="bi bi-exclamation-octagon mb-2" style="font-size: 2rem; opacity: 0.6;"></i>
                    <div class="card-num">{{ $jmlHabis }}</div>
                    <div class="card-label">Barang Habis</div>
                </div>
            </div>

            {{-- STRICT CHECK: Only if the user's permanent role is 'owner' --}}
            @if(Auth::user()->role === 'owner')
            <div class="col">
                <div class="dashboard-card bg-cyan card-clickable h-100" data-bs-toggle="modal" data-bs-target="#modalStaff">
                    <i class="bi bi-people-fill mb-2" style="font-size: 2rem; opacity: 0.6;"></i>
                    <div class="card-num">{{ $totalStaff }}</div>
                    <div class="card-label">Manajemen Staff</div>
                </div>
            </div>
            @endif
        </div>

        <div class="row">
            <div class="col-12">
                <div class="chart-container">
                    <h5 class="fw-bold mb-4 text-center">Stok Barang Terbanyak (Top 5)</h5>
                    <div style="height: 350px; width: 100%;">
                        <canvas id="stockChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- MODALS --}}

    <div class="modal fade" id="modalMin" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-purple text-white">
                    <h5 class="modal-title fw-bold">Daftar Barang Minimum</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Nama</th>
                                    <th class="text-center">Sisa</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($listMin as $item)
                                <tr>
                                    <td class="ps-4 fw-bold">{{ $item->nama_barang }}</td>
                                    <td class="text-center text-warning fw-bold">{{ $item->stok }}</td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('kartu.stock', ['barang_id' => $item->id]) }}" 
                                            class="btn btn-sm btn-outline-primary">Cek</a>
                                            <a href="{{ route('nota.pembelian') }}" class="btn btn-sm btn-outline-success">Restock</a>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">Aman.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalHabis" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-red text-white">
                    <h5 class="modal-title fw-bold">Daftar Barang Habis</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Nama</th>
                                    <th class="text-center">Stok</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($listHabis as $item)
                                <tr>
                                    <td class="ps-4 fw-bold">{{ $item->nama_barang }}</td>
                                    <td class="text-center"><span class="badge bg-danger">0</span></td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('kartu.stock', ['barang_id' => $item->id]) }}" 
                                            class="btn btn-sm btn-outline-danger">Cek</a>
                                            <a href="{{ route('nota.pembelian') }}" class="btn btn-sm btn-outline-success">Restock</a>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">Aman.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
            
                </div>
            </div>
        </div>
    </div>

    {{-- STAFF MANAGEMENT (STRICT CHECK) --}}
    @if(Auth::user()->role === 'owner')
    <div class="modal fade" id="modalStaff" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content overflow-hidden">
                <div class="modal-header bg-cyan text-white">
                    <h5 class="modal-title fw-bold">Manajemen Staff</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-0">
                    <div class="row g-0">
                        <div class="col-md-4 bg-light p-4 border-end">
                            <h6 class="fw-bold text-info mb-3">Tambah Staff Baru</h6>
                            <form action="{{ route('staff.store') }}" method="POST">
                                @csrf
                                <div class="mb-2"><label class="form-label small fw-bold text-secondary">Nama</label><input type="text" name="name" class="form-control" required value="{{ old('name') }}"></div>
                                <div class="mb-2">
                                    <label class="form-label small fw-bold text-secondary">Username</label>
                                    <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" required value="{{ old('username') }}">
                                    @error('username')
                                        <div class="invalid-feedback small">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small fw-bold text-secondary">Email (Wajib)</label>
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" required value="{{ old('email') }}" placeholder="staff@contoh.com">
                                    @error('email')
                                        <div class="invalid-feedback small">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-secondary">Password</label>
                                    <input type="password" name="password" class="form-control" required placeholder="Min 6 karakter">
                                </div>
                                <div class="d-grid pt-2"><button type="submit" class="btn btn-info text-white fw-bold">Simpan</button></div>
                            </form>
                        </div>

                        <div class="col-md-8">
                            <ul class="nav nav-tabs nav-fill" id="staffTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active fw-bold rounded-0" id="active-tab" data-bs-toggle="tab" data-bs-target="#active-content" type="button" role="tab">Staff Aktif</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link fw-bold text-danger rounded-0" id="trash-tab" data-bs-toggle="tab" data-bs-target="#trash-content" type="button" role="tab">
                                        Pulihkan Akun <span class="badge bg-danger rounded-pill ms-1">{{ count($trashedStaff) }}</span>
                                    </button>
                                </li>
                            </ul>

                            <div class="tab-content" id="staffTabsContent">
                                <div class="tab-pane fade show active" id="active-content" role="tabpanel">
                                    <div class="table-responsive" style="max-height: 400px;">
                                        <table class="table table-hover align-middle mb-0">
                                            <thead class="table-light sticky-top">
                                                <tr>
                                                    <th class="ps-4">Nama</th>
                                                    <th>Username</th>
                                                    <th>Email</th>
                                                    <th class="text-center">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($listStaff as $staff)
                                                <tr>
                                                    <td class="ps-4 fw-bold">
                                                        {{ $staff->name }}
                                                        @if($staff->temp_access_expires_at && now()->lt($staff->temp_access_expires_at))
                                                            <span class="badge bg-warning text-dark ms-1" style="font-size: 0.65rem;">
                                                                <i class="bi bi-clock-history"></i> Akses Owner
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $staff->username }}</td>
                                                    <td>{{ $staff->email }}</td>
                                                    <td class="text-center">
                                                        @if($staff->id !== Auth::id())
                                                            <div class="btn-group" role="group">
                                                                @if($staff->temp_access_expires_at && now()->lt($staff->temp_access_expires_at))
                                                                    <button type="button" class="btn btn-sm btn-outline-warning border-0 revoke-access-btn" 
                                                                            data-url="{{ route('staff.revoke', $staff->id) }}" 
                                                                            data-name="{{ $staff->name }}" 
                                                                            title="Cabut Akses Owner">
                                                                        <i class="bi bi-slash-circle"></i>
                                                                    </button>
                                                                @else
                                                                    <button type="button" class="btn btn-sm btn-outline-primary border-0 grant-access-btn" 
                                                                            data-url="{{ route('staff.grant', $staff->id) }}" 
                                                                            data-name="{{ $staff->name }}" 
                                                                            title="Beri Akses Owner Sementara">
                                                                        <i class="bi bi-key-fill"></i>
                                                                    </button>
                                                                @endif

                                                                <button type="button" class="btn btn-sm btn-outline-danger border-0 delete-staff-btn" data-url="{{ route('staff.destroy', $staff->id) }}" data-name="{{ $staff->name }}">
                                                                    <i class="bi bi-trash-fill"></i>
                                                                </button>
                                                            </div>
                                                        @else
                                                            <span class="badge bg-secondary">Anda</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                @empty
                                                <tr><td colspan="4" class="text-center py-5 text-muted">Tidak ada staff aktif.</td></tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="trash-content" role="tabpanel">
                                    <div class="table-responsive" style="max-height: 400px;">
                                        <table class="table table-hover align-middle mb-0">
                                            <thead class="table-light sticky-top">
                                                <tr>
                                                    <th class="ps-4">Nama</th>
                                                    <th>Email</th>
                                                    <th>Dihapus</th>
                                                    <th class="text-center">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($trashedStaff as $trash)
                                                <tr class="table-danger">
                                                    <td class="ps-4 fw-bold text-muted">{{ $trash->name }}</td>
                                                    <td class="text-muted">{{ $trash->email }}</td>
                                                    <td class="small text-muted">{{ $trash->deleted_at->format('d/m/Y H:i') }}</td>
                                                    <td class="text-center">
                                                        <a href="{{ route('staff.restore', $trash->id) }}" class="btn btn-sm btn-success fw-bold" onclick="return confirm('Kembalikan staff ini?')">
                                                            <i class="bi bi-arrow-counterclockwise"></i> Pulihkan
                                                        </a>
                                                    </td>
                                                </tr>
                                                @empty
                                                <tr><td colspan="4" class="text-center py-5 text-muted">Belum ada akun yang dihapus.</td></tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content text-center p-4 border-0 shadow">
                <div class="modal-body p-0">
                    <div class="status-icon-box icon-warning mb-3"><i class="bi bi-exclamation-lg" style="font-size: 2.5rem;"></i></div>
                    <h5 class="fw-bold mb-2">Hapus Akun?</h5>
                    <p class="text-muted small mb-4">Hapus staff <strong id="deleteTargetName"></strong>?<br>Akun ini akan dihapus.</p>
                    <form id="deleteForm" method="POST" action="">@csrf @method('DELETE')
                        <div class="d-flex gap-2 justify-content-center"><button type="button" class="btn btn-light flex-fill" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-danger flex-fill">Hapus</button></div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="grantAccessModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content text-center p-4 border-0 shadow">
                <div class="modal-body p-0">
                    <div class="status-icon-box icon-access mb-3"><i class="bi bi-shield-lock-fill" style="font-size: 2.5rem;"></i></div>
                    <h5 class="fw-bold mb-2">Beri Akses Owner?</h5>
                    <p class="text-muted small mb-3">Berikan akses penuh ke staff <strong id="grantTargetName"></strong>.</p>
                    
                    <form id="grantForm" method="POST" action="">
                        @csrf
                        <div class="mb-3 text-start">
                            <label class="form-label small fw-bold text-secondary">Durasi Akses</label>
                            <select name="duration" class="form-select form-select-sm">
                                <option value="30">30 Menit</option>
                                <option value="60" selected>1 Jam</option>
                                <option value="120">2 Jam</option>
                                <option value="1440">24 Jam (1 Hari)</option>
                            </select>
                        </div>
                        
                        <div class="d-flex gap-2 justify-content-center">
                            <button type="button" class="btn btn-light flex-fill" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary flex-fill">Berikan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="revokeAccessModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content text-center p-4 border-0 shadow">
                <div class="modal-body p-0">
                    <div class="status-icon-box icon-warning mb-3"><i class="bi bi-slash-circle-fill" style="font-size: 2.5rem;"></i></div>
                    <h5 class="fw-bold mb-2">Cabut Akses?</h5>
                    <p class="text-muted small mb-4">Akses Owner untuk <strong id="revokeTargetName"></strong> akan segera dihentikan.</p>
                    <div class="d-flex gap-2 justify-content-center">
                        <button type="button" class="btn btn-light flex-fill" data-bs-dismiss="modal">Batal</button>
                        <a href="#" id="revokeLink" class="btn btn-warning flex-fill fw-bold">Ya, Cabut</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="statusModal" tabindex="-1" aria-hidden="true" style="z-index: 9999;">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content text-center p-4 border-0 shadow">
                <div class="modal-body p-0">
                    <div id="statusIcon" class="status-icon-box mb-3"><i class="bi" style="font-size: 2.5rem;"></i></div>
                    <h5 class="fw-bold mb-2" id="statusTitle"></h5><p class="text-muted small mb-4" id="statusMessage"></p>
                    <button type="button" class="btn btn-dark w-100 rounded-pill" data-bs-dismiss="modal">OK</button>
                </div>
            </div>
        </div>
    </div>

    @if(isset($jmlHabis) && $jmlHabis > 0)
    <div class="modal fade" id="stockAlertModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content text-center p-4 border-0 shadow">
                <div class="modal-header border-0 justify-content-end pb-0 p-0 mb-3"><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body pt-0 p-0">
                    <div class="mb-3 text-danger"><i class="bi bi-exclamation-circle-fill" style="font-size: 4rem;"></i></div>
                    <h4 class="fw-bold text-dark mb-2">Stok Habis!</h4>
                    <p class="text-muted mb-4">Ada <strong class="text-danger">{{ $jmlHabis }} Barang</strong> kosong.</p>
                    <button class="btn btn-danger fw-bold w-100 rounded-pill" data-bs-dismiss="modal" onclick="new bootstrap.Modal(document.getElementById('modalHabis')).show();">Lihat Barang</button>
                </div>
            </div>
        </div>
    </div>
    @endif

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        
        // --- 1. SIDEBAR NAME FIX ---
        const sidebarLinks = document.querySelectorAll('a, .nav-link, .list-group-item'); 
        const userName = "{{ Auth::user()->name }}";
        
        sidebarLinks.forEach(link => {
            const text = link.textContent.trim().toLowerCase();
            if (text === 'profil saya' || text === 'profile saya') {
                const icon = link.querySelector('i');
                if (icon) {
                    link.innerHTML = '';
                    link.appendChild(icon);
                    link.appendChild(document.createTextNode(' ' + userName));
                } else {
                    link.textContent = userName;
                }
            }
        });

        // 2. DELETE STAFF LOGIC
        const deleteButtons = document.querySelectorAll('.delete-staff-btn');
        deleteButtons.forEach(button => {
            button.addEventListener('click', function() {
                const url = this.getAttribute('data-url');
                const name = this.getAttribute('data-name');
                
                document.getElementById('deleteForm').action = url;
                document.getElementById('deleteTargetName').innerText = name;

                const staffModalEl = document.getElementById('modalStaff');
                if (staffModalEl) {
                    const staffModal = bootstrap.Modal.getInstance(staffModalEl);
                    if (staffModal) { staffModal.hide(); }
                }

                new bootstrap.Modal(document.getElementById('deleteConfirmModal')).show();
            });
        });

        // --- 3. GRANT ACCESS LOGIC ---
        const grantButtons = document.querySelectorAll('.grant-access-btn');
        grantButtons.forEach(button => {
            button.addEventListener('click', function() {
                const url = this.getAttribute('data-url');
                const name = this.getAttribute('data-name');
                
                document.getElementById('grantForm').action = url;
                document.getElementById('grantTargetName').innerText = name;

                const staffModalEl = document.getElementById('modalStaff');
                if (staffModalEl) {
                    const staffModal = bootstrap.Modal.getInstance(staffModalEl);
                    if (staffModal) { staffModal.hide(); }
                }

                new bootstrap.Modal(document.getElementById('grantAccessModal')).show();
            });
        });

        // --- 4. REVOKE ACCESS LOGIC ---
        const revokeButtons = document.querySelectorAll('.revoke-access-btn');
        revokeButtons.forEach(button => {
            button.addEventListener('click', function() {
                const url = this.getAttribute('data-url');
                const name = this.getAttribute('data-name');
                
                document.getElementById('revokeLink').href = url;
                document.getElementById('revokeTargetName').innerText = name;

                const staffModalEl = document.getElementById('modalStaff');
                if (staffModalEl) {
                    const staffModal = bootstrap.Modal.getInstance(staffModalEl);
                    if (staffModal) { staffModal.hide(); }
                }

                new bootstrap.Modal(document.getElementById('revokeAccessModal')).show();
            });
        });

        // 5. STOCK ALERT POPUP
        const stockModalElement = document.getElementById('stockAlertModal');
        if (stockModalElement) {
            let isReload = false;
            try {
                const navEntries = performance.getEntriesByType("navigation");
                if (navEntries.length > 0 && navEntries[0].type === 'reload') {
                    isReload = true;
                } else if (window.performance && window.performance.navigation.type === 1) {
                    isReload = true;
                }
            } catch (e) {
                console.log("Navigation API not supported");
            }
            if (!isReload) {
                new bootstrap.Modal(stockModalElement).show();
            }
        }

        // 6. CHART
        const ctx = document.getElementById('stockChart').getContext('2d');
        const dataElement = document.getElementById('chart-data');
        if(dataElement) {
            const labels = JSON.parse(dataElement.getAttribute('data-labels'));
            const data = JSON.parse(dataElement.getAttribute('data-values'));
            new Chart(ctx, { type: 'bar', data: { labels: labels, datasets: [{ label: 'Stok', data: data, backgroundColor: 'rgba(54, 162, 235, 0.7)', borderColor: 'rgba(54, 162, 235, 1)', borderWidth: 1, borderRadius: 4, barThickness: 25 }] }, options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true, grid: { display: true, borderDash: [2, 4], color: '#eee' } }, y: { grid: { display: false } } } } });        }

        // 7. SUCCESS/ERROR POPUP
        var hasSuccess = "{{ session('success') }}";
        var hasError = "{{ session('error') }}";
        var hasValidation = "{{ $errors->any() ? $errors->first() : '' }}";

        if (hasSuccess || hasError || hasValidation) {
            var modalEl = document.getElementById('statusModal');
            var iconBox = document.getElementById('statusIcon');
            var icon = iconBox.querySelector('i');
            var title = document.getElementById('statusTitle');
            var msg = document.getElementById('statusMessage');

            if (hasSuccess) { 
                iconBox.classList.add('icon-success'); 
                icon.classList.add('bi-check-lg'); 
                title.innerText = "Berhasil!"; 
                msg.innerText = hasSuccess; 
            } else if (hasError) { 
                iconBox.classList.add('icon-error'); 
                icon.classList.add('bi-x-lg'); 
                title.innerText = "Gagal"; 
                msg.innerText = hasError; 
            } else if (hasValidation) {
                iconBox.classList.add('icon-error'); 
                icon.classList.add('bi-exclamation-triangle'); 
                title.innerText = "Perhatian"; 
                msg.innerText = hasValidation;
                
                var staffModalEl = document.getElementById('modalStaff');
                if (staffModalEl) {
                    var staffModal = new bootstrap.Modal(staffModalEl);
                    staffModal.show();
                }
            }

            if (!hasValidation || hasSuccess || hasError) {
                new bootstrap.Modal(modalEl).show();
            }
        }
    });
</script>
@endsection