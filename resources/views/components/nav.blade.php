<nav class="w-full flex items-center justify-between">
    <div class="flex items-center gap-4">
        {{-- Логотип отображается в заголовке (Orderly) --}}
    </div>

    <div class="flex-1"></div>

    <div class="flex items-center gap-6" :class="scrolled ? 'text-gray-600' : 'text-white'">
        <a href="/" class="text-sm hover:text-gray-900">Главная</a>

        {{-- Поиск (значок) --}}
        <div class="">
            @include('components.search-expandable')
        </div>

        <a href="/about" class="text-sm hover:text-gray-900">О нас</a>
        <a href="/products" class="text-sm hover:text-gray-900">Меню</a>

        @auth
            <a href="#" class="text-sm text-white bg-gray-500 px-4 py-2 rounded-full hover:bg-gray-600 transition">Профиль</a>
            <a href="{{ route('reservations.create') }}" class="text-sm text-white bg-red-500 px-4 py-2 rounded-full hover:bg-red-600 transition">Забронировать стол</a>
        @else
            <a href="{{ route('auth.login') }}" class="text-sm text-white bg-red-500 px-4 py-2 rounded-full hover:bg-red-600 transition">Войти</a>
        @endauth

        <a href="/contacts" class="text-sm hover:text-gray-900">Контакты</a>

        <a href="{{ route('cart.index') }}" class="relative inline-flex items-center">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4"/>
            </svg>
            <span id="cart-count" class="ml-2 text-sm text-white">{{ array_sum(array_column(session('cart', []), 'qty')) ?: 0 }}</span>
        </a>
    </div>
</nav>