@extends('layouts.app')

@section('title', 'Заказ оформлен')

@section('content')
<section class="py-12 bg-gray-50 min-h-screen">
    <div class="max-w-2xl mx-auto px-4">
        <div class="bg-white p-8 rounded-lg shadow-md text-center">
            <div class="mb-6">
                <svg class="w-16 h-16 text-green-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <h1 class="text-3xl font-bold mb-4 text-gray-800">Спасибо за заказ!</h1>
            <p class="text-gray-600 mb-6">Ваш заказ успешно оформлен</p>

            <div class="bg-gray-50 p-6 rounded-lg mb-6 text-left">
                <div class="space-y-3">
                    <div><strong>Номер заказа:</strong> #{{ $order->id }}</div>
                    <div><strong>Тип заказа:</strong> {{ $order->type === 'delivery' ? 'Доставка' : 'Самовывоз' }}</div>
                    @if($order->address)
                    <div><strong>Адрес:</strong> {{ $order->address }}</div>
                    @endif
                    <div><strong>Телефон:</strong> {{ $order->phone }}</div>
                    <div><strong>Сумма:</strong> {{ number_format($order->total, 0, ',', ' ') }} ₽</div>
                    <div><strong>Статус:</strong> Новый</div>
                </div>
            </div>

            <p class="text-gray-600 mb-6">На ваш email отправлено подтверждение заказа. Мы свяжемся с вами для уточнения деталей.</p>

            <div class="flex gap-4 justify-center">
                <a href="{{ route('home') }}" class="px-6 py-2 bg-red-500 text-white rounded-md hover:bg-red-600 transition">
                    На главную
                </a>
                <a href="{{ route('profile.show') }}" class="px-6 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600 transition">
                    В профиль
                </a>
            </div>
        </div>
    </div>
</section>
@endsection

