<nav class="w-full flex items-center justify-between">
    <div class="flex items-center gap-4">
        {{-- Логотип отображается в заголовке (Orderly) --}}
    </div>

    <div class="flex-1"></div>

    <div class="flex items-center gap-6" :class="scrolled ? 'text-gray-600' : 'text-white'">
        <a href="/" class="text-sm text-white hover:text-gray-200">Главная</a>

        {{-- Поиск (значок) --}}
        <div class="">
            @include('components.search-expandable')
        </div>

        <a href="#about" class="text-sm text-white hover:text-gray-200">О ресторане</a>
        <a href="#menu" class="text-sm text-white hover:text-gray-200">Меню</a>
        <a href="#reservation" class="text-sm text-white hover:text-gray-200">Бронирование</a>

        @auth
            <a href="{{ route('profile.show') }}" class="text-sm text-white hover:text-gray-200">Профиль</a>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="text-sm text-white bg-gray-500 px-4 py-2 rounded-full hover:bg-gray-600 transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    Выйти
                </button>
            </form>
        @else
            <a href="#" onclick="openLoginModal()" class="text-sm text-white bg-red-500 px-4 py-2 rounded-full hover:bg-red-600 transition">Войти</a>
        @endauth

        <a href="/contacts" class="text-sm text-white hover:text-gray-200">Контакты</a>

        <a href="{{ route('cart.index') }}" class="relative inline-flex items-center text-white hover:text-gray-200">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4"/>
            </svg>
            <span id="cart-count" class="ml-2 text-sm">{{ array_sum(array_column(session('cart', []), 'qty')) ?: 0 }}</span>
        </a>
    </div>
</nav>