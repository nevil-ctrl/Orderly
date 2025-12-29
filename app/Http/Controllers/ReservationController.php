<?php

namespace App\Http\Controllers;

use App\Mail\ReservationConfirmation;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class ReservationController extends Controller
{
    public function create()
    {
        return view('reservations.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'date' => 'required|date|after:today',
            'time' => 'required|date_format:H:i',
            'guests' => 'required|integer|min:1|max:20',
        ]);

        $data['status'] = Reservation::STATUS_PENDING;
        $data['user_id'] = Auth::id();

        $reservation = Reservation::create($data);

        // Отправляем email пользователю (если есть email)
        try {
            if (Auth::user() && Auth::user()->email) {
                Mail::to(Auth::user()->email)->send(new ReservationConfirmation($reservation));
            }
        } catch (\Exception $e) {
            // Логируем ошибку, но не прерываем процесс
            \Log::error('Failed to send reservation email: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Ваша заявка на бронирование принята. Мы свяжемся с вами для подтверждения.');
    }
}
