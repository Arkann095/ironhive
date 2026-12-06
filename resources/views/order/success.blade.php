<x-app title="Заказ оформлен">
    <div class="min-h-screen bg-[#1a1a2e] flex items-center justify-center">
        <div class="text-center max-w-md mx-auto px-4">
            <div class="text-7xl mb-6">✅</div>
            <h1 class="text-3xl font-bold text-white mb-4">Заказ оформлен!</h1>
            <p class="text-gray-400 mb-2">Номер заказа: <span class="text-white font-bold">№{{ $order->id }}</span></p>
            <p class="text-gray-400 mb-2">Сумма: <span class="text-[#c8b88a] font-bold">{{ number_format($order->total, 0, ',', ' ') }} ₽</span></p>
            <p class="text-gray-400 mb-8">Мы свяжемся с вами для подтверждения</p>
            <a href="/catalog" 
               class="inline-block bg-[#c8b88a] hover:bg-[#d4c49a] text-[#1a1a2e] px-8 py-3 rounded-lg font-bold transition">
                Вернуться в каталог
            </a>
        </div>
    </div>
</x-app>