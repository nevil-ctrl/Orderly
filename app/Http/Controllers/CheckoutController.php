<?php

namespace App\Http\Controllers;

use App\Mail\OrderConfirmation;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;

class CheckoutController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Ваша корзина пуста');
        }

        $totalPrice = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['qty'];
        });

        return view('checkout.index', compact('cart', 'totalPrice'));
    }

    public function store(Request $request)
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Ваша корзина пуста');
        }

        $data = $request->validate([
            'type' => 'required|in:delivery,pickup',
            'phone' => 'required|string|max:255',
            'address' => 'required_if:type,delivery|nullable|string|max:500',
        ]);

        $total = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['qty'];
        });

        // Создаем заказ
        $order = Order::create([
            'user_id' => Auth::id(),
            'type' => $data['type'],
            'phone' => $data['phone'],
            'address' => $data['address'] ?? null,
            'total' => $total,
            'status' => 'new',
        ]);

        // Создаем позиции заказа
        foreach ($cart as $productId => $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $productId,
                'price' => $item['price'],
                'quantity' => $item['qty'],
            ]);
        }

        // Отправляем email пользователю
        try {
            $userEmail = Auth::user()->email;
            if ($userEmail) {
                $order->load('items.product'); // Загружаем связи для email
                Mail::to($userEmail)->send(new OrderConfirmation($order));
            }
        } catch (\Exception $e) {
            // Логируем ошибку, но не прерываем процесс
            \Log::error('Failed to send order email: ' . $e->getMessage());
        }

        // Очищаем корзину
        Session::forget('cart');

        return redirect()->route('order.success', $order->id)->with('success', 'Заказ успешно оформлен!');
    }
}
