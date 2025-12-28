@extends('layouts.menu')

@section('title', 'Меню')

@section('content')
    <div class="bg-[#0b0b0b] text-gray-200 min-h-screen">
        <!-- Sticky Categories Navigation -->
        <div class="sticky top-0 z-40 bg-[#0b0b0b] border-b border-gray-800">
            <div class="max-w-6xl mx-auto px-4 py-4">
                <nav class="flex gap-2 overflow-x-auto scrollbar-hide">
                    @foreach($categories as $category)
                        <a href="#category-{{ $category->id }}"
                           class="whitespace-nowrap px-4 py-2 rounded-full bg-transparent text-gray-300 border border-gray-700 hover:bg-red-500 hover:text-white hover:border-red-500 transition-all duration-200">
                            {{ $category->name }} ({{ $category->products->count() }})
                        </a>
                    @endforeach
                </nav>
            </div>
        </div>

        <!-- Menu Sections -->
        <div class="max-w-6xl mx-auto px-4 py-8">
            @foreach($categories as $category)
                <section id="category-{{ $category->id }}" class="mb-12">
                    <h2 class="text-3xl font-bold mb-6 text-white">{{ $category->name }}</h2>
                    @if($category->description)
                        <p class="text-gray-400 mb-8">{{ $category->description }}</p>
                    @endif

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                        @foreach($category->products as $product)
                            <div class="recipe-card p-4 flex flex-col items-start bg-[#111] border border-gray-800 text-gray-200 rounded-lg">
                                <div class="w-full h-40 overflow-hidden rounded-xl mb-4">
                                    <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover transform hover:scale-105 transition-transform duration-300">
                                </div>

                                <h4 class="font-bold text-lg mb-2 text-white">{{ $product->name }}</h4>

                                <p class="text-gray-300 text-sm mb-4 flex-grow">{{ $product->description }}</p>

                                <div class="flex items-center justify-between w-full">
                                    <span class="text-gray-200 font-bold text-lg">{{ number_format($product->price, 0, ',', ' ') }} ₽</span>

                                    <button onclick="addToCart({{ $product->id }}, '{{ $product->name }}')"
                                            class="px-4 py-2 rounded-full bg-red-500 text-white hover:bg-red-600 transition font-medium">
                                        В корзину
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>

        <!-- Fixed Reservation Button -->
        <div class="fixed bottom-6 right-6 z-50">
            <a href="{{ route('reservations.create') }}" class="inline-flex items-center gap-3 bg-red-500 text-white px-6 py-3 rounded-full hover:bg-red-600 transition-all duration-300 shadow-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M12 5v14" />
                </svg>
                <span class="font-semibold">Забронировать стол</span>
            </a>
        </div>
    </div>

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

        // Smooth scroll to sections
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>

    <style>
        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
    </style>
@endsection