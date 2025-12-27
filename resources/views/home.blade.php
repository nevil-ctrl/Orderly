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
            <h2 class="text-5xl md:text-8xl font-bold mb-8 text-center drop-shadow-2xl opacity-100">
                Делитесь рецептами с миром!
            </h2>
            <p class="text-xl md:text-3xl text-center max-w-3xl mb-12 drop-shadow-lg opacity-100 animation-delay-200">
                Присоединяйтесь к сообществу кулинаров и делитесь своими шедеврами
            </p>
            <a href="{{ route('products.create') }}" class="group relative inline-flex items-center gap-3 bg-red-500 text-white
                px-8 py-4 rounded-full hover:bg-red-600 transition-all duration-300
                shadow-md hover:shadow-lg animation-delay-400
                transform hover:-translate-y-0.5">

                <svg class="w-6 h-6 group-hover:scale-110 transition-transform duration-300" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>

                <span class="text-lg font-semibold">Добавить продукт</span>

                <span class="absolute inset-0 rounded-full bg-red-400 opacity-0
                         group-hover:opacity-30 blur-md transition-opacity duration-300 -z-10">
                </span>
            </a>
            <a href="/products" class="mt-8 text-white/80 hover:text-white text-lg
                                                                 underline decoration-dotted underline-offset-4
                                                                 transition-colors animation-delay-600">
                Или просмотрите продукты →
            </a>
        </div>

    </section>

    @php
        use App\Models\Product;
        $products = Product::where('is_active', true)->latest()->take(8)->get();
    @endphp

    <section class="py-12 bg-white">
        <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($products as $product)
                @php
                    $imgUrl = $product->image
                        ? (preg_match('/^https?:\/\//', $product->image) ? $product->image : asset($product->image))
                        : asset('img/default-dish.png');
                @endphp
                <div class="recipe-card p-4 flex flex-col items-center">
                    <img src="{{ $imgUrl }}" alt="{{ $product->name }}" class="w-40 h-40 object-cover rounded-xl mb-4">
                    <h3 class="font-bold text-lg mb-2">{{ $product->name }}</h3>
                    <p class="text-gray-600 mb-2">{{ $product->description }}</p>
                    <div class="flex items-center gap-2 mb-2">
                        <span class="text-gray-800 font-bold">{{ number_format($product->price, 2, ',', ' ') }} ₽</span>
                    </div>
                    <a href="{{ route('products.show', $product) }}" class="mt-auto bg-red-500 text-white px-4 py-2 rounded-full hover:bg-red-600 transition">Подробнее</a>
                </div>
            @endforeach
        </div>
    </section>
@endsection