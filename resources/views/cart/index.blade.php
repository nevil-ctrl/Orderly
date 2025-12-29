@extends('layouts.app')

@section('title', 'Корзина')

@section('content')
    <section class="py-12">
        <div class="max-w-4xl mx-auto px-4">
            <h2 class="text-2xl font-bold mb-6 text-gray-200">Ваша корзина</h2>

            <div class="bg-[#111] p-4 rounded-lg border border-gray-800 text-gray-200">
                @if(count($cart) === 0)
                    <p>Корзина пуста.</p>
                @else
                    <table class="w-full">
                        <thead class="text-left text-sm text-gray-400">
                            <tr>
                                <th>Товар</th>
                                <th>Цена</th>
                                <th>Кол-во</th>
                                <th>Сумма</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody class="mt-4">
                            @foreach($cart as $id => $item)
                                <tr class="border-t border-gray-800">
                                    <td class="py-4">
                                        <div class="flex items-center gap-4">
                                            <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-20 h-16 object-cover rounded">
                                            <div>
                                                <div class="font-semibold">{{ $item['name'] }}</div>
                                                <div class="text-sm text-gray-400">#{{ $item['id'] }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4">{{ number_format($item['price'], 0, ',', ' ') }} ₽</td>
                                    <td class="py-4">
                                        <div class="flex items-center gap-2">
                                            <form class="inline" onsubmit="event.preventDefault(); updateQty({{ $id }}, this.qty.value);">
                                                <input type="number" name="qty" value="{{ $item['qty'] }}" min="0" class="w-20 rounded bg-[#0b0b0b] border border-gray-700 px-2 py-1 text-gray-200">
                                                <button class="ml-2 px-3 py-1 bg-gray-700 text-gray-200 rounded">Обновить</button>
                                            </form>
                                        </div>
                                    </td>
                                    <td class="py-4">{{ number_format($item['price'] * $item['qty'], 0, ',', ' ') }} ₽</td>
                                    <td class="py-4">
                                        <button onclick="removeItem({{ $id }})" class="px-3 py-1 bg-red-700 text-white rounded">Удалить</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="mt-6 flex items-center justify-between">
                        <div class="text-lg">Итого: <strong>{{ number_format($totalPrice, 0, ',', ' ') }} ₽</strong></div>
                        <a href="{{ route('checkout.index') }}" class="px-4 py-2 bg-red-500 text-white rounded">Оформить заказ</a>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <script>
        async function updateQty(id, qty) {
            const res = await fetch(`/cart/${id}`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ qty: Number(qty) })
            });
            const data = await res.json();
            if (data.success) {
                location.reload();
            }
        }

        async function removeItem(id) {
            const res = await fetch(`/cart/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });
            const data = await res.json();
            if (data.success) {
                location.reload();
            }
        }
    </script>
@endsection