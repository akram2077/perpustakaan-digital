<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            return redirect()
                ->route('login')
                ->with('error', 'Gagal masuk dengan Google. Silakan coba lagi.');
        }

        $user = User::where('google_id', $googleUser->getId())
            ->orWhere('email', $googleUser->getEmail())
            ->first();

        if ($user) {
            if (empty($user->google_id)) {
                $user->update(['google_id' => $googleUser->getId()]);
            }
        } else {
            $anggotaRoleId = DB::table('roles')
                ->whereRaw('LOWER(name_role) = ?', ['anggota'])
                ->value('id');

            if (!$anggotaRoleId) {
                return redirect()
                    ->route('login')
                    ->with('error', 'Role anggota belum tersedia di database.');
            }

            $user = User::create([
                'role_id'      => $anggotaRoleId,
                'nama_lengkap' => $googleUser->getName() ?: $googleUser->getEmail(),
                'email'        => $googleUser->getEmail(),
                'google_id'    => $googleUser->getId(),
                'password'     => Hash::make(Str::random(32)),
            ]);
        }

        Auth::login($user);

        return $user->isAnggota()
            ? redirect()->route('katalog.index')
            : redirect()->route('dashboard');
    }
}