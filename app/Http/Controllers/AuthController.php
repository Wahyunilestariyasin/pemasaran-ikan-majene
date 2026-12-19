<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use App\Models\RegistrasiOtp;
use App\Mail\RegistrationOtpMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Mail;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Str;
use Throwable;

class AuthController extends Controller
{
    public function showLogin(string $role = 'pembeli')
    {
        abort_unless(
            in_array($role, ['pembeli', 'pengelola', 'admin']),
            404
        );

        return view('auth.login-' . $role);
    }

    public function showLoginPengelola()
    {
        return view('auth.login-pengelola');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function showRegisterSuccess(Request $request)
    {
        $nama = $request->session()->get('nama_pembeli');

        if (!$nama) {
            return redirect()->route('register');
        }

        return view('auth.register-success', [
            'namaPembeli' => $nama
        ]);
    }

    public function showRegisterPengelola()
    {
        return view('auth.register-pengelola');
    }

    /*
    |--------------------------------------------------------------------------
    | PENDAFTARAN PEMBELI DENGAN OTP
    |--------------------------------------------------------------------------
    */

    public function register(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:pengguna,username',
            'email' => 'required|email|max:100|unique:pengguna,email',
            'no_whatsapp' => 'required|string|max:20',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'nama.required' => 'Data belum lengkap',
            'username.required' => 'Data belum lengkap',
            'username.unique' => 'Username sudah digunakan',
            'email.required' => 'Data belum lengkap',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'no_whatsapp.required' => 'Data belum lengkap',
            'password.required' => 'Data belum lengkap',
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
        ]);

        // Hapus pendaftaran OTP lama dengan email atau username yang sama.
        RegistrasiOtp::where('email', $data['email'])
            ->orWhere('username', $data['username'])
            ->delete();

        // Buat OTP 6 digit.
        $otp = (string) random_int(100000, 999999);

        // Simpan data sementara, bukan langsung membuat akun.
        $registrasi = RegistrasiOtp::create([
            'nama' => $data['nama'],
            'username' => $data['username'],
            'email' => $data['email'],
            'no_whatsapp' => $data['no_whatsapp'],
            'role' => 'pembeli',
            'password' => Hash::make($data['password']),
            'otp_hash' => Hash::make($otp),
            'otp_expires_at' => now()->addMinutes(5),
            'attempts' => 0,
            'resend_count' => 0,
            'last_sent_at' => now(),
        ]);

        try {
            Mail::to($data['email'])->send(
                new RegistrationOtpMail($otp, $data['nama'])
            );
        } catch (Throwable $e) {
            $registrasi->delete();

            report($e);

            return back()
                ->withInput($request->except([
                    'password',
                    'password_confirmation'
                ]))
                ->withErrors([
                    'email' => 'Email OTP gagal dikirim. Periksa kembali alamat email atau coba lagi.'
                ]);
        }

        // Simpan ID pendaftaran sementara di session.
        $request->session()->put(
            'registration_otp_id',
            $registrasi->id
        );

        return redirect()->route('register.otp.show')
            ->with('success', 'Kode OTP berhasil dikirim ke email Anda.');
    }

    public function showVerifyRegistrationOtp(Request $request)
    {
        $id = $request->session()->get('registration_otp_id');

        if (!$id) {
            return redirect()->route('register');
        }

        $registrasi = RegistrasiOtp::find($id);

        if (!$registrasi || $registrasi->role !== 'pembeli') {
            $request->session()->forget('registration_otp_id');

            return redirect()->route('register')
                ->withErrors(['email' => 'Sesi pendaftaran tidak ditemukan. Silakan daftar kembali.']);
        }

        return view('auth.verify-otp', [
            'email' => $registrasi->email
        ]);
    }

    public function verifyRegistrationOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ], [
            'otp.required' => 'Kode OTP wajib diisi.',
            'otp.digits' => 'Kode OTP harus terdiri dari 6 angka.',
        ]);

        $id = $request->session()->get('registration_otp_id');
        $registrasi = RegistrasiOtp::find($id);

        if (!$registrasi || $registrasi->role !== 'pembeli') {
            $request->session()->forget('registration_otp_id');

            return redirect()->route('register')
                ->withErrors(['email' => 'Sesi pendaftaran tidak ditemukan. Silakan daftar kembali.']);
        }

        if ($registrasi->otp_expires_at->isPast()) {
            return back()->withErrors([
                'otp' => 'Kode OTP sudah kedaluwarsa. Silakan kirim ulang kode.'
            ]);
        }

        if ($registrasi->attempts >= 5) {
            return back()->withErrors([
                'otp' => 'Batas percobaan OTP habis. Silakan kirim ulang kode.'
            ]);
        }

        if (!Hash::check($request->otp, $registrasi->otp_hash)) {
            $registrasi->increment('attempts');

            if ($registrasi->fresh()->attempts >= 5) {
                return back()->withErrors([
                    'otp' => 'Batas percobaan OTP habis. Silakan kirim ulang kode.'
                ]);
            }

            return back()->withErrors([
                'otp' => 'Kode OTP salah. Sisa percobaan: ' .
                    (5 - $registrasi->fresh()->attempts) . ' kali.'
            ])->withInput();
        }

        // OTP benar, buat akun pembeli.
        $pengguna = Pengguna::create([
            'nama' => $registrasi->nama,
            'username' => $registrasi->username,
            'email' => $registrasi->email,
            'no_whatsapp' => $registrasi->no_whatsapp,
            'password' => $registrasi->password,
            'role' => 'pembeli',
            'status_akun' => 'aktif',
        ]);

        $namaPembeli = $pengguna->nama;

        // Hapus data sementara setelah akun berhasil dibuat.
        $registrasi->delete();

        $request->session()->forget('registration_otp_id');

        return redirect()->route('register.success')
            ->with('nama_pembeli', $namaPembeli);
    }

    public function resendRegistrationOtp(Request $request)
    {
        $id = $request->session()->get('registration_otp_id');
        $registrasi = RegistrasiOtp::find($id);

        if (!$registrasi || $registrasi->role !== 'pembeli') {
            $request->session()->forget('registration_otp_id');

            return redirect()->route('register')
                ->withErrors(['email' => 'Sesi pendaftaran tidak ditemukan. Silakan daftar kembali.']);
        }

        // Jeda pengiriman ulang: 60 detik.
        if (
            $registrasi->last_sent_at &&
            $registrasi->last_sent_at->diffInSeconds(now()) < 60
        ) {
            return back()->withErrors([
                'otp' => 'Tunggu 60 detik sebelum meminta kode OTP baru.'
            ]);
        }

        // Maksimal 3 kali pengiriman ulang.
        if ($registrasi->resend_count >= 3) {
            return back()->withErrors([
                'otp' => 'Batas pengiriman ulang OTP sudah habis. Silakan daftar kembali.'
            ]);
        }

        $otp = (string) random_int(100000, 999999);

        $registrasi->update([
            'otp_hash' => Hash::make($otp),
            'otp_expires_at' => now()->addMinutes(5),
            'attempts' => 0,
            'resend_count' => $registrasi->resend_count + 1,
            'last_sent_at' => now(),
        ]);

        try {
            Mail::to($registrasi->email)->send(
                new RegistrationOtpMail($otp, $registrasi->nama)
            );
        } catch (Throwable $e) {
            report($e);

            return back()->withErrors([
                'otp' => 'Email OTP gagal dikirim. Silakan coba lagi nanti.'
            ]);
        }

        return back()->with('success', 'Kode OTP baru berhasil dikirim.');
    }

    /*
    |--------------------------------------------------------------------------
    | PENDAFTARAN PENGELOLA TANPA OTP
    |--------------------------------------------------------------------------
    */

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
        ], [], [
            'nama' => 'nama lengkap',
            'no_whatsapp' => 'nomor WhatsApp',
            'nama_titik_kumpul' => 'nama titik kumpul',
            'lokasi' => 'lokasi'
        ]);

        Pengguna::create($data + [
            'role' => 'pengelola',
            'status_akun' => 'menunggu_persetujuan'
        ]);

        return redirect()->route('login')->with(
            'success',
            'Pendaftaran berhasil. Akun Pengelola menunggu persetujuan Admin.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | LOGIN
    |--------------------------------------------------------------------------
    */


    public function login(Request $request)
    {
        $data = $request->validate([
            'email_or_username' => 'required|string',
            'password' => 'required|string'
        ]);

        $identifier = $data['email_or_username'];

        $field = filter_var($identifier, FILTER_VALIDATE_EMAIL)
            ? 'email'
            : 'username';

        $user = Pengguna::where($field, $identifier)->first();

        // Periksa email/username dan password.
        if (!$user || !Hash::check($data['password'], $user->password)) {
            return back()->withErrors([
                'email_or_username' => 'Email/username atau kata sandi salah.'
            ])->onlyInput('email_or_username');
        }

        // Tentukan jenis akun berdasarkan halaman login.
        $expectedRole = match (true) {
            $request->routeIs('login.pengelola.process') => 'pengelola',
            $request->routeIs('login.admin.process') => 'admin',
            default => 'pembeli',
        };

        // Pastikan akun sesuai dengan halaman login.
        if ($user->role !== $expectedRole) {
            return back()->withErrors([
                'email_or_username' => 'Akun tidak sesuai dengan halaman login ini.'
            ])->onlyInput('email_or_username');
        }

        // Periksa status akun.
        if ($user->status_akun !== 'aktif') {
            $messages = [
                'menunggu_persetujuan' => 'Akun Pengelola Anda masih menunggu persetujuan Admin.',
                'nonaktif' => 'Akun Anda sedang dinonaktifkan. Hubungi Admin untuk informasi lebih lanjut.',
                'ditolak' => 'Pendaftaran akun Pengelola Anda ditolak oleh Admin.',
            ];

            return back()->withErrors([
                'email_or_username' => $messages[$user->status_akun]
                    ?? 'Akun belum dapat digunakan.'
            ])->onlyInput('email_or_username');
        }

        // Login berhasil.
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return match ($user->role) {
            'pembeli' => redirect()->intended(route('pembeli.dashboard')),
            'pengelola' => redirect()->intended(route('pengelola.dashboard')),
            'admin' => redirect()->intended(route('admin.dashboard')),
            default => tap(
                redirect()->route('login'),
                fn() => Auth::logout()
            ),
        };
    }


    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Anda berhasil logout.');
    }

    /*
    |--------------------------------------------------------------------------
    | PROFIL
    |--------------------------------------------------------------------------
    */


    public function editProfile()
    {
        if (strtolower(Auth::user()->role) === 'pembeli') {
            return view('roles.pembeli.profil');
        }

        return view('auth.profile');
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $rules = [
            'nama' => ['required', 'string', 'max:100'],
        ];

        if (in_array($user->role, ['pembeli', 'pengelola'])) {
            $rules['no_whatsapp'] = ['required', 'string', 'max:20'];
        }

        if ($user->role === 'pengelola') {
            $rules['nama_titik_kumpul'] = ['required', 'string', 'max:150'];
            $rules['lokasi'] = ['required', 'string', 'max:500'];
        }

        if ($request->filled('password')) {
            $rules['password'] = ['required', 'string', 'min:8', 'confirmed'];
            $rules['password_lama'] = ['required', 'current_password'];
        }

        $data = $request->validate($rules);

        $user->nama = $data['nama'];

        if (in_array($user->role, ['pembeli', 'pengelola'])) {
            $user->no_whatsapp = $data['no_whatsapp'];
        }

        if ($user->role === 'pengelola') {
            $user->nama_titik_kumpul = $data['nama_titik_kumpul'];
            $user->lokasi = $data['lokasi'];
        }

        if (!empty($data['password'])) {
            $user->password = $data['password'];
        }

        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui.');
    }


    /*
    |--------------------------------------------------------------------------
    | LUPA PASSWORD
    |--------------------------------------------------------------------------
    */

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $status = Password::sendResetLink($request->only('email'));

        return back()->with(
            $status === Password::RESET_LINK_SENT ? 'success' : 'error',
            __($status)
        );
    }

    public function showResetPassword(string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => request('email')
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed'
        ]);

        $status = Password::reset(
            $request->only(
                'email',
                'password',
                'password_confirmation',
                'token'
            ),
            function (Pengguna $user, string $password) {
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60)
                ])->save();

                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('success', __($status))
            : back()->withErrors(['email' => __($status)]);
    }

    public function showLoginAdmin()
    {
        return view('auth.login-admin');
    }
}
