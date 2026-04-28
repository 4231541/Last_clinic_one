<?php

namespace App\Http\Controllers\Api\v1;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Mail\OtpMail;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role'     => 'required|in:patient,doctor,admin'
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => bcrypt($request->password),
            'role'     => $request->role
        ]);

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json(compact('user', 'token'));
    }

    public function login(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid'], 401);
        }

        $tokens = $this->createTokens($user);

        return response()->json([
            'user' => $user,
            ...$tokens
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out']);
    }

    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ]);

        $existing = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if ($existing && Carbon::parse($existing->created_at)->addMinutes(1)->isFuture()) {
            return response()->json(['message' => 'Try again later'], 429);
        }

        $otp = rand(100000, 999999);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            [
                'otp'        => $otp,
                'created_at' => now()
            ]
        );

        Mail::to($request->email)->send(new OtpMail($otp));

        return response()->json([
            'message' => 'OTP sent to email successfully'
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'otp'      => 'required',
            'password' => 'required|min:6'
        ]);

        $record = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->where('otp', $request->otp)
            ->first();

        if (!$record) {
            return response()->json(['message' => 'Invalid OTP'], 400);
        }

        if (Carbon::parse($record->created_at)->addMinutes(10)->isPast()) {
            return response()->json(['message' => 'OTP expired'], 400);
        }

        User::where('email', $request->email)->update([
            'password' => bcrypt($request->password)
        ]);

        DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->delete();

        return response()->json(['message' => 'Password updated']);
    }
    private function createTokens($user)
    {
        $accessToken = $user->createToken('access-token')->plainTextToken;

        $accessTokenModel = $user->tokens()->latest()->first();
        $accessTokenModel->update([
            'expires_at' => now()->addMinutes(15)
        ]);

        $refreshToken = $user->createToken('refresh-token')->plainTextToken;

        $refreshTokenModel = $user->tokens()->latest()->first();
        $refreshTokenModel->update([
            'expires_at' => now()->addDays(7)
        ]);

        return [
            'access_token'  => $accessToken,
            'refresh_token' => $refreshToken,
        ];
    }
    public function refreshToken(Request $request)
    {
        $request->validate([
            'refresh_token' => 'required'
        ]);

        $token = DB::table('personal_access_tokens')
            ->where('token', hash('sha256', explode('|', $request->refresh_token)[1]))
            ->first();

        if (!$token) {
            return response()->json(['message' => 'Invalid refresh token'], 401);
        }

        if (Carbon::parse($token->expires_at)->isPast()) {
            return response()->json(['message' => 'Refresh token expired'], 401);
        }

        $user = User::find($token->tokenable_id);

        DB::table('personal_access_tokens')
            ->where('id', $token->id)
            ->delete();

        $tokens = $this->createTokens($user);

        return response()->json($tokens);
    }
}
