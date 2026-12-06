<x-app title="Мои заказы">
    <div class="min-h-screen bg-[#1a1a2e] py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex justify-between items-center mb-8">
                <h1 class="text-3xl font-bold text-white">Мои заказы</h1>
                <a href="{{ route('profile') }}" class="text-[#c8b88a] hover:text-[#b8a87a] text-sm font-medium">
                    ← Назад в профиль
                </a>
            </div>

            @if($orders->isEmpty())
                <div class="bg-[#2a2a4a] rounded-2xl p-12 border border-[#3a3a5a] text-center">
                    <p class="text-gray-400 text-lg">У вас пока нет заказов.</p>
                    <a href="/catalog" 
                       class="inline-block mt-4 bg-[#c8b88a] hover:bg-[#b8a87a] text-[#1a1a2e] px-6 py-2.5 rounded-xl font-bold transition-all duration-200">
                        Перейти в каталог
                    </a>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($orders as $order)
                        <div class="bg-[#2a2a4a] rounded-2xl border border-[#3a3a5a] overflow-hidden">

                            <div class="p-5 flex flex-col sm:flex-row justify-between sm:items-center gap-3">
                                <div>
                                    <p class="text-white font-bold text-lg">Заказ №{{ $order->id }}</p>
                                    <p class="text-gray-400 text-sm">{{ $order->created_at->format('d.m.Y H:i') }}</p>
                                </div>
                                <div class="flex items-center gap-4">
                                    <span class="text-[#c8b88a] font-bold text-lg">{{ number_format($order->total, 0, ',', ' ') }} ₽</span>
                                    <span class="px-3 py-1 rounded-full text-xs font-medium
                                        @if($order->status === 'delivered') bg-green-900 text-green-300
                                        @elseif($order->status === 'shipped') bg-blue-900 text-blue-300
                                        @elseif($order->status === 'paid') bg-yellow-900 text-yellow-300
                                        @elseif($order->status === 'cancelled') bg-red-900 text-red-300
                                        @else bg-gray-700 text-gray-300
                                        @endif">
                                        @switch($order->status)
                                            @case('pending') Ожидает оплаты @break
                                            @case('paid') Оплачен @break
                                            @case('shipped') Отправлен @break
                                            @case('delivered') Доставлен @break
                                            @case('cancelled') Отменён @break
                                            @default {{ $order->status }}
                                        @endswitch
                                    </span>
                                </div>
                            </div>

                            <div class="border-t border-[#3a3a5a] p-5">
                                <div class="space-y-2">
                                    @foreach($order->items as $item)
                                        <div class="flex justify-between items-center text-sm">
                                            <div class="flex items-center gap-3">
                                                <span class="text-gray-300">{{ $item->product->title ?? 'Товар удалён' }}</span>
                                                <span class="text-gray-500">× {{ $item->quantity }}</span>
                                            </div>
                                            <span class="text-gray-400">{{ number_format($item->price * $item->quantity, 0, ',', ' ') }} ₽</span>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="mt-4 pt-4 border-t border-[#3a3a5a] text-sm text-gray-400">
                                    <p><span class="text-gray-500">Адрес:</span> {{ $order->address }}</p>
                                    <p><span class="text-gray-500">Телефон:</span> {{ $order->phone }}</p>
                                    @if($order->tracking_number)
                                        <p><span class="text-gray-500">Трек-номер:</span> {{ $order->tracking_number }}</p>
                                    @endif
                                    @if($order->comment)
                                        <p><span class="text-gray-500">Комментарий:</span> {{ $order->comment }}</p>
                                    @endif
                                </div>
                            </div>

                        </div>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $orders->links() }}
                </div>
            @endif

        </div>
    </div>
</x-app>