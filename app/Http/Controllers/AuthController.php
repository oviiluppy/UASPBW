<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showForgotPassword()
    {
        return view('auth.password', ['token' => null, 'email' => null]);
    }

    public function sendResetLink(Request $request)
    {
        $data = $request->validate(['email' => 'required|email']);

        if (User::where('email', $data['email'])->where('role', 'pemilik')->exists()) {
            Password::sendResetLink(['email' => $data['email']]);
        }

        return back()->with(
            'status',
            'Jika alamat tersebut terdaftar sebagai email admin, tautan reset akan dikirim apabila permintaan memenuhi batas pengiriman.'
        );
    }

    public function showResetPassword(Request $request, string $token)
    {
        return view('auth.password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $data = $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if (!User::where('email', $data['email'])->where('role', 'pemilik')->exists()) {
            return back()->withErrors([
                'email' => 'Tautan reset tidak valid atau sudah kedaluwarsa.',
            ])->withInput(['email' => $data['email']]);
        }

        $status = Password::reset(
            $data,
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('status', 'Kata sandi admin berhasil diubah. Silakan masuk dengan kata sandi baru.');
        }

        return back()->withErrors([
            'email' => 'Tautan reset tidak valid atau sudah kedaluwarsa. Silakan minta tautan baru.',
        ])->withInput(['email' => $data['email']]);
    }

    public function login(Request $request)
    {
        $cred = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($cred + ['aktif' => true], $request->boolean('ingat'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()
            ->withErrors(['login' => 'Email atau kata sandi tidak cocok. Periksa kembali data Anda lalu coba lagi.'])
            ->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}