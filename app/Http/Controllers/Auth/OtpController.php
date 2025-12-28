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
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function send(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $email = trim($data['email']);
        $code = random_int(100000, 999999);

        Cache::put("otp:{$email}", $code, now()->addMinutes(5));

        // Отправка email
        $this->sendEmail($email, $code);

        // Логируем для отладки
        Log::info("OTP for {$email}: {$code}");

        return response()->json(['status' => 'ok', 'message' => 'OTP sent'], 200);
    }

    private function sendEmail($email, $message)
    {
        // Используем встроенную почтовую систему Laravel
        try {
            \Mail::raw($message, function ($mail) use ($email) {
                $mail->to($email)
                     ->subject('Код подтверждения');
            });
        } catch (\Exception $e) {
            Log::error('Email sending failed: ' . $e->getMessage());
        }

        // Пока что просто логируем (для тестирования)
        Log::info("Email to {$email}: {$message}");
    }

    public function verify(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'code' => ['required', 'digits:6'],
        ]);

        $email = trim($data['email']);
        $code = $data['code'];

        $cached = Cache::get("otp:{$email}");

        Log::info("Verifying OTP for {$email}: input {$code}, cached {$cached}");

        if (! $cached || (string) $cached !== (string) $code) {
            Log::warning("OTP verification failed for {$email}: cached={$cached}, input={$code}");
            return response()->json(['status' => 'error', 'message' => 'Invalid or expired code'], 422);
        }

        // Удаляем код только при успешной верификации
        Cache::forget("otp:{$email}");

        $user = User::firstOrCreate(
            ['email' => $email],
            ['name' => null, 'phone' => null, 'password' => null]
        );

        $user->email_verified_at = now();
        $user->save();

        Auth::login($user);

        return response()->json(['status' => 'ok', 'message' => 'Authenticated', 'user' => $user], 200);
    }
}
