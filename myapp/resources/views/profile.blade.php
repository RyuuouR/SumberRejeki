@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="container-fluid p-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h4 class="fw-bold mb-4 text-dark"><i class="bi bi-person-circle me-2"></i>Profil Saya</h4>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <h6 class="fw-bold text-primary mb-3">Informasi Akun</h6>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label small text-muted fw-bold">Username</label>
                                <input type="text" class="form-control bg-light" value="{{ Auth::user()->username }}" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-muted fw-bold">Role</label>
                                
                                {{-- LOGIKA TAMPILAN ROLE --}}
                                @php
                                    $roleDisplay = ucfirst(Auth::user()->role);
                                    if(Auth::user()->role !== 'owner' && Auth::user()->temp_access_expires_at && now()->lt(Auth::user()->temp_access_expires_at)) {
                                        $roleDisplay .= ' (Akses Owner)';
                                    }
                                @endphp
                                
                                <input type="text" class="form-control bg-light fw-bold {{ str_contains($roleDisplay, 'Owner') ? 'text-primary' : '' }}" value="{{ $roleDisplay }}" readonly>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small text-muted fw-bold">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', Auth::user()->name) }}" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small text-muted fw-bold">Alamat Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', Auth::user()->email) }}" required>
                        </div>

                        <hr class="my-4 text-muted">

                        <h6 class="fw-bold text-danger mb-3"><i class="bi bi-shield-lock me-1"></i> Ganti Password</h6>
                        <div class="alert alert-light border small text-muted mb-3">
                            <i class="bi bi-info-circle me-1"></i> Kosongkan jika tidak ingin mengubah password.
                        </div>

                        <div class="mb-3">
                            <label class="form-label small text-muted fw-bold">Password Lama</label>
                            <div class="input-group">
                                <input type="password" name="current_password" class="form-control" id="current_password">
                                <button class="btn btn-outline-secondary toggle-password" type="button" data-target="current_password"><i class="bi bi-eye"></i></button>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small text-muted fw-bold">Password Baru</label>
                                <div class="input-group">
                                    <input type="password" name="new_password" class="form-control" id="new_password">
                                    <button class="btn btn-outline-secondary toggle-password" type="button" data-target="new_password"><i class="bi bi-eye"></i></button>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small text-muted fw-bold">Konfirmasi</label>
                                <div class="input-group">
                                    <input type="password" name="new_password_confirmation" class="form-control" id="new_password_confirmation">
                                    <button class="btn btn-outline-secondary toggle-password" type="button" data-target="new_password_confirmation"><i class="bi bi-eye"></i></button>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-primary px-4 fw-bold rounded-pill">
                                <i class="bi bi-save me-2"></i>Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Toggle Password Logic
        document.querySelectorAll('.toggle-password').forEach(button => {
            button.addEventListener('click', function() {
                const target = document.getElementById(this.dataset.target);
                const icon = this.querySelector('i');
                if (target.type === "password") {
                    target.type = "text";
                    icon.classList.replace('bi-eye', 'bi-eye-slash');
                } else {
                    target.type = "password";
                    icon.classList.replace('bi-eye-slash', 'bi-eye');
                }
            });
        });
    });
</script>
@endsection