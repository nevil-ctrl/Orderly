@extends('layouts.app')

@section('title', 'Бронирование стола')

@section('content')
<section class="py-12 bg-gray-50">
    <div class="max-w-2xl mx-auto px-4">
        <h1 class="text-3xl font-bold text-center mb-8 text-gray-800">Забронировать стол</h1>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('reservations.store') }}" method="POST" class="bg-white p-8 rounded-lg shadow-md">
            @csrf

            <div class="mb-6">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Имя</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500">
            </div>

            <div class="mb-6">
                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Номер телефона</label>
                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500">
            </div>

            <div class="mb-6">
                <label for="date" class="block text-sm font-medium text-gray-700 mb-2">Дата</label>
                <input type="date" id="date" name="date" value="{{ old('date') }}" required min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500">
            </div>

            <div class="mb-6">
                <label for="time" class="block text-sm font-medium text-gray-700 mb-2">Время</label>
                <input type="time" id="time" name="time" value="{{ old('time') }}" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500">
            </div>

            <div class="mb-6">
                <label for="guests" class="block text-sm font-medium text-gray-700 mb-2">Количество гостей</label>
                <select id="guests" name="guests" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500">
                    <option value="">Выберите количество</option>
                    @for($i = 1; $i <= 20; $i++)
                        <option value="{{ $i }}" {{ old('guests') == $i ? 'selected' : '' }}>{{ $i }}</option>
                    @endfor
                </select>
            </div>

            <button type="submit" class="w-full bg-red-500 text-white py-3 px-4 rounded-md hover:bg-red-600 transition duration-300 font-medium">
                Забронировать стол
            </button>
        </form>
    </div>
</section>
@endsection