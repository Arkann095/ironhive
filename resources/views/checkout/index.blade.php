<x-app title="Оформление заказа">
    <div class="min-h-screen bg-[#1a1a2e] py-16">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

            <h1 class="text-3xl font-bold text-white mb-8">Оформление заказа</h1>

            <form method="POST" action="{{ route('checkout.store') }}" class="space-y-6">
                @csrf

                <div class="bg-[#2a2a4a] rounded-xl p-6 border border-[#3a3a5a]">
                    <h2 class="text-xl font-bold text-white mb-4">Контактные данные</h2>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Телефон</label>
                            <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone) }}" required
                                   class="w-full bg-[#1e1e32] border border-[#3a3a5a] rounded-lg px-4 py-3 text-white focus:outline-none focus:border-[#c8b88a]">
                            @error('phone') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Адрес доставки</label>
                            <input type="text" name="address" value="{{ old('address', auth()->user()->address) }}" required
                                   class="w-full bg-[#1e1e32] border border-[#3a3a5a] rounded-lg px-4 py-3 text-white focus:outline-none focus:border-[#c8b88a]">
                            @error('address') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                       <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Регион доставки</label>
                            <select name="district" required
                                    class="w-full bg-[#1e1e32] border border-[#3a3a5a] rounded-lg px-4 py-3 text-white focus:outline-none focus:border-[#c8b88a]">
                                <option value="">Выберите регион</option>
                                @foreach($districts as $key => $district)
                                    <option value="{{ $key }}" {{ old('district') === $key ? 'selected' : '' }}>
                                        {{ $district['name'] }} — {{ number_format($district['price'], 0, ',', ' ') }} ₽
                                    </option>
                                @endforeach
                            </select>
                            @error('district') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Комментарий (необязательно)</label>
                            <textarea name="comment" rows="3"
                                      class="w-full bg-[#1e1e32] border border-[#3a3a5a] rounded-lg px-4 py-3 text-white focus:outline-none focus:border-[#c8b88a]">{{ old('comment') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="bg-[#2a2a4a] rounded-xl p-6 border border-[#3a3a5a]">
                    <h2 class="text-xl font-bold text-white mb-4">Ваш заказ</h2>

                    @foreach($cartItems as $item)
                        <div class="flex justify-between py-2 border-b border-[#3a3a5a]">
                            <span class="text-gray-300">{{ $item->product->title }} × {{ $item->quantity }}</span>
                            <span class="text-white font-bold">{{ number_format($item->product->price * $item->quantity, 0, ',', ' ') }} ₽</span>
                        </div>
                    @endforeach

                    <div class="flex justify-between mt-4 text-white text-xl font-bold">
                        <span>Итого</span>
                        <span>{{ number_format($subtotal, 0, ',', ' ') }} ₽</span>
                    </div>
                </div>

                <button type="submit"
                        class="w-full bg-[#c8b88a] hover:bg-[#d4c49a] text-[#1a1a2e] font-bold py-4 rounded-xl transition">
                    Подтвердить заказ
                </button>
            </form>

        </div>
    </div>
</x-app>