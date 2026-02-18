<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Otp;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendOtpMail;

class EmailOtpLoginController extends Controller
{
    public function showEmailForm()
    {
        return view('email.email-otp');
    }

    // Send OTP to email
    public function sendEmailOtp(Request $request)
    {
         
        $request->validate([
            'email' => 'required|email'
        ]);

        // 1️⃣ Find user by email
        $user = User::where('email', $request->email)->first();
        
 
        if (!$user) {
            // dd($user);
            return back()->withErrors([
                'email' => 'Email not registered'
            ]);
        }

        // 2️⃣ Generate OTP
        $otp = rand(100000, 999999);

        // 3️⃣ Save OTP using user_id
        Otp::updateOrCreate(
            ['user_id' => $user->id],
            [
                'otp' => $otp,
                'expires_at' => Carbon::now()->addMinutes(5),
                

            ]
        );

        // 4️⃣ Send OTP email
        
          Mail::to($user->email)->send(new SendOtpMail($otp));
        // dd($mail);

        // 5️⃣ Store user_id in session
        session(['otp_user_id' => $user->id]);

        return redirect()->route('email.otp.verify');
    }

    // Show OTP form
    public function showOtpForm()
    {
        return view('emails.verify-email-otp');
    }

    // Verify OTP
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6'
        ]);

        $userId = session('otp_user_id');

        $otpRecord = Otp::where('user_id', $userId)
            ->where('otp', $request->otp)
            ->where('expires_at', '>', now())
            ->first();

        if (!$otpRecord) {
            return back()->withErrors(['otp' => 'Invalid or expired OTP']);
        }

        // Login
        Auth::loginUsingId($userId);

        // Delete OTP
        // $otpRecord->delete();

        return redirect('/dashboard');
    }
}   

