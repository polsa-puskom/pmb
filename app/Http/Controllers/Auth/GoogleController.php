<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        $googleUser = Socialite::driver('google')->stateless()->user();

        $user = User::firstOrCreate(
            ['email' => $googleUser->getEmail()],
            [
                'name' => $googleUser->getName(),
                'password' => bcrypt(uniqid()),
                'email_verified_at' => now(),
                'google_id' => $googleUser->getId(),
                'has_chosen_path' => false,
            ]
        );

        Auth::login($user);

        // Kalau user belum pilih jalur (login Google pertama kali), arahkan ke pilih jalur
        if (!$user->has_chosen_path && !$user->hasAnyRole(['admin', 'panitia', 'keuangan'])) {
            return redirect()->route('register.choose-path');
        }

        return redirect()->route('dashboard');
    }
}
