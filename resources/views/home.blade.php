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
                <a href="/products" class="inline-flex items-center gap-3 bg-red-500 text-white
                    px-6 py-3 rounded-full hover:bg-red-600 transition-all duration-300 shadow-md">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18" />
                    </svg>
                    <span class="font-semibold">Меню</span>
                </a>

                @auth
                    <a href="{{ route('reservations.create') }}" class="inline-flex items-center gap-3 bg-white text-gray-800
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

            <a href="/products" class="mt-6 text-white/80 hover:text-white text-lg underline decoration-dotted underline-offset-4 transition-colors">
                Или просмотрите меню →
            </a>
        </div>

    </section>

    @php
        // passed in route: $categories, $products
    @endphp

    <section class="py-12 bg-[#0b0b0b] text-gray-200">
        <div class="max-w-6xl mx-auto px-4">
            <h3 class="text-2xl font-bold mb-6">Популярные блюда</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4" id="products-grid">
                @foreach($products as $index => $product)
                    <div class="recipe-card p-4 flex flex-col items-start bg-[#111] border border-gray-800 text-gray-200 h-full {{ $index >= 4 ? 'hidden' : '' }}" data-index="{{ $index }}">
                        <div class="w-full h-40 overflow-hidden rounded-xl mb-4">
                            <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover transform hover:scale-105 transition-transform duration-300">
                        </div>

                        <h4 class="font-bold text-lg mb-2">{{ $product->name }}</h4>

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

            @if($products->count() > 4)
                <div class="text-center mt-8">
                    <button id="load-more-btn" class="px-6 py-3 rounded-full bg-red-500 text-white hover:bg-red-600 transition font-medium">
                        Показать еще
                    </button>
                </div>
            @endif
        </div>
    </section>

    <script>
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
@endsection