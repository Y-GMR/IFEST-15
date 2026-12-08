<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class EmailVerificationNotificationController extends Controller
{

    public function getRemaining(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            return response()->json([
                'remaining' => 0,
                'max' => 5,
            ]);
        }

        $max = 5;

        $key = 'email-verification|' . $user->email;

        $remaining = RateLimiter::remaining($key, $max);

        return response()->json([
            'remaining' => $remaining,
            'max' => $max,
        ]);
    }


    /**
     * Send a new email verification notification.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->intended(route('dashboard', absolute: false));
        }

        $key = 'email-verification|' . $user->email;

        $max = 5;
        if (RateLimiter::tooManyAttempts($key, $max)) {
            return back()->withErrors(['email' => 'Anda sudah mencapai batas pengiriman verifikasi hari ini.']);
        }

        RateLimiter::hit($key);

        $user->sendEmailVerificationNotification();

        return back()->with('status', 'verification-link-sent');
    }
}
