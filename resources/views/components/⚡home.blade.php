<?php

use Livewire\Component;
use App\Models\Product;
use App\Services\CartService;

new class extends Component
{
    public $addedItems = [];
    
    public function addToCart(int $itemId, CartService $cart): void
    {
        $cart->add($itemId, auth()->id(), session()->getId());
        $this->addedItems[] = $itemId;
    }
    
    public function render()
    {
        $hits = Product::withSum('orderItems', 'quantity')
            ->orderBy('order_items_sum_quantity', 'desc')
            ->limit(4)
            ->get();

        return $this->view(compact('hits'));
    }
};
?>

<div>
    <!-- <div id="intro" wire:ignore class="fixed inset-0 z-50" style="opacity: 1;">
        <img src="{{ asset('images/intro.webp') }}" class="w-full h-full object-fill">
    </div>   -->

    <!-- <script>
        window.addEventListener('load', function() {
            setTimeout(function() {
                const splash = document.getElementById('intro');
                const img = splash.querySelector('img');
                img.style.transform = 'scale(0.95)';
                splash.style.opacity = '0';
                setTimeout(function() {
                    splash.style.display = 'none';
                }, 700);
            }, 1500);
        });
    </script> -->

    <div x-data="{ show: true }" 
        x-init="setTimeout(() => show = false, 1500)"
        x-show="show"
        x-transition:leave.duration.700ms
        class="fixed inset-0 z-50">
        <img src="{{ asset('images/intro.webp') }}" 
            class="w-full h-full object-cover">
    </div>

    <section class="w-full py-20 lg:py-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl sm:text-5xl lg:text-7xl font-black text-white leading-tight">
                Мощь <span class="text-[#c8b88a]">в твоих</span> руках
            </h1>
            <p class="mt-4 text-lg sm:text-xl text-gray-300 max-w-2xl mx-auto">
                Профессиональный электроинструмент для дома и бизнеса. 
                Качество, которому доверяют мастера по всей России.
            </p>
            <div class="mt-8 flex flex-col sm:flex-row justify-center gap-4">
                <a href="/catalog" 
                class="bg-[#c8b88a] hover:bg-[#b8a87a] text-[#1a1a2e] px-8 py-4 rounded-full text-lg font-bold transition-all duration-200 shadow-lg hover:shadow-xl" wire:navigate>
                    Перейти в каталог
                </a>
                <a href="{{ route('about') }}"
                class="border-2 border-[#c8b88a] hover:bg-[#c8b88a] hover:text-[#1a1a2e] text-[#c8b88a] px-8 py-4 rounded-full text-lg font-bold transition-all duration-200" wire:navigate>
                    Узнать больше
                </a>
                    @auth
                        @if(auth()->user()->is_admin)
                            <a href="/admin" 
                            class="bg-[#2a2a4a] hover:bg-[#3a3a5a] border-2 border-[#c8b88a] text-[#c8b88a] hover:text-white px-8 py-4 rounded-full text-lg font-bold transition-all duration-200 flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                Админка
                            </a>
                        @endif
                    @endauth
            </div>
        </div>
    </section>

    <section class="w-full py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl sm:text-4xl font-bold text-white text-center mb-12">
                Выберите <span class="text-[#c8b88a]">свой инструмент</span>
            </h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">

                <a href="/catalog?category=1" 
                class="bg-[#2a2a4a] hover:bg-[#3a3a5a] rounded-xl p-6 text-center transition-all duration-200 border border-[#3a3a5a] hover:border-[#c8b88a]">
                    <div>
                        <img src="{{ asset('images/drills-main.webp') }}" alt="" class="w-full h-full object-contain">
                    </div>
                    <span class="text-white font-medium">Дрели</span>
                </a>

                <a href="/catalog?category=2" 
                class="bg-[#2a2a4a] hover:bg-[#3a3a5a] rounded-xl p-6 text-center transition-all duration-200 border border-[#3a3a5a] hover:border-[#c8b88a]">
                    <div>
                        <img src="{{ asset('images/saws-main.webp') }}" alt="" class="w-full h-full object-contain">
                    </div>
                    <span class="text-white font-medium">Пилы</span>
                </a>

                <a href="/catalog?category=3" 
                class="bg-[#2a2a4a] hover:bg-[#3a3a5a] rounded-xl p-6 text-center transition-all duration-200 border border-[#3a3a5a] hover:border-[#c8b88a]">
                    <div>
                        <img src="{{ asset('images/grinding_machines-main.webp') }}" alt="" class="w-full h-full object-contain">
                    </div>
                    <span class="text-white font-medium">Шлифмашины</span>
                </a>

                <a href="/catalog?category=4" 
                class="bg-[#2a2a4a] hover:bg-[#3a3a5a] rounded-xl p-6 text-center transition-all duration-200 border border-[#3a3a5a] hover:border-[#c8b88a]">
                    <div>
                        <img src="{{ asset('images/hammer_drills.webp') }}" alt="" class="w-full h-full object-contain">
                    </div>
                    <span class="text-white font-medium">Перфораторы</span>
                </a>
            </div>
        </div>
    </section>

    <section class="w-full py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-12">
                <h2 class="text-3xl sm:text-4xl font-bold text-white">
                    🔥 Хиты <span class="text-[#c8b88a]">продаж</span>
                </h2>
                <a href="/catalog" class="text-[#c8b88a] hover:text-[#b8a87a] transition-colors duration-200 font-medium">
                    Все товары →
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
                @foreach($hits as $item)
                    <div class="bg-[#1a1a2e] rounded-xl p-4 border border-[#2a2a4a] hover:border-[#c8b88a] transition-all duration-200 group flex flex-col">
                        
                        <a href="{{ route('product.show', $item->slug) }}" class="block">
                            <div class="bg-[#2a2a4a] rounded-lg h-40 flex items-center justify-center text-gray-400 text-sm mb-3 overflow-hidden">
                                @if($item->image)
                                    <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
                                @else
                                    <span>Фото товара</span>
                                @endif
                            </div>
                        </a>

                        <a href="{{ route('product.show', $item->slug) }}" class="block flex-1">
                            <h3 class="text-white font-semibold text-sm group-hover:text-[#c8b88a] transition-colors duration-200">{{ $item->title }}</h3>
                            <p class="text-[#c8b88a] font-bold text-lg mt-1">{{ number_format($item->price, 0, ',', ' ') }} ₽</p>
                        </a>

                        <button class="w-full mt-3 py-2 rounded-lg text-sm font-bold transition-all duration-200
                            {{ in_array($item->id, $this->addedItems) 
                                ? 'bg-gray-600 text-gray-300 cursor-not-allowed' 
                                : 'bg-[#c8b88a] hover:bg-[#b8a87a] text-[#1a1a2e]' }}"
                        {{ in_array($item->id, $this->addedItems) ? 'disabled' : '' }}
                        wire:click="addToCart({{ $item->id }})">
                            {{ in_array($item->id, $this->addedItems) ? 'В корзине' : 'В корзину' }}
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="w-full bg-[#1a1a2e] py-16 border-t border-[#2a2a4a]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-8 text-center">
                <div>
                    <div class="text-5xl mb-3">🚚</div>
                    <h3 class="text-white font-bold text-lg">Бесплатная доставка</h3>
                    <p class="text-gray-400 text-sm mt-1">При заказе от 5 000 ₽</p>
                </div>
                <div>
                    <div class="text-5xl mb-3">🔧</div>
                    <h3 class="text-white font-bold text-lg">Оригинальный инструмент</h3>
                    <p class="text-gray-400 text-sm mt-1">Только официальные поставки</p>
                </div>
                <div>
                    <div class="text-5xl mb-3">💳</div>
                    <h3 class="text-white font-bold text-lg">Удобная оплата</h3>
                    <p class="text-gray-400 text-sm mt-1">Картой, СБП, в рассрочку</p>
                </div>
            </div>
        </div>
    </section>

    <section class="w-full bg-gradient-to-r from-[#c8b88a] to-[#b8a87a] py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl sm:text-4xl font-black text-[#1a1a2e]">
                Скидка 15% на первую покупку
            </h2>
            <p class="text-[#1a1a2e] text-lg mt-2 opacity-80">
                Промокод: <span class="font-bold">IRON15</span> при оформлении заказа
            </p>
            <a href="/catalog" 
            class="inline-block mt-4 bg-[#1a1a2e] hover:bg-[#2a2a4a] text-white px-8 py-3 rounded-full font-bold transition-all duration-200 shadow-lg">
                Начать покупки
            </a>
        </div>
    </section>
</div>