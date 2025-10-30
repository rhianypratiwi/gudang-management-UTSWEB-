<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use App\Models\User;
use App\Mail\ActivationMail;

class AuthController extends Controller
{
    // =========================
    // LOGIN
    // =========================
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !$user->is_active) {
            return back()->withErrors(['email' => 'Akun belum aktif atau tidak ditemukan.']);
        }

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    // =========================
    // REGISTER & AKTIVASI
    // =========================
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // Validasi data
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|confirmed',
        ]);

        // Simpan user ke database
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'is_active' => 0, // belum aktif
            'activation_token' => Str::random(60), // buat token unik
        ]);


        // Kirim email aktivasi
        $activationUrl = route('activate', $user->activation_token);
        Mail::to($user->email)->send(new ActivationMail($activationUrl));


        return redirect()->back()->with('success', 'Silakan cek email untuk aktivasi akun.');
    }

    public function activate($token)
    {
        $user = \App\Models\User::where('activation_token', $token)->first();

        if (!$user) {
            // Token tidak valid
            return redirect('/login')->with('error', 'Token aktivasi tidak valid atau sudah digunakan.');
        }

        // Aktifkan akun
        $user->is_active = 1;
        $user->activation_token = null;
        $user->save();

        return redirect('/login')->with('success', 'Akun berhasil diaktifkan. Silakan login.');
    }
    // Tampilkan form kirim ulang
    // Tampilkan form kirim ulang
    public function showResendForm()
    {
        return view('auth.resend_activation');
    }

    // Proses kirim ulang email aktivasi
    public function resendActivation(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = \App\Models\User::where('email', $request->email)->first();

        if (!$user) {
            return back()->with('error', 'Email tidak ditemukan.');
        }

        if ($user->is_active) {
            return back()->with('error', 'Akun sudah aktif. Silakan login.');
        }

        // Buat token baru
        $user->activation_token = \Illuminate\Support\Str::random(60);
        $user->save();

        // Kirim email aktivasi lagi
        \Mail::to($user->email)->send(new \App\Mail\ActivationMail(route('activate', $user->activation_token)));

        return back()->with('success', 'Email aktivasi berhasil dikirim ulang. Silakan cek inbox email Anda.');
    }
    public function dashboard()
    {
        return view('dashboard'); // pastikan ada file resources/views/dashboard.blade.php
    }


    // =========================
    // LOGOUT
    // =========================
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    // =========================
    // RESET PASSWORD
    // =========================
    public function showForgotPasswordForm()
    {
        return view('auth.forgot_password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', __($status))
            : back()->withErrors(['email' => __($status)]);
    }

    public function showResetForm($token)
    {
        return view('auth.reset_password', ['token' => $token]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|confirmed|min:8',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->password = Hash::make($password);
                $user->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('success', 'Password berhasil direset.')
            : back()->withErrors(['email' => [__($status)]]);
    }
}
