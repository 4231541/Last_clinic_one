<?php

namespace App\Http\Controllers\Web\Clinic;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\core\OtpVerification;
use Illuminate\Support\Facades\Log; // For mocking email

class SettingsController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        return view('clinic.settings.index', compact('user'));
    }

    public function requestOtp(Request $request)
    {
        $user = auth()->user();
        
        $request->validate([
            'type' => 'required|in:email_change,password_change',
            'new_email' => 'required_if:type,email_change|email|unique:users,email',
            'new_password' => 'required_if:type,password_change|min:8|confirmed',
        ]);

        $code = strtoupper(Str::random(6));
        
        $payload = [];
        if ($request->type === 'email_change') {
            $payload['email'] = $request->new_email;
        } elseif ($request->type === 'password_change') {
            $payload['password'] = Hash::make($request->new_password);
        }

        OtpVerification::create([
            'user_id' => $user->id,
            'code' => $code,
            'type' => $request->type,
            'payload' => $payload,
            'expires_at' => now()->addMinutes(10),
        ]);

        // Mocking email sending
        Log::info("OTP for {$user->email} is: {$code}");

        return response()->json([
            'status' => 'success',
            'message' => 'OTP sent to your email.'
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $user = auth()->user();
        
        $request->validate([
            'code' => 'required|string',
            'type' => 'required|in:email_change,password_change',
        ]);

        $otp = OtpVerification::where('user_id', $user->id)
            ->where('code', $request->code)
            ->where('type', $request->type)
            ->whereNull('verified_at')
            ->where('expires_at', '>', now())
            ->first();

        if (!$otp) {
            return response()->json(['status' => 'error', 'message' => 'Invalid or expired OTP.'], 400);
        }

        $otp->update(['verified_at' => now()]);

        if ($otp->type === 'email_change') {
            $user->update(['email' => $otp->payload['email']]);
            $message = 'Email updated successfully.';
        } elseif ($otp->type === 'password_change') {
            $user->update(['password' => $otp->payload['password']]);
            $message = 'Password updated successfully.';
        }

        return response()->json(['status' => 'success', 'message' => $message]);
    }

    public function updateLocale(Request $request)
    {
        $request->validate([
            'locale' => 'required|in:en,ar',
        ]);

        \Illuminate\Support\Facades\Session::put('locale', $request->locale);

        return redirect()->back()->with('success', __('clinic.settings.save_preferences'));
    }
}
