<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class OtpController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function send(Request $request)
    {
        try {
            $data = $request->validate([
                'email' => ['required', 'email'],
            ]);

            $email = trim($data['email']);
            $code = random_int(100000, 999999);

            Cache::put("otp:{$email}", $code, now()->addMinutes(5));

            // Отправка email
            $this->sendEmail($email, $code);

            // Логируем для отладки
            Log::info("OTP sent for {$email}: {$code}");

            // В режиме разработки или при использовании драйвера 'log' возвращаем код для отладки
            $mailDriver = config('mail.default', 'smtp');
            $isDevelopment = app()->environment(['local', 'testing']) || $mailDriver === 'log';
            
            $response = [
                'status' => 'ok', 
                'message' => $isDevelopment 
                    ? 'OTP code sent. Check logs or see code below for development.' 
                    : 'OTP sent to your email'
            ];
            
            if ($isDevelopment) {
                $response['debug_code'] = $code;
                $response['debug_message'] = 'For development: OTP code is ' . $code . '. Check storage/logs/laravel.log for details.';
            }

            return response()->json($response, 200);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error in send OTP: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while sending OTP'
            ], 500);
        }
    }

    private function sendEmail($email, $code)
    {
        // Используем встроенную почтовую систему Laravel
        try {
            Mail::raw("Ваш код подтверждения: {$code}", function ($message) use ($email) {
                $message->to($email)
                     ->subject('Код подтверждения');
            });
        } catch (\Exception $e) {
            Log::error('Email sending failed: ' . $e->getMessage());
            Log::error('Email sending exception: ' . $e->getTraceAsString());
            // Не бросаем исключение, чтобы не прерывать процесс
            // Ошибка будет залогирована для отладки
        }
    }

    public function verify(Request $request)
    {
        try {
            $data = $request->validate([
                'email' => ['required', 'email'],
                'code' => ['required', 'string', 'size:6'],
            ]);

            $email = trim($data['email']);
            // Удаляем все нецифровые символы из кода
            $code = preg_replace('/[^0-9]/', '', trim($data['code']));

            if (strlen($code) !== 6) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Код должен содержать 6 цифр'
                ], 422);
            }

            $cached = Cache::get("otp:{$email}");

            Log::info("Verifying OTP for {$email}: input '{$code}', cached '{$cached}'");

            if (! $cached || (string) $cached !== (string) $code) {
                Log::warning("OTP verification failed for {$email}: cached='{$cached}', input='{$code}'");
                return response()->json(['status' => 'error', 'message' => 'Неверный или истекший код'], 422);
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

            Log::info("User authenticated successfully: {$email}");

            return response()->json(['status' => 'ok', 'message' => 'Authenticated', 'user' => $user], 200);
        } catch (ValidationException $e) {
            Log::error('OTP verification validation failed: ' . json_encode($e->errors()));
            return response()->json([
                'status' => 'error',
                'message' => 'Ошибка валидации: ' . implode(', ', array_flatten($e->errors())),
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error in verify OTP: ' . $e->getMessage());
            Log::error('Error trace: ' . $e->getTraceAsString());
            return response()->json([
                'status' => 'error',
                'message' => 'Произошла ошибка при проверке кода: ' . $e->getMessage()
            ], 500);
        }
    }
}
