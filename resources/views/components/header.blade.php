<header x-data="{ scrolled: false }" x-on:scroll.window="scrolled = (window.pageYOffset > 20)" :class="scrolled 
            ? 'bg-gradient-to-r from-white/95 to-white/90 backdrop-blur-xl shadow-sm py-3 top-2 border border-white/40 text-gray-800' 
            : 'bg-transparent py-4 top-4 text-white'" class="fixed left-4 right-4 flex items-center justify-between px-8 
               transition-all duration-300 ease-in-out z-50 rounded-3xl">

    <h1 class="text-2xl font-bold">
        Orderly
    </h1>

    @include('components.nav')
</header>