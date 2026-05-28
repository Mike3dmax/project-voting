<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmailVerificationNotificationController extends Controller
{
    /**
     * Send a new email verification notification.
     */
    public function store(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            $redirect = redirect()->intended(route('dashboard', absolute: false))->getTargetUrl();
            if ($request->ajax()) {
                return response()->json(['message' => 'Email already verified.', 'redirect' => $redirect]);
            }
            return redirect()->intended(route('dashboard', absolute: false));
        }

        $request->user()->sendEmailVerificationNotification();

        if ($request->ajax()) {
            return response()->json(['message' => 'Verification link sent.']);
        }
        return back()->with('status', 'verification-link-sent');
    }
}
