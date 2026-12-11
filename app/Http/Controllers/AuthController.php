<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }
    public function showRegister()
    {
        return view('auth.register');
    }
    public function showRegisterPengelola()
    {
        return view('auth.register-pengelola');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:pengguna,username',
            'email' => 'required|email|max:100|unique:pengguna,email',
            'no_whatsapp' => 'required|string|max:20',
            'password' => 'required|string|min:8|confirmed',
        ], [], ['nama' => 'nama lengkap', 'username' => 'username', 'no_whatsapp' => 'nomor WhatsApp', 'password' => 'kata sandi']);
        Pengguna::create($data + ['role' => 'pembeli', 'status_akun' => 'aktif']);
        return redirect()->route('login')->with('success', 'Registrasi berhasil. Silakan login.');
    }

    public function registerPengelola(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:pengguna,username',
            'email' => 'required|email|max:100|unique:pengguna,email',
            'no_whatsapp' => 'required|string|max:20',
            'nama_titik_kumpul' => 'required|string|max:150',
            'lokasi' => 'required|string|max:500',
            'password' => 'required|string|min:8|confirmed',
        ], [], ['nama' => 'nama lengkap', 'no_whatsapp' => 'nomor WhatsApp', 'nama_titik_kumpul' => 'nama titik kumpul', 'lokasi' => 'lokasi']);
        Pengguna::create($data + ['role' => 'pengelola', 'status_akun' => 'menunggu_persetujuan']);
        return redirect()->route('login')->with('success', 'Pendaftaran berhasil. Akun Pengelola menunggu persetujuan Admin.');
    }

    public function login(Request $request)
    {
        $data = $request->validate(['email_or_username' => 'required|string', 'password' => 'required|string']);
        $identifier = $data['email_or_username'];
        $field = filter_var($identifier, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $user = Pengguna::where($field, $identifier)->first();
        if (!$user || !Hash::check($data['password'], $user->password)) {
            return back()->withErrors(['email_or_username' => 'Email/username atau kata sandi salah.'])->onlyInput('email_or_username');
        }
        if ($user->status_akun !== 'aktif') {
            $messages = [
                'menunggu_persetujuan' => 'Akun Pengelola Anda masih menunggu persetujuan Admin.',
                'nonaktif' => 'Akun Anda sedang dinonaktifkan. Hubungi Admin untuk informasi lebih lanjut.',
                'ditolak' => 'Pendaftaran akun Pengelola Anda ditolak oleh Admin.',
            ];
            return back()->withErrors(['email_or_username' => $messages[$user->status_akun] ?? 'Akun belum dapat digunakan.'])->onlyInput('email_or_username');
        }
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();
        return match ($user->role) {
            'pembeli' => redirect()->intended(route('pembeli.dashboard')),
            'pengelola' => redirect()->intended(route('pengelola.dashboard')),
            'admin' => redirect()->intended(route('admin.dashboard')),
            default => tap(redirect()->route('login'), fn() => Auth::logout()),
        };
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')->with('success', 'Anda berhasil logout.');
    }

    public function editProfile()
    {
        return view('auth.profile');
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();
        $rules = ['nama' => 'required|string|max:100', 'no_whatsapp' => 'required|string|max:20'];
        if ($user->role === 'pengelola') {
            $rules['nama_titik_kumpul'] = 'required|string|max:150';
            $rules['lokasi'] = 'required|string|max:500';
        }
        if ($request->filled('password')) {
            $rules['password'] = 'required|string|min:8|confirmed';
            $rules['password_lama'] = 'required|current_password';
        }
        $data = $request->validate($rules);
        $user->nama = $data['nama'];
        $user->no_whatsapp = $data['no_whatsapp'];
        if ($user->role === 'pengelola') {
            $user->nama_titik_kumpul = $data['nama_titik_kumpul'];
            $user->lokasi = $data['lokasi'];
        }
        if (!empty($data['password'])) $user->password = $data['password'];
        $user->save();
        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }
    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $status = Password::sendResetLink($request->only('email'));
        return back()->with($status === Password::RESET_LINK_SENT ? 'success' : 'error', __($status));
    }
    public function showResetPassword(string $token)
    {
        return view('auth.reset-password', ['token' => $token, 'email' => request('email')]);
    }
    public function resetPassword(Request $request)
    {
        $request->validate(['token' => 'required', 'email' => 'required|email', 'password' => 'required|string|min:8|confirmed']);
        $status = Password::reset($request->only('email', 'password', 'password_confirmation', 'token'), function (Pengguna $user, string $password) {
            $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
            event(new PasswordReset($user));
        });
        return $status === Password::PASSWORD_RESET ? redirect()->route('login')->with('success', __($status)) : back()->withErrors(['email' => __($status)]);
    }
}
