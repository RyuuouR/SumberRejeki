<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sumber Rejeki</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card {
            width: 400px;
            background-color: #fff;
            border: 1px solid #d1d9e6; 
            border-radius: 12px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        .login-header {
            background-color: #6a8db5;
            color: white; text-align: center; padding: 25px;
            font-size: 1.5rem; font-weight: 600;
            border-bottom: 4px solid #547aa5;
        }
        .login-body { padding: 35px; }
        .form-label { font-weight: 600; color: #555; font-size: 0.9rem; margin-bottom: 6px; }
        .form-control { border: 1px solid #ccc; border-radius: 6px; padding: 12px; margin-bottom: 18px; font-size: 0.95rem; }
        .form-control:focus { border-color: #6a8db5; box-shadow: 0 0 0 0.2rem rgba(106, 141, 181, 0.2); }
        .btn-login {
            background-color: #7cb342; color: white; border: none; width: 100%; padding: 12px;
            font-weight: bold; font-size: 1rem; border-radius: 6px; transition: all 0.3s; margin-top: 10px;
        }
        .btn-login:hover { background-color: #689f38; transform: translateY(-2px); box-shadow: 0 5px 10px rgba(124, 179, 66, 0.3); }
        .alert-msg { padding: 12px; border-radius: 6px; font-size: 0.9rem; text-align: center; margin-bottom: 20px; border: 1px solid transparent; word-break: break-all; }
        .error-msg { background-color: #ffebee; color: #c62828; border-color: #ef9a9a; }
        .success-msg { background-color: #e8f5e9; color: #2e7d32; border-color: #a5d6a7; font-weight: bold; font-size: 1rem; }
        .footer-text { text-align: center; margin-top: 25px; font-size: 0.8rem; color: #999; }

        /* Modal New Password */
        .new-password-box {
            background: linear-gradient(135deg, #f8fff8 0%, #e8f5e9 100%);
            border-left: 4px solid #4caf50 !important;
        }

        .new-password-value {
            animation: pulse 2s infinite;
            letter-spacing: 2px;
            font-family: 'Courier New', monospace;
        }

        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.8; }
            100% { opacity: 1; }
        }

        /* Toast */
        .toast {
            font-size: 0.9rem;
            border-radius: 8px;
        }

        .btn-outline-secondary {
            border-color: #6c757d;
            color: #6c757d;
        }

        .btn-outline-secondary:hover {
            background-color: #6c757d;
            color: white;
        }

        /* Style untuk tombol salin password */
        #newPasswordModal .btn-outline-secondary {
            padding: 8px 16px;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="login-header"><i class="fas fa-store me-2"></i> Sumber Rejeki</div>
        <div class="login-body">

            @if(session('error') || $errors->any())
                <div class="alert-msg error-msg">
                    <i class="fas fa-exclamation-circle me-1"></i> {{ session('error') ?? $errors->first() }}
                </div>
            @endif

            @if(session('success'))
                <div class="alert-msg success-msg">
                    <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <label for="username" class="form-label"><i class="fas fa-user me-1 text-secondary"></i> Username</label>
                <input type="text" name="username" id="username" class="form-control" placeholder="Masukan username" required autofocus>

                <label for="password" class="form-label"><i class="fas fa-lock me-1 text-secondary"></i> Password</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="Masukan password" required>

                <div class="d-flex justify-content-end mb-3">
                    <a href="#" data-bs-toggle="modal" data-bs-target="#forgotPasswordModal" class="text-decoration-none small text-muted">Lupa Password?</a>
                </div>

                <button type="submit" class="btn btn-login">MASUK SEKARANG <i class="fas fa-arrow-right ms-2"></i></button>
            </form>
            <div class="footer-text">&copy; {{ date('Y') }} Sistem Toko Sumber Rejeki</div>
        </div>
    </div>

    {{-- MODAL STEP 1: INPUT EMAIL --}}
    <div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-bold text-dark"><i class="fas fa-envelope me-2 text-primary"></i>Reset Password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('login.forgot') }}" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <p class="text-muted small mb-3">Masukkan email terdaftar Anda untuk menerima kode verifikasi.</p>
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-secondary">Alamat Email</label>
                            <input type="email" name="email" class="form-control" placeholder="contoh: user@gmail.com" required>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary btn-sm fw-bold px-4">Kirim Kode</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- MODAL STEP 2: INPUT KODE VERIFIKASI --}}
    <div class="modal fade" id="verifyCodeModal" tabindex="-1" data-bs-backdrop="static" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold"><i class="fas fa-shield-alt me-2"></i>Verifikasi Kode</h5>
                </div>
                <form action="{{ route('login.verify_code') }}" method="POST">
                    @csrf
                    <input type="hidden" name="email" value="{{ session('reset_email') }}">
                    <div class="modal-body p-4 text-center">
                        <p class="mb-3">Masukkan 6 digit kode yang dikirim ke:<br><strong>{{ session('reset_email') }}</strong></p>
                        <input type="text" name="code" class="form-control form-control-lg text-center fw-bold font-monospace" 
                               maxlength="6" placeholder="000000" style="letter-spacing: 12px; font-size: 2rem;" required autofocus>
                        <div class="mt-3 text-muted small">Cek folder <strong>Inbox</strong> atau <strong>Spam</strong> email Anda.</div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success btn-sm fw-bold px-4 shadow">Verifikasi & Tampilkan Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- MODAL PASSWORD BARU --}}
    <div class="modal fade" id="newPasswordModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title fw-bold"><i class="fas fa-key me-2"></i>Password Baru Anda</h5>
                </div>
                <div class="modal-body p-4 text-center">
                    <div class="mb-4">
                        <i class="fas fa-lock fs-1 text-primary mb-3"></i>
                        <p class="mb-3">Password baru telah berhasil dibuat. Gunakan password ini untuk login:</p>
                        <div class="new-password-box bg-light rounded-3 p-3 border border-success">
                            <div class="text-secondary small mb-2">PASSWORD BARU:</div>
                            <div class="new-password-value font-monospace fs-3 fw-bold text-success" id="newPasswordValue">
                                {{ session('new_password_generated') }}
                            </div>
                        </div>
                        <p class="text-danger small mt-3 fw-bold">
                            <i class="fas fa-exclamation-triangle me-1"></i> 
                            CATAT DAN SIMPAN PASSWORD INI!<br>
                            Anda akan diminta mengganti password setelah login.
                        </p>
                    </div>
                    
                    <div class="d-flex align-items-center justify-content-between mt-4">
                        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="copyNewPassword()">
                            <i class="fas fa-copy me-1"></i> Salin Password
                        </button>
                        <button type="button" class="btn btn-primary" data-bs-dismiss="modal" id="confirmGotPassword">
                            <i class="fas fa-check me-1"></i> Saya Sudah Mencatat
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- BRIDGE DATA UNTUK JAVASCRIPT --}}
    <div id="session-bridge" 
         data-show-verify="{{ session('show_verify_modal') ? '1' : '0' }}"
         data-show-new-password="{{ session('new_password_generated') ? '1' : '0' }}"
         data-new-password="{{ session('new_password_generated') ?? '' }}"
         style="display: none;">
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const bridge = document.getElementById('session-bridge');
            
            // Tampilkan modal verifikasi jika diperlukan
            if (bridge && bridge.dataset.showVerify === '1') {
                const modalEl = document.getElementById('verifyCodeModal');
                if (modalEl) {
                    const myModal = new bootstrap.Modal(modalEl);
                    myModal.show();
                }
            }
            
            // Tampilkan modal password baru jika ada
            if (bridge && bridge.dataset.showNewPassword === '1') {
                const modalEl = document.getElementById('newPasswordModal');
                if (modalEl) {
                    const myModal = new bootstrap.Modal(modalEl, {
                        backdrop: 'static',
                        keyboard: false
                    });
                    myModal.show();
                    
                    // Set password value
                    const passwordValue = document.getElementById('newPasswordValue');
                    if (passwordValue && bridge.dataset.newPassword) {
                        passwordValue.textContent = bridge.dataset.newPassword;
                    }
                }
            }
            
            // Handle modal closing for new password
            const confirmBtn = document.getElementById('confirmGotPassword');
            if (confirmBtn) {
                confirmBtn.addEventListener('click', function() {
                    // Clear the session data by refreshing without the password parameter
                    window.location.href = "{{ route('login') }}";
                });
            }
            
            // Prevent closing the new password modal with escape key or backdrop click
            const newPasswordModal = document.getElementById('newPasswordModal');
            if (newPasswordModal) {
                newPasswordModal.addEventListener('hide.bs.modal', function (event) {
                    // Prevent closing by escape key
                    if (event.key === 'Escape') {
                        event.preventDefault();
                        return false;
                    }
                });
            }
        });
        
        // Fungsi untuk menyalin password ke clipboard
        function copyNewPassword() {
            const bridge = document.getElementById('session-bridge');
            const password = bridge.dataset.newPassword;
            
            if (!password) return;
            
            navigator.clipboard.writeText(password).then(function() {
                // Tampilkan feedback
                const originalText = document.querySelector('#newPasswordModal .btn-outline-secondary').innerHTML;
                document.querySelector('#newPasswordModal .btn-outline-secondary').innerHTML = 
                    '<i class="fas fa-check me-1"></i> Tersalin!';
                
                setTimeout(function() {
                    document.querySelector('#newPasswordModal .btn-outline-secondary').innerHTML = originalText;
                }, 2000);
                
                // Small toast notification
                showToast('Password berhasil disalin ke clipboard!');
            }).catch(function(err) {
                console.error('Gagal menyalin password: ', err);
                showToast('Gagal menyalin password', 'error');
            });
        }
        
        // Fungsi untuk menampilkan toast notifikasi
        function showToast(message, type = 'success') {
            const toast = document.createElement('div');
            toast.className = `position-fixed bottom-0 end-0 p-3`;
            toast.style.zIndex = '9999';
            
            const toastInner = document.createElement('div');
            toastInner.className = `toast align-items-center text-white bg-${type === 'error' ? 'danger' : 'success'} border-0`;
            toastInner.setAttribute('role', 'alert');
            toastInner.setAttribute('aria-live', 'assertive');
            toastInner.setAttribute('aria-atomic', 'true');
            
            toastInner.innerHTML = `
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="fas fa-${type === 'error' ? 'exclamation-circle' : 'check-circle'} me-2"></i>
                        ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            `;
            
            toast.appendChild(toastInner);
            document.body.appendChild(toast);
            
            const bsToast = new bootstrap.Toast(toastInner, { delay: 3000 });
            bsToast.show();
            
            // Hapus elemen setelah toast hilang
            toastInner.addEventListener('hidden.bs.toast', function () {
                toast.remove();
            });
        }
    </script>
</body>
</html>