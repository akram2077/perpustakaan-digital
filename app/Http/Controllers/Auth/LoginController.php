<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            // Pastikan status akun pada tabel users adalah 'active'
            if ($user->status !== 'active') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                $pesanStatus = $user->status === 'suspended'
                    ? 'Akun Anda sedang ditangguhkan (suspended). Silakan hubungi administrator.'
                    : 'Akun Anda berstatus tidak aktif (inactive). Silakan hubungi administrator.';

                return back()
                    ->withInput($request->only('email'))
                    ->with('error', $pesanStatus);
            }

            $request->session()->regenerate();

            if ($user->isAnggota()) {
                return redirect()
                    ->route('katalog.index')
                    ->with('success', 'Selamat datang kembali, ' . $user->nama_lengkap . '!');
            }

            return redirect()
                ->intended(route('dashboard'))
                ->with('success', 'Selamat datang kembali, ' . $user->nama_lengkap . '!');
        }

        return back()
            ->withInput($request->only('email'))
            ->with('error', 'Email atau kata sandi yang Anda masukkan salah.');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Anda telah berhasil keluar dari sistem.');
    }
}