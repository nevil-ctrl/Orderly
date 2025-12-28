@extends('layouts.app')

@section('title', 'Вход')

@section('content')
<section class="py-12 bg-gray-50">
    <div class="max-w-md mx-auto px-4">
        <h1 class="text-3xl font-bold text-center mb-8 text-gray-800">Вход по email</h1>

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div id="phone-step" class="bg-white p-8 rounded-lg shadow-md">
            <form id="send-otp-form">
                @csrf
                <div class="mb-6">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input type="email" id="email" name="email" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500"
                           placeholder="user@example.com">
                </div>

                <button type="submit" id="send-otp-btn" class="w-full bg-red-500 text-white py-3 px-4 rounded-md hover:bg-red-600 transition duration-300 font-medium">
                    Отправить код на email
                </button>
            </form>
        </div>

        <div id="otp-step" class="bg-white p-8 rounded-lg shadow-md hidden">
            <form id="verify-otp-form">
                @csrf
                <div class="mb-6">
                    <label for="otp-code" class="block text-sm font-medium text-gray-700 mb-2">Код из email</label>
                    <input type="text" id="otp-code" name="code" required maxlength="6"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 text-center text-2xl tracking-widest"
                           placeholder="123456">
                </div>

                <button type="submit" id="verify-otp-btn" class="w-full bg-red-500 text-white py-3 px-4 rounded-md hover:bg-red-600 transition duration-300 font-medium">
                    Войти
                </button>

                <button type="button" id="back-btn" class="w-full mt-4 bg-gray-500 text-white py-2 px-4 rounded-md hover:bg-gray-600 transition duration-300">
                    Назад
                </button>
            </form>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const phoneStep = document.getElementById('phone-step');
    const otpStep = document.getElementById('otp-step');
    const sendOtpForm = document.getElementById('send-otp-form');
    const verifyOtpForm = document.getElementById('verify-otp-form');
    const backBtn = document.getElementById('back-btn');
    const emailInput = document.getElementById('email');
    let currentEmail = '';

    sendOtpForm.addEventListener('submit', function(e) {
        e.preventDefault();
        currentEmail = emailInput.value;

        fetch('{{ route("auth.send-otp") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ email: currentEmail })
        })
        .then(response => {
            console.log('Response status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('Data:', data);
            if (data.status === 'ok') {
                phoneStep.classList.add('hidden');
                otpStep.classList.remove('hidden');
                document.getElementById('otp-code').focus();
            } else {
                alert('Ошибка отправки email: ' + (data.message || ''));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Произошла ошибка: ' + error.message);
        });
    });

    verifyOtpForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const code = document.getElementById('otp-code').value;

        fetch('{{ route("auth.verify-otp") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ email: currentEmail, code: code })
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'ok') {
                window.location.href = '{{ route("reservations.create") }}';
            } else {
                alert(data.message || 'Неверный код');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Произошла ошибка');
        });
    });

    backBtn.addEventListener('click', function() {
        otpStep.classList.add('hidden');
        phoneStep.classList.remove('hidden');
        emailInput.focus();
    });
});
</script>
@endsection