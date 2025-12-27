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

                <a href="/contacts" class="inline-flex items-center gap-3 bg-white text-gray-800
                    px-6 py-3 rounded-full hover:bg-gray-100 transition-all duration-300 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M12 5v14" />
                    </svg>
                    <span class="font-semibold">Забронировать стол</span>
                </a>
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

            <div x-data="{
                    selected: 'all',
                    products: (function(){ let ps = @json($products); ps.forEach(p => { p.weight = Math.floor(150 + Math.random()*350); p.rating = (Math.random()*2+3).toFixed(1); }); return ps; })(),
                    addToCart(product) {
                        fetch('{{ route('cart.store') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify({ product_id: product.id, qty: 1 })
                        }).then(r => r.json()).then(data => {
                            if (data.success) {
                                const el = document.getElementById('cart-count');
                                if (el) el.innerText = data.totalQty;
                                // simple toast
                                const t = document.createElement('div');
                                t.innerText = product.name + ' добавлен в корзину';
                                t.className = 'fixed right-6 bottom-6 bg-green-600 text-white px-4 py-2 rounded shadow';
                                document.body.appendChild(t);
                                setTimeout(() => t.remove(), 2200);
                            }
                        });
                    }
                }">

                <div class="flex gap-2 mb-6 overflow-auto">
                    <button @click="selected='all'" :class="selected==='all' ? 'bg-red-500 text-white' : 'bg-transparent text-gray-300'" class="px-4 py-2 rounded-full border border-gray-700">Все</button>
                    @foreach($categories as $cat)
                        <button @click="selected='cat-{{ $cat->id }}'" :class="selected==='cat-{{ $cat->id }}' ? 'bg-red-500 text-white' : 'bg-transparent text-gray-300'" class="px-4 py-2 rounded-full border border-gray-700">{{ $cat->name }} <span class="ml-2 text-gray-500">({{ $cat->products_count }})</span></button>
                    @endforeach
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <template x-for="p in products.filter(prod => (selected==='all' ? prod.is_active : prod.category_id == parseInt(selected.replace('cat-','')) ))" :key="p.id">
                        <div class="recipe-card p-4 flex flex-col items-start bg-[#111] border border-gray-800 text-gray-200">
                            <div class="w-full h-40 overflow-hidden rounded-xl mb-4">
                                <img :src="p.image" :alt="p.name" class="w-full h-full object-cover transform hover:scale-105 transition-transform duration-300">
                            </div>

                            <div class="flex items-center justify-between w-full mb-2">
                                <h4 class="font-bold text-lg" x-text="p.name"></h4>
                                <div class="text-sm text-gray-400" x-text="p.weight + ' г'"></div>
                            </div>

                            <p class="text-gray-300 text-sm mb-3" x-text="p.description"></p>

                            <div class="flex items-center justify-between w-full mt-auto">
                                <div class="flex items-center gap-2">
                                    <span class="text-gray-200 font-bold text-lg" x-text="(Number(p.price)).toLocaleString('ru-RU', {minimumFractionDigits: 0}) + ' ₽'"></span>
                                    <span class="text-yellow-400 text-sm ml-2" x-text="p.rating + ' ★'"></span>
                                </div>

                                <div class="flex items-center gap-2">
                                    <button @click="addToCart(p)" class="px-3 py-2 rounded-full bg-red-500 text-white hover:bg-red-600 transition">В корзину</button>
                                    <a :href="'/products/' + p.id" class="px-3 py-2 rounded-full border border-gray-700 text-gray-200 hover:bg-gray-800 transition">Подробнее</a>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </section>
@endsection