<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Otp;
use Illuminate\Support\Carbon;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Twilio\Rest\Client;

class OtpLoginController extends Controller
{
    public function showMobileForm()
    {
        return view('auth.login');
    }

    // ===============================
    // SEND OTP
    // ===============================
    public function sendOtp(Request $request)
    {
        $request->validate([
            'mobile' => 'required|digits:10'
        ]);

        // 1️⃣ Find user by mobile
        $user = User::where('mobile', $request->mobile)->first();

        // 2️⃣ If user not found → stop
        if (!$user) {
            return back()->withErrors([
                'mobile' => 'Mobile number not registered'
            ]);
        }

        // 3️⃣ Generate OTP
        $otp = rand(100000, 999999);

         $twilio = new Client(
            env('TWILIO_SID'),
            env('TWILIO_AUTH_TOKEN')
        );

        $twilio->messages->create(
            '+91' . $request->mobile,
            [
                'from' => env('TWILIO_PHONE'),
                'body' => "Your OTP is: $otp"
            ]
        );

        // 4️⃣ Save OTP using user_id
        Otp::updateOrCreate(
            ['user_id' => $user->id],
            [
                'otp' => $otp,
                'expires_at' => Carbon::now()->addMinutes(5),
            ]
        );

        // 5️⃣ Store user_id in session
        session(['otp_user_id' => $user->id]);

        // 6️⃣ For testing
        logger("OTP for {$request->mobile} is {$otp}");

        return redirect()->route('verify.otp');
    }

    public function showOtpForm()
    {
        return view('auth.verify-otp');
    }

    // ===============================
    // VERIFY OTP
    // ===============================
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6'
        ]);

        $userId = session('otp_user_id');

        if (!$userId) {
            return redirect()->route('login')
                ->withErrors(['mobile' => 'Session expired. Try again']);
        }

        // 1️⃣ Verify OTP using user_id
        $otpRecord = Otp::where('user_id', $userId)
            ->where('otp', $request->otp)
            ->where('expires_at', '>', now())
            ->first();

        if (!$otpRecord) {
            return back()->withErrors(['otp' => 'Invalid or expired OTP']);
        }

        // 2️⃣ Login user
        Auth::loginUsingId($userId);

        // 3️⃣ Delete OTP after successful login
        $otpRecord->delete();

        return redirect('/dashboard');
    }
}
