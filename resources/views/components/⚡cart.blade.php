<?php

use Livewire\Component;
use App\Models\CartItem;

new class extends Component
{
    public $userStatus = false;
    public $userId = 0;
    public $sessionId = '';

    public function mount()
    {
        if (auth()->id()) {
            $this->userStatus = true;
            $this->userId = auth()->id();
        } else {
            $this->sessionId = session()->getId();
        }
    }

    public function increment($id)
    {
        $item = CartItem::find($id);
        if ($item) {
            $item->increment('quantity');
        }
    }

    public function decrement($id)
    {
        $item = CartItem::find($id);
        if ($item && $item->quantity > 1) {
            $item->decrement('quantity');
        }
    }

    public function removeItem($id)
    {
        CartItem::find($id)?->delete();
    }

    public function clearCart()
    {
        if ($this->userStatus) {
            CartItem::where('user_id', $this->userId)->delete();
        } else {
            CartItem::where('session_id', $this->sessionId)->delete();
        }
    }

    public function render()
    {
        if ($this->userStatus) {
            $cartItems = CartItem::with('product')
                ->where('user_id', $this->userId)
                ->get();
        } else {
            $cartItems = CartItem::with('product')
                ->where('session_id', $this->sessionId)
                ->get();
        }

        $subtotal = $cartItems->sum(fn($item) => $item->product->price * $item->quantity);

        return $this->view(compact('cartItems', 'subtotal'));
    }
};
?>

<div>
    <div class="min-h-screen bg-[#1a1a2e] py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            @if($cartItems->count() > 0)
                <h1 class="text-3xl font-bold text-white mb-8">Корзина</h1>

                <div class="flex flex-col lg:flex-row gap-8">
                    <div class="flex-1 space-y-4">
                        @foreach($cartItems as $item)
                            <div wire:key="cart-item-{{ $item->id }}"
                                class="bg-[#2a2a4a] rounded-xl p-4 flex flex-col sm:flex-row items-center gap-4 border border-[#3a3a5a] hover:border-[#c8b88a] transition-all group">

                                <img src="{{ asset('storage/' . $item->product->image) }}"
                                    alt="{{ $item->product->title }}"
                                    class="w-20 h-20 object-cover rounded-lg">

                                <div class="flex-1 w-full">
                                    <h3 class="text-white font-semibold">{{ $item->product->title }}</h3>
                                    <p class="text-[#c8b88a] font-bold">{{ number_format($item->product->price, 0, ',', ' ') }} ₽</p>
                                </div>

                                <div class="flex items-center gap-2">
                                    <button wire:click="decrement({{ $item->id }})"class="w-8 h-8 bg-[#1e1e32] hover:bg-[#3a3a5a] text-gray-300 rounded-lg border border-[#3a3a5a] transition">
                                        −
                                    </button>
                                    <span class="w-8 text-center text-white">{{ $item->quantity }}</span>
                                    <button wire:click="increment({{ $item->id }})"class="w-8 h-8 bg-[#1e1e32] hover:bg-[#3a3a5a] text-gray-300 rounded-lg border border-[#3a3a5a] transition">
                                        +
                                    </button>
                                </div>

                                <div class="text-white font-bold min-w-[80px] text-right">
                                    {{ number_format($item->product->price * $item->quantity, 0, ',', ' ') }} ₽
                                </div>

                                <button wire:click="removeItem({{ $item->id }})"
                                        class="text-gray-500 hover:text-red-400 transition text-2xl leading-none">
                                    ✕
                                </button>
                            </div>
                        @endforeach
                    </div>

                    <div class="lg:w-96 w-full bg-[#2a2a4a] rounded-xl p-6 border border-[#3a3a5a] h-fit">
                        <h2 class="text-xl font-bold text-white mb-4">Итог</h2>

                        <div class="space-y-2 text-gray-300">
                            <div class="flex justify-between">
                                <span>Товары ({{ $cartItems->count() }})</span>
                                <span>{{ number_format($subtotal, 0, ',', ' ') }} ₽</span>
                            </div>
                            <div class="border-t border-[#3a3a5a] my-2"></div>
                            <div class="flex justify-between text-white text-xl font-bold">
                                <span>Итого</span>
                                <span>{{ number_format($subtotal, 0, ',', ' ') }} ₽</span>
                            </div>
                        </div>

                        <button wire:click="clearCart"
                                class="text-red-400 hover:text-red-300 text-sm mt-3 block transition">
                            Очистить корзину
                        </button>

                        @auth
                            <a href="{{ route('checkout.index') }}"
                            class="w-full mt-4 bg-[#c8b88a] hover:bg-[#d4c49a] text-[#1a1a2e] font-bold py-3 rounded-lg transition block text-center">
                                Оформить заказ
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                            class="w-full mt-4 bg-[#c8b88a] hover:bg-[#d4c49a] text-[#1a1a2e] font-bold py-3 rounded-lg transition block text-center">
                                Войти и оформить
                            </a>
                        @endauth
                    </div>
                </div>
            @else
                <div class="flex flex-col items-center justify-center py-20">
                    <div class="text-7xl mb-6">🛒</div>
                    <h2 class="text-3xl font-bold text-white mb-4">Корзина пуста</h2>
                    <p class="text-gray-400 mb-8">Добавьте товары, чтобы оформить заказ</p>
                    <a href="/catalog"
                       class="bg-[#c8b88a] hover:bg-[#d4c49a] text-[#1a1a2e] px-8 py-3 rounded-lg font-bold transition shadow-lg shadow-[#c8b88a]/20 hover:shadow-[#c8b88a]/30">
                        В каталог
                    </a>
                </div>
            @endif

        </div>
    </div>
</div>