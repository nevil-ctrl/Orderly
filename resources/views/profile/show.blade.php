@extends('layouts.app')

@section('title', 'Профиль')

@section('content')
<section class="py-12 bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto px-4">
        <h1 class="text-3xl font-bold text-center mb-8 text-gray-800">Мой профиль</h1>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Информация о пользователе -->
            <div class="bg-white p-8 rounded-lg shadow-md">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Информация о пользователе</h2>
                
                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PATCH')
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <p class="text-gray-900 text-lg">{{ $user->email }}</p>
                            <p class="text-xs text-gray-500 mt-1">Email нельзя изменить</p>
                        </div>

                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Имя</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500"
                                   placeholder="Введите ваше имя">
                            @error('name')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Телефон</label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone', $user->phone) }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500"
                                   placeholder="+7 (999) 999-99-99">
                            @error('phone')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email подтвержден</label>
                            <p class="text-gray-900 text-lg">
                                @if($user->email_verified_at)
                                    <span class="text-green-600">✓ Да ({{ $user->email_verified_at->format('d.m.Y H:i') }})</span>
                                @else
                                    <span class="text-red-600">✗ Нет</span>
                                @endif
                            </p>
                        </div>

                        <button type="submit" class="w-full bg-red-500 text-white py-3 px-4 rounded-md hover:bg-red-600 transition duration-300 font-medium">
                            Сохранить изменения
                        </button>
                    </div>
                </form>
            </div>

            <!-- История заказов -->
            <div class="bg-white p-8 rounded-lg shadow-md">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">История заказов</h2>
                
                @if($orders->count() > 0)
                    <div class="space-y-4 max-h-96 overflow-y-auto">
                        @foreach($orders as $order)
                            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                                <div class="flex justify-between items-start mb-2">
                                    <div>
                                        <div class="font-semibold text-gray-800">Заказ #{{ $order->id }}</div>
                                        <div class="text-sm text-gray-500">{{ $order->created_at->format('d.m.Y H:i') }}</div>
                                    </div>
                                    <div class="text-right">
                                        <div class="font-bold text-red-600">{{ number_format($order->total, 0, ',', ' ') }} ₽</div>
                                        <div class="text-xs text-gray-500">
                                            @if($order->status === 'new')
                                                <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded">Новый</span>
                                            @elseif($order->status === 'confirmed')
                                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded">Подтвержден</span>
                                            @elseif($order->status === 'completed')
                                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded">Выполнен</span>
                                            @else
                                                <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded">{{ $order->status }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="text-sm text-gray-600 mb-2">
                                    <div>Тип: {{ $order->type === 'delivery' ? 'Доставка' : 'Самовывоз' }}</div>
                                    @if($order->address)
                                        <div>Адрес: {{ $order->address }}</div>
                                    @endif
                                    <div>Телефон: {{ $order->phone }}</div>
                                </div>

                                <div class="mt-2 pt-2 border-t border-gray-200">
                                    <div class="text-xs text-gray-500 mb-1">Состав заказа:</div>
                                    <div class="space-y-1">
                                        @foreach($order->items as $item)
                                            <div class="text-sm text-gray-700">
                                                {{ $item->product->name ?? 'Товар #' . $item->product_id }} 
                                                × {{ $item->quantity }} 
                                                = {{ number_format($item->price * $item->quantity, 0, ',', ' ') }} ₽
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8 text-gray-500">
                        <p>У вас пока нет заказов</p>
                        <a href="{{ route('home') }}" class="text-red-500 hover:text-red-600 mt-2 inline-block">
                            Перейти к меню
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <div class="mt-6 bg-white p-8 rounded-lg shadow-md">
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="{{ route('reservations.create') }}" class="flex-1 text-center bg-red-500 text-white py-3 px-4 rounded-md hover:bg-red-600 transition duration-300 font-medium">
                    Забронировать стол
                </a>
                <a href="{{ route('home') }}" class="flex-1 text-center bg-gray-500 text-white py-3 px-4 rounded-md hover:bg-gray-600 transition duration-300 font-medium">
                    На главную
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
