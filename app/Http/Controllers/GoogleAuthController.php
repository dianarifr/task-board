<?php

namespace App\Http\Controllers;

use App\Actions\FindOrCreateGoogleUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleAuthController extends Controller
{
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback(Request $request, FindOrCreateGoogleUser $findOrCreateGoogleUser): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable $exception) {
            report($exception);

            return redirect()
                ->route('login')
                ->withErrors(['google' => 'Login Google gagal. Silakan coba lagi.']);
        }

        $email = (string) $googleUser->getEmail();

        if ($email === '') {
            return redirect()
                ->route('login')
                ->withErrors(['google' => 'Akun Google tidak mengirim alamat email.']);
        }

        $user = $findOrCreateGoogleUser->handle(
            googleId: (string) $googleUser->getId(),
            name: $googleUser->getName() ?: ($googleUser->getNickname() ?: 'Pengguna'),
            email: $email,
            avatarUrl: $googleUser->getAvatar(),
        );

        Auth::login($user, remember: true);

        $request->session()->regenerate();

        return redirect()->intended(route('boards.index'));
    }
}
