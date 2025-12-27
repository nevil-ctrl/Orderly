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

        <a href="/contacts" class="text-sm text-white bg-red-500 px-4 py-2 rounded-full hover:bg-red-600 transition">Контакты</a>
    </div>
</nav>