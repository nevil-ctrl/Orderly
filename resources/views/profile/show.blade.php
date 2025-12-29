@extends('layouts.app')

@section('title', 'Профиль')

@section('content')
<section class="py-12 bg-gray-50 min-h-screen">
    <div class="max-w-2xl mx-auto px-4">
        <h1 class="text-3xl font-bold text-center mb-8 text-gray-800">Мой профиль</h1>

        <div class="bg-white p-8 rounded-lg shadow-md">
            <div class="mb-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Информация о пользователе</h2>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <p class="text-gray-900 text-lg">{{ $user->email }}</p>
                    </div>

                    @if($user->name)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Имя</label>
                        <p class="text-gray-900 text-lg">{{ $user->name }}</p>
                    </div>
                    @endif

                    @if($user->phone)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Телефон</label>
                        <p class="text-gray-900 text-lg">{{ $user->phone }}</p>
                    </div>
                    @endif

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
                </div>
            </div>

            <div class="mt-8 pt-6 border-t border-gray-200">
                <a href="{{ route('reservations.create') }}" class="inline-block w-full text-center bg-red-500 text-white py-3 px-4 rounded-md hover:bg-red-600 transition duration-300 font-medium">
                    Забронировать стол
                </a>
            </div>
        </div>
    </div>
</section>
@endsection

