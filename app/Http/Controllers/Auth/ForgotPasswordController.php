<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class ForgotPasswordController extends Controller
{
    // Menampilkan form input email untuk reset password
    public function showForgotForm()
    {
        return view('auth.forgotpassword'); // tambahkan "auth."
    }


    // Mengirimkan link reset ke email
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
            ? back()->with(['status' => 'Link reset password telah dikirim ke email Anda.'])
            : back()->withErrors(['email' => 'Email tidak ditemukan.']);
    }

    // Menangani reset password setelah user klik link
    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|confirmed|min:6',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => bcrypt($password)
                ])->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect('/login')->with('status', 'Password berhasil diubah!')
            : back()->withErrors(['email' => [__($status)]]);
    }
    public function showResetForm(Request $request, $token = null)
    {
        return view('auth.resetpassword', [
            'token' => $token,
            'email' => $request->email
        ]);
    }

}
