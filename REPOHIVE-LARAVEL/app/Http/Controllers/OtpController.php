<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OtpController extends Controller
{
    public function validate(Request $request)
    {
        $request->validate(['otp_code' => 'required|digits:6']);

        $submitted = $request->input('otp_code');
        $stored    = session('otp_code');

        if (!$stored) {
            return back()->with('otp_error', 'OTP has expired. Please request a new one.');
        }

        if ($submitted === $stored) {
            $target = session('otp_target');
            session()->forget('otp_code');
            session(['verified_user' => $target]);
            return redirect()->route('mailbox');
        }

        return back()->with('otp_error', 'Invalid OTP. Please try again.');
    }
}
