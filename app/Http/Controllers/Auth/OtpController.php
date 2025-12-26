<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class OtpController extends Controller
{
    public function send(Request $request)
    {
        $data = $request->validate([
            'phone' => ['required', 'string'],
        ]);

        $phone = trim($data['phone']);
        $code = random_int(100000, 999999);

        Cache::put("otp:{$phone}", $code, now()->addMinutes(5));

        Log::info("OTP for {$phone}: {$code}");

        return response()->json(['status' => 'ok', 'message' => 'OTP sent'], 200);
    }

    public function verify(Request $request)
    {
        $data = $request->validate([
            'phone' => ['required', 'string'],
            'code' => ['required', 'digits:6'],
        ]);

        $phone = trim($data['phone']);
        $code = $data['code'];

        $cached = Cache::pull("otp:{$phone}");

        if (! $cached || (string) $cached !== (string) $code) {
            return response()->json(['status' => 'error', 'message' => 'Invalid or expired code'], 422);
        }

        $user = User::firstOrCreate(
            ['phone' => $phone],
            ['name' => null, 'email' => null, 'password' => null]
        );

        $user->phone_verified_at = now();
        $user->save();

        Auth::login($user);

        return response()->json(['status' => 'ok', 'message' => 'Authenticated', 'user' => $user], 200);
    }
}
