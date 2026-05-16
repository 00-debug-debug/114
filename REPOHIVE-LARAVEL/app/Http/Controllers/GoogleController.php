<?php

namespace App\Http\Controllers;

use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')
            ->with(['prompt' => 'select_account login'])
            ->redirect();
    }

    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            return redirect()->route('google-login')
                ->with('google_error', 'Google sign-in was cancelled or failed. Please try again.');
        }

        session([
            'verified_user'  => $googleUser->getEmail(),
            'user_name'      => $googleUser->getName(),
            'user_avatar'    => $googleUser->getAvatar(),
            'auth_method'    => 'google',
        ]);

        return redirect()->route('mailbox')
            ->with('verified_user', $googleUser->getEmail());
    }
}
