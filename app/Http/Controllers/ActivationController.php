<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use App\Mail\ActivationMail;

class ActivationController extends Controller
{
    // Menampilkan form kirim ulang email aktivasi
    public function showResendForm()
    {
        return view('auth.activation-resend');
    }

    // Proses kirim ulang email aktivasi
    public function resendActivationEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Email tidak ditemukan.']);
        }

        if ($user->is_active) {
            return back()->with('status', 'Akun sudah aktif.');
        }

        // Kirim email aktivasi
        Mail::to($user->email)->send(new ActivationMail($user->activation_link));

        return back()->with('status', 'Email aktivasi berhasil dikirim ulang.');
    }
}
