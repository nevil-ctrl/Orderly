<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
            'email' => 'required|email|max:255',
            'date' => 'required|date|after:today',
            'time' => 'required|date_format:H:i',
            'guests' => 'required|integer|min:1|max:20',
        ]);

        $data['status'] = Reservation::STATUS_PENDING;
        $data['user_id'] = Auth::id();

        Reservation::create($data);

        return redirect()->back()->with('success', 'Ваша заявка на бронирование принята. Мы свяжемся с вами для подтверждения.');
    }
}
