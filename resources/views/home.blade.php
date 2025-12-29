@extends('layouts.app')

@section('title', 'Главная')

@section('content')
    <section class="relative h-screen overflow-hidden">
        <div class="swiper-container h-full w-full relative z-10">

            @php
                $dir = public_path('img/image');
                $files = [];
                if (is_dir($dir)) {
                    $found = glob($dir.'/*.{jpg,jpeg,png,gif,webp}', GLOB_BRACE) ?: [];
                    foreach ($found as $p) {
                        $files[] = basename($p);
                    }
                }
                $slides = count($files) ? $files : [
                    'https://picsum.photos/1600/900?random=1',
                    'https://picsum.photos/1600/900?random=2',
                    'https://picsum.photos/1600/900?random=3'
                ];
            @endphp

            <div class="swiper-wrapper">
                @foreach($slides as $img)
                    @php
                        $url = preg_match('/^https?:\/\//', $img) ? $img : asset('img/image/'.$img);
                    @endphp
                    <div class="swiper-slide bg-cover bg-center" style="background-image: linear-gradient(rgba(0,0,0,0.25), rgba(0,0,0,0.25)), url('{{ $url }}');">
                    </div>
                @endforeach
            </div>

        </div>

        <div class="absolute inset-0 z-40 flex flex-col items-center justify-center text-white px-4">
            <h2 class="text-5xl md:text-7xl font-extrabold mb-6 text-center drop-shadow-2xl opacity-100">
                Сочное мясо — лучшее в нашем меню
            </h2>
            <p class="text-lg md:text-2xl text-center max-w-3xl mb-8 drop-shadow-lg opacity-100">
                Наш ресторан предлагает авторские рецепты, свежие ингредиенты и уютную атмосферу. Приходите и попробуйте сами!
            </p>

            <div class="flex gap-4 mt-4">
                <a href="#menu" class="inline-flex items-center gap-3 bg-red-500 text-white
                    px-6 py-3 rounded-full hover:bg-red-600 transition-all duration-300 shadow-md">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18" />
                    </svg>
                    <span class="font-semibold">Меню</span>
                </a>

                @auth
                    <a href="#reservation" class="inline-flex items-center gap-3 bg-white text-gray-800
                        px-6 py-3 rounded-full hover:bg-gray-100 transition-all duration-300 shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M12 5v14" />
                        </svg>
                        <span class="font-semibold">Забронировать стол</span>
                    </a>
                @else
                    <a href="{{ route('auth.login') }}" class="inline-flex items-center gap-3 bg-white text-gray-800
                        px-6 py-3 rounded-full hover:bg-gray-100 transition-all duration-300 shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                        </svg>
                        <span class="font-semibold">Войти</span>
                    </a>
                @endauth
            </div>
        </div>

    </section>

    @php
        // passed in route: $categories, $products
    @endphp

    <section id="menu" class="py-12 bg-[#0b0b0b] text-gray-200">
        <div class="max-w-6xl mx-auto px-4">
            <h3 class="text-2xl font-bold mb-6">Наше меню</h3>

            <div class="flex flex-wrap gap-2 mb-8">
                <button onclick="filterCategory('all')" class="px-4 py-2 bg-red-500 text-white rounded-full hover:bg-red-600 transition category-btn active" data-category="all">Все</button>
                @foreach($categories as $category)
                    <button onclick="filterCategory('{{ $category->id }}')" class="px-4 py-2 bg-gray-600 text-white rounded-full hover:bg-gray-700 transition category-btn" data-category="{{ $category->id }}">{{ $category->name }}</button>
                @endforeach
            </div>

            <div id="menu-content">
                @foreach($categories as $category)
                    <div class="mb-8 category-section" data-category="{{ $category->id }}">
                        <h4 class="text-xl font-semibold mb-4">{{ $category->name }}</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                            @foreach($category->products->where('is_active', true) as $product)
                                <div class="recipe-card p-4 flex flex-col items-start bg-[#111] border border-gray-800 text-gray-200 h-full">
                                    <div class="w-full h-40 overflow-hidden rounded-xl mb-4">
                                        <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover transform hover:scale-105 transition-transform duration-300">
                                    </div>

                                    <h5 class="font-bold text-lg mb-2">{{ $product->name }}</h5>

                                    <p class="text-gray-300 text-sm mb-4">{{ $product->description }}</p>

                                    <div class="flex items-center justify-between w-full mt-auto">
                                        <span class="text-gray-200 font-bold text-lg">{{ number_format($product->price, 0, ',', ' ') }} ₽</span>

                                        <button onclick="addToCart({{ $product->id }}, '{{ $product->name }}')" class="px-4 py-2 rounded-full bg-red-500 text-white hover:bg-red-600 transition font-medium">
                                            В корзину
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
    </section>

    <section id="about" class="py-12 bg-[#0b0b0b] text-gray-200">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex flex-col lg:flex-row items-center gap-8">
                <div class="lg:w-1/2">
                    <h3 class="text-3xl font-bold mb-6">О ресторане</h3>
                    <p class="text-gray-300 mb-6">
                        Наш ресторан — это место, где сочетаются уютная атмосфера, качественные продукты и авторская кухня. Мы готовим блюда с вниманием к деталям и создаём пространство, в которое хочется возвращаться снова и снова. Идеально подойдёт как для семейного ужина, так и для встречи с друзьями.
                    </p>
                    @auth
                        <a href="#reservation" class="inline-flex items-center gap-3 bg-red-500 text-white px-6 py-3 rounded-full hover:bg-red-600 transition-all duration-300 shadow-md">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M12 5v14" />
                            </svg>
                            <span class="font-semibold">Забронировать стол</span>
                        </a>
                    @else
                        <a href="{{ route('auth.login') }}" class="inline-flex items-center gap-3 bg-red-500 text-white px-6 py-3 rounded-full hover:bg-red-600 transition-all duration-300 shadow-md">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                            </svg>
                            <span class="font-semibold">Войти для бронирования</span>
                        </a>
                    @endauth
                </div>
                <div class="lg:w-1/2">
                    <img src="{{ asset('img/image/image.png') }}" alt="Ресторан" class="w-full h-64 object-cover rounded-lg">
                </div>
            </div>
        </div>
    </section>

    <section id="reservation" class="py-12 bg-[#0b0b0b] text-gray-200">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex flex-col lg:flex-row items-start gap-8">
                <div class="lg:w-1/2">
                    <h3 class="text-3xl font-bold mb-2">Столик для вас</h3>
                    <p class="text-gray-300 mb-6">Забронируйте столик онлайн за несколько секунд</p>
                    <form action="{{ route('reservations.store') }}" method="POST" class="space-y-4">
                        @csrf

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-300 mb-2">Имя</label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                                       class="w-full px-4 py-3 bg-[#111] border border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 text-lg text-white">
                            </div>

                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-300 mb-2">Номер телефона</label>
                                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required
                                       class="w-full px-4 py-3 bg-[#111] border border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 text-lg text-white">
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <label for="date" class="block text-sm font-medium text-gray-300 mb-2">Дата</label>
                                <input type="date" id="date" name="date" value="{{ old('date') }}" required min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                       class="w-full px-4 py-3 bg-[#111] border border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 text-lg text-white">
                            </div>

                            <div>
                                <label for="time" class="block text-sm font-medium text-gray-300 mb-2">Время</label>
                                <input type="time" id="time" name="time" value="{{ old('time') }}" required
                                       class="w-full px-4 py-3 bg-[#111] border border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 text-lg text-white">
                            </div>

                            <div>
                                <label for="guests" class="block text-sm font-medium text-gray-300 mb-2">Гости</label>
                                <select id="guests" name="guests" required
                                        class="w-full px-4 py-3 bg-[#111] border border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 text-lg text-white">
                                    <option value="">Кол-во</option>
                                    @for($i = 1; $i <= 20; $i++)
                                        <option value="{{ $i }}" {{ old('guests') == $i ? 'selected' : '' }}>{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-red-500 text-white py-4 px-4 rounded-lg hover:bg-red-600 transition duration-300 font-medium text-lg">
                            Забронировать
                        </button>
                    </form>
                </div>
                <div class="lg:w-1/2">
                    <img src="{{ asset('img/image/image.png') }}" alt="Ресторан" class="w-full h-96 object-cover rounded-lg">
                </div>
            </div>
        </div>
    </section>

    <section id="contacts" class="py-12 bg-[#0b0b0b] text-gray-200">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex flex-col lg:flex-row gap-8">
                <div class="lg:w-1/2">
                    <h3 class="text-3xl font-bold mb-6">Контакты</h3>
                    <div class="space-y-4">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <span class="text-gray-300">+996 XXX XXX XXX</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span class="text-gray-300">г. Бишкек, ул. Примерная, 10</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span class="text-gray-300">Пн–Вс: 10:00 – 23:00</span>
                        </div>
                        <a href="#" class="inline-flex items-center gap-3 bg-red-500 text-white px-6 py-3 rounded-full hover:bg-red-600 transition-all duration-300 shadow-md">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                            </svg>
                            <span class="font-semibold">Как добраться</span>
                        </a>
                    </div>
                </div>
                <div class="lg:w-1/2">
                    <div class="h-64 bg-[#111] rounded-lg overflow-hidden border border-gray-600">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2923.967!2d74.5698!3d42.8746!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x389ec9b8b8b8b8b8b%3A0x8b8b8b8b8b8b8b8b!2sBishkek%2C%20Kyrgyzstan!5e0!3m2!1sen!2s!4v1234567890!5m2!1sen!2s" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        // Smooth scroll for navigation
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const href = this.getAttribute('href');
                if (href !== '#') {
                    const target = document.querySelector(href);
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                }
            });
        });

        // Open login modal function
        function openLoginModal() {
            const loginModal = document.getElementById('login-modal');
            const emailModalInput = document.getElementById('email-modal');
            loginModal.classList.remove('hidden');
            emailModalInput.focus();
        }


        // Category filtering
        function filterCategory(categoryId) {
            const sections = document.querySelectorAll('.category-section');
            const buttons = document.querySelectorAll('.category-btn');

            buttons.forEach(btn => btn.classList.remove('active', 'bg-red-500', 'hover:bg-red-600'));
            buttons.forEach(btn => btn.classList.add('bg-gray-600', 'hover:bg-gray-700'));

            if (categoryId === 'all') {
                sections.forEach(section => section.style.display = 'block');
                document.querySelector('[data-category="all"]').classList.add('active', 'bg-red-500', 'hover:bg-red-600');
                document.querySelector('[data-category="all"]').classList.remove('bg-gray-600', 'hover:bg-gray-700');
            } else {
                sections.forEach(section => {
                    if (section.dataset.category === categoryId) {
                        section.style.display = 'block';
                    } else {
                        section.style.display = 'none';
                    }
                });
                document.querySelector(`[data-category="${categoryId}"]`).classList.add('active', 'bg-red-500', 'hover:bg-red-600');
                document.querySelector(`[data-category="${categoryId}"]`).classList.remove('bg-gray-600', 'hover:bg-gray-700');
            }
        }

        function addToCart(productId, productName) {
            // Disable button temporarily
            const button = event.target;
            const originalText = button.innerText;
            button.innerText = 'Добавление...';
            button.disabled = true;

            fetch('{{ route('cart.store') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ product_id: productId, qty: 1 })
            })
            .then(r => {
                if (!r.ok) {
                    throw new Error('Network response was not ok');
                }
                return r.json();
            })
            .then(data => {
                if (data.success) {
                    // Update cart count
                    const el = document.getElementById('cart-count');
                    if (el) el.innerText = data.totalQty;

                    // Show success notification
                    showNotification(productName + ' добавлен в корзину', 'success');
                } else {
                    showNotification('Ошибка добавления в корзину', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Ошибка сети. Попробуйте еще раз.', 'error');
            })
            .finally(() => {
                // Re-enable button
                button.innerText = originalText;
                button.disabled = false;
            });
        }

        function showNotification(message, type = 'success') {
            // Remove existing notifications
            const existing = document.querySelectorAll('.cart-notification');
            existing.forEach(el => el.remove());

            // Create new notification
            const notification = document.createElement('div');
            notification.className = `cart-notification fixed right-6 bottom-6 px-6 py-3 rounded-lg shadow-lg z-50 transform transition-all duration-300 translate-x-full`;
            notification.innerHTML = `
                <div class="flex items-center gap-3">
                    <div class="flex-shrink-0">
                        ${type === 'success'
                            ? '<svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>'
                            : '<svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>'
                        }
                    </div>
                    <p class="text-sm font-medium ${type === 'success' ? 'text-green-800' : 'text-red-800'}">${message}</p>
                </div>
            `;

            // Set background color based on type
            if (type === 'success') {
                notification.classList.add('bg-green-50', 'border', 'border-green-200');
            } else {
                notification.classList.add('bg-red-50', 'border', 'border-red-200');
            }

            document.body.appendChild(notification);

            // Animate in
            setTimeout(() => {
                notification.classList.remove('translate-x-full');
            }, 100);

            // Auto remove after 3 seconds
            setTimeout(() => {
                notification.classList.add('translate-x-full');
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.parentNode.removeChild(notification);
                    }
                }, 300);
            }, 3000);
        }
    </script>

    <!-- Login Modal -->
    <div id="login-modal" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-md hidden z-50">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
                <div class="p-6">
                    <h2 class="text-2xl font-bold text-center mb-6 text-gray-800">Вход по email</h2>

                    <div id="email-step-modal" class="space-y-4">
                        <div>
                            <label for="email-modal" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input type="email" id="email-modal" name="email" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500"
                                   placeholder="user@example.com">
                        </div>
                        <button type="button" id="send-otp-modal-btn" class="w-full bg-red-500 text-white py-3 px-4 rounded-md hover:bg-red-600 transition duration-300 font-medium">
                            Отправить код на email
                        </button>
                    </div>

                    <div id="otp-step-modal" class="space-y-4 hidden">
                        <div>
                            <label for="otp-code-modal" class="block text-sm font-medium text-gray-700 mb-2">Код из email</label>
                            <input type="text" id="otp-code-modal" name="code" required maxlength="6"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 text-center text-2xl tracking-widest"
                                   placeholder="123456">
                        </div>
                        <button type="button" id="verify-otp-modal-btn" class="w-full bg-red-500 text-white py-3 px-4 rounded-md hover:bg-red-600 transition duration-300 font-medium">
                            Войти
                        </button>
                        <button type="button" id="back-modal-btn" class="w-full bg-gray-500 text-white py-2 px-4 rounded-md hover:bg-gray-600 transition duration-300">
                            Назад
                        </button>
                    </div>

                    <button type="button" id="close-modal" class="absolute top-4 right-4 text-gray-500 hover:text-gray-700">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Modal functionality
        const loginModal = document.getElementById('login-modal');
        const emailStepModal = document.getElementById('email-step-modal');
        const otpStepModal = document.getElementById('otp-step-modal');
        const closeModal = document.getElementById('close-modal');
        const sendOtpModalBtn = document.getElementById('send-otp-modal-btn');
        const verifyOtpModalBtn = document.getElementById('verify-otp-modal-btn');
        const backModalBtn = document.getElementById('back-modal-btn');
        const emailModalInput = document.getElementById('email-modal');
        let currentEmail = '';

        // Open modal
        document.querySelectorAll('a[href*="auth.login"]').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                loginModal.classList.remove('hidden');
                emailModalInput.focus();
            });
        });

        // Close modal
        closeModal.addEventListener('click', function() {
            loginModal.classList.add('hidden');
            otpStepModal.classList.add('hidden');
            emailStepModal.classList.remove('hidden');
        });

        // Send OTP
        sendOtpModalBtn.addEventListener('click', function() {
            currentEmail = emailModalInput.value;

            fetch('{{ route("auth.send-otp") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ email: currentEmail })
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(data => {
                        throw new Error(data.message || 'Ошибка отправки кода');
                    });
                }
                return response.json();
            })
            .then(data => {
                if (data.status === 'ok') {
                    // Показываем код для отладки, если он есть
                    if (data.debug_code) {
                        alert('Код подтверждения для разработки: ' + data.debug_code + '\n\n(В продакшене код будет отправлен на email)');
                        console.log('Debug OTP code:', data.debug_code);
                    }
                    emailStepModal.classList.add('hidden');
                    otpStepModal.classList.remove('hidden');
                    document.getElementById('otp-code-modal').focus();
                } else {
                    alert('Ошибка отправки email: ' + (data.message || ''));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Произошла ошибка: ' + error.message);
            });
        });

        // Verify OTP
        verifyOtpModalBtn.addEventListener('click', function() {
            const code = document.getElementById('otp-code-modal').value;

            fetch('{{ route("auth.verify-otp") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ email: currentEmail, code: code })
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(data => {
                        throw new Error(data.message || 'Ошибка проверки кода');
                    });
                }
                return response.json();
            })
            .then(data => {
                if (data.status === 'ok') {
                    loginModal.classList.add('hidden');
                    location.reload();
                } else {
                    alert(data.message || 'Неверный код');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Произошла ошибка: ' + error.message);
            });
        });

        // Back to email step
        backModalBtn.addEventListener('click', function() {
            otpStepModal.classList.add('hidden');
            emailStepModal.classList.remove('hidden');
            emailModalInput.focus();
        });
    </script>
@endsection