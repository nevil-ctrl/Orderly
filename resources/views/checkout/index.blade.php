@extends('layouts.app')

@section('title', 'Оформление заказа')

@section('content')
<section class="py-12 bg-gray-50 min-h-screen">
    <div class="max-w-2xl mx-auto px-4">
        <h1 class="text-3xl font-bold text-center mb-8 text-gray-800">Оформление заказа</h1>

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white p-8 rounded-lg shadow-md mb-6">
            <h2 class="text-xl font-semibold mb-4">Ваш заказ</h2>
            <div class="space-y-3 mb-6">
                @foreach($cart as $id => $item)
                <div class="flex justify-between items-center border-b pb-3">
                    <div>
                        <div class="font-medium">{{ $item['name'] }}</div>
                        <div class="text-sm text-gray-500">{{ $item['qty'] }} шт. × {{ number_format($item['price'], 0, ',', ' ') }} ₽</div>
                    </div>
                    <div class="font-semibold">{{ number_format($item['price'] * $item['qty'], 0, ',', ' ') }} ₽</div>
                </div>
                @endforeach
            </div>
            <div class="text-xl font-bold text-right">
                Итого: {{ number_format($totalPrice, 0, ',', ' ') }} ₽
            </div>
        </div>

        <form action="{{ route('checkout.store') }}" method="POST" class="bg-white p-8 rounded-lg shadow-md">
            @csrf

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-3">Тип заказа</label>
                <div class="space-y-2">
                    <label class="flex items-center">
                        <input type="radio" name="type" value="delivery" class="mr-2" checked>
                        <span>Доставка</span>
                    </label>
                    <label class="flex items-center">
                        <input type="radio" name="type" value="pickup" class="mr-2">
                        <span>Самовывоз</span>
                    </label>
                </div>
            </div>

            <div class="mb-6">
                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Телефон</label>
                <input type="tel" id="phone" name="phone" value="{{ old('phone', auth()->user()->phone ?? '') }}" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500">
            </div>

            <div class="mb-6" id="address-field">
                <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Адрес доставки</label>
                <input type="text" id="address" name="address" value="{{ old('address') }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500">
            </div>

            <button type="submit" class="w-full bg-red-500 text-white py-3 px-4 rounded-md hover:bg-red-600 transition duration-300 font-medium">
                Подтвердить заказ
            </button>
        </form>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const typeInputs = document.querySelectorAll('input[name="type"]');
    const addressField = document.getElementById('address-field');
    const addressInput = document.getElementById('address');

    typeInputs.forEach(input => {
        input.addEventListener('change', function() {
            if (this.value === 'delivery') {
                addressField.style.display = 'block';
                addressInput.required = true;
            } else {
                addressField.style.display = 'none';
                addressInput.required = false;
            }
        });
    });

    // Проверяем начальное состояние
    if (document.querySelector('input[name="type"]:checked').value === 'pickup') {
        addressField.style.display = 'none';
        addressInput.required = false;
    }
});
</script>
@endsection

