<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Form Login Anggota
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Form Login Petugas & Admin
    public function showStaffLoginForm()
    {
        return view('auth.login-staff');
    }

    // Proses Login Khusus Anggota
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

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::user();

            // Tolak jika yang login bukan Anggota
            if (!$user->isAnggota()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()
                    ->withInput($request->only('email'))
                    ->with('error', 'Akun Petugas/Admin silakan masuk melalui Portal Login Petugas & Admin.');
            }

            if ($user->status !== 'active') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()
                    ->withInput($request->only('email'))
                    ->with('error', 'Akun Anda tidak aktif atau ditangguhkan. Silakan hubungi petugas perpustakaan.');
            }

            $request->session()->regenerate();

            return redirect()
                ->route('katalog.index')
                ->with('success', 'Selamat datang kembali, ' . $user->nama_lengkap . '!');
        }

        return back()
            ->withInput($request->only('email'))
            ->with('error', 'Email atau kata sandi anggota salah.');
    }

    // Proses Login Khusus Petugas & Admin
    public function loginStaff(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::user();

            // Tolak jika yang login adalah Anggota
            if ($user->isAnggota()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()
                    ->withInput($request->only('email'))
                    ->with('error', 'Akun Anggota silakan masuk melalui Portal Login Anggota.');
            }

            if ($user->status !== 'active') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()
                    ->withInput($request->only('email'))
                    ->with('error', 'Akun staf Anda tidak aktif atau ditangguhkan. Hubungi administrator.');
            }

            $request->session()->regenerate();

            return redirect()
                ->intended(route('dashboard'))
                ->with('success', 'Selamat datang kembali, ' . $user->nama_lengkap . '!');
        }

        return back()
            ->withInput($request->only('email'))
            ->with('error', 'Email atau kata sandi petugas/admin salah.');
    }

    public function logout(Request $request)
    {
        $isStaff = Auth::check() && !Auth::user()->isAnggota();

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route($isStaff ? 'login.staff' : 'login')
            ->with('success', 'Anda telah berhasil keluar dari sistem.');
    }
}