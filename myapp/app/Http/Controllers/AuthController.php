<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin() {
        if (view()->exists('auth.login')) { return view('auth.login'); }
        return view('login');
    }

    public function login(Request $request) {
        $credentials = $request->validate([
            'username' => 'required', 'password' => 'required',
        ]);
        
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect('/dashboard');
        }
        
        return back()->withErrors(['username' => 'Username atau password salah.'])->withInput();
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    // --- STEP 1: KIRIM KODE KE EMAIL ---
    public function forgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.exists' => 'Email tidak terdaftar di sistem kami.',
            'email.email' => 'Format email tidak valid.'
        ]);

        $user = User::where('email', $request->email)->first();

        // Buat kode 6 digit
        $code = rand(100000, 999999);
        
        // Simpan ke DB (berlaku 10 menit)
        $user->verification_code = $code;
        $user->code_expires_at = now()->addMinutes(10);
        $user->save();

        try {
            Mail::raw("Halo {$user->name},\n\nKode verifikasi untuk reset password Anda adalah: {$code}\n\nMasukkan kode ini di halaman login. Kode berlaku selama 10 menit.", function ($message) use ($user) {
                $message->to($user->email)
                        ->subject('Kode Verifikasi Reset Password - Sumber Rejeki');
            });
            
            return back()->with([
                'show_verify_modal' => true,
                'reset_email' => $user->email,
                'success' => 'Kode verifikasi telah dikirim ke email Anda.'
            ]);
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengirim email. Periksa koneksi internet atau pengaturan SMTP Anda.');
        }
    }

    // --- STEP 2: VERIFIKASI KODE & TAMPILKAN PASSWORD BARU ---
    public function verifyResetCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'code' => 'required|string|size:6'
        ]);

        $user = User::where('email', $request->email)
                    ->where('verification_code', $request->code)
                    ->where('code_expires_at', '>', now())
                    ->first();

        if (!$user) {
            return back()->with([
                'error' => 'Kode salah atau sudah kadaluarsa. Silakan coba lagi.',
                'show_verify_modal' => true,
                'reset_email' => $request->email
            ]);
        }

        // Generate Password Baru
        $newPassword = Str::random(8);
        $user->password = Hash::make($newPassword);
        
        // Hapus kode agar tidak bisa dipakai lagi
        $user->verification_code = null;
        $user->code_expires_at = null;
        $user->save();

        // Kembali ke login dengan password baru di session
        return redirect()->route('login')->with([
            'new_password_generated' => $newPassword,
            'success' => 'Password baru telah berhasil dibuat. Silakan login dengan password baru Anda.'
        ]);
    }

    // --- STAFF MANAGEMENT ---
    public function storeStaff(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|unique:users,username|max:255',
            'email' => 'required|email|unique:users,email|max:255',
            'password' => 'required|string|min:6',
        ]);

        try {
            User::create([
                'name' => $request->name,
                'username' => $request->username,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'staff',
            ]);
            return redirect()->back()->with('success', 'Akun Staff berhasil dibuat!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal membuat akun.');
        }
    }

    public function destroyStaff($id) {
        $user = User::findOrFail($id);
        if ($user->role === 'owner') return redirect()->back()->with('error', 'Tidak dapat menghapus akun Owner.');
        $user->delete();
        return redirect()->back()->with('success', 'Akun staff berhasil dihapus.');
    }

    public function restoreStaff($id) {
        $user = User::onlyTrashed()->find($id);
        if ($user) {
            $user->restore();
            return back()->with('success', 'Akun staff dipulihkan.');
        }
        return back()->with('error', 'Data tidak ditemukan.');
    }
    
    public function grantAccess(Request $request, $id) {
        $user = User::findOrFail($id);
        $duration = (int) $request->input('duration', 60); 
        $user->temp_access_expires_at = now()->addMinutes($duration); 
        $user->save();
        return redirect()->back()->with('success', "Akses Owner diberikan ke {$user->name} selama {$duration} menit.");
    }

    public function revokeAccess($id) {
        $user = User::findOrFail($id);
        $user->temp_access_expires_at = null;
        $user->save();
        return redirect()->back()->with('success', "Akses Owner untuk {$user->name} telah dicabut.");
    }
}