<div>
    <div class="min-h-screen bg-[#1a1a2e] py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-[#2a2a4a] rounded-2xl p-6 lg:p-8 border border-[#3a3a5a] mb-6">
                <div class="flex flex-col sm:flex-row items-center sm:items-start gap-6">
                    @if(auth()->user()->avatar)
                        <img src="{{ asset('storage/' . auth()->user()->avatar) }}"
                             alt="Аватар"
                             class="w-24 h-24 rounded-full object-cover border-2 border-[#c8b88a]">
                    @else
                        <div class="w-24 h-24 rounded-full bg-[#3a3a5a] border-2 border-[#c8b88a] flex items-center justify-center text-3xl font-bold text-[#c8b88a]">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    @endif

                    <div class="text-center sm:text-left flex-1">
                        <h1 class="text-2xl lg:text-3xl font-bold text-white">{{ auth()->user()->name }}</h1>
                        <p class="text-gray-400 mt-1">{{ auth()->user()->email }}</p>
                        @if(auth()->user()->phone)
                            <p class="text-gray-400">{{ auth()->user()->phone }}</p>
                        @endif
                        @if(auth()->user()->address)
                            <p class="text-gray-400">{{ auth()->user()->address }}</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- РЕДАКТИРОВАНИЕ ПРОФИЛЯ -->
            <div class="bg-[#2a2a4a] rounded-2xl p-6 lg:p-8 border border-[#3a3a5a] mb-6">
                <h2 class="text-xl font-bold text-white mb-4">Редактировать профиль</h2>
                <form wire:submit="update" class="space-y-4">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Имя</label>
                            <input type="text" wire:model="name"
                                   class="w-full bg-[#1a1a2e] text-white border border-[#3a3a5a] rounded-lg py-2 px-4 focus:outline-none focus:border-[#c8b88a]">
                            @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Email</label>
                            <input type="email" wire:model="email"
                                   class="w-full bg-[#1a1a2e] text-white border border-[#3a3a5a] rounded-lg py-2 px-4 focus:outline-none focus:border-[#c8b88a]">
                            @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Телефон</label>
                            <input type="text" wire:model="phone"
                                   class="w-full bg-[#1a1a2e] text-white border border-[#3a3a5a] rounded-lg py-2 px-4 focus:outline-none focus:border-[#c8b88a]">
                            @error('phone') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Адрес</label>
                            <input type="text" wire:model="address"
                                   class="w-full bg-[#1a1a2e] text-white border border-[#3a3a5a] rounded-lg py-2 px-4 focus:outline-none focus:border-[#c8b88a]">
                            @error('address') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Аватар</label>
                        <input type="file" wire:model="photo" accept="image/*"
                               class="w-full text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-[#c8b88a] file:text-[#1a1a2e] file:font-bold hover:file:bg-[#b8a87a]">
                        @error('photo') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                        @if($photo)
                            <img src="{{ $photo->temporaryUrl() }}" class="w-24 h-24 rounded-full object-cover mt-3 border-2 border-[#c8b88a]">
                        @endif
                    </div>

                    <button type="submit"
                            class="bg-[#c8b88a] hover:bg-[#b8a87a] text-[#1a1a2e] px-6 py-2.5 rounded-xl font-bold transition-all duration-200">
                        Сохранить
                    </button>

                    @if(session('success'))
                        <span class="text-green-400 text-sm">{{ session('success') }}</span>
                    @endif
                </form>
            </div>

            <!-- ПОСЛЕДНИЕ ЗАКАЗЫ -->
            <div class="bg-[#2a2a4a] rounded-2xl p-6 lg:p-8 border border-[#3a3a5a] mb-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-bold text-white">Последние заказы</h2>
                    <a href="{{ route('profile.orders') }}" class="text-[#c8b88a] hover:text-[#b8a87a] text-sm font-medium">
                        Все заказы →
                    </a>
                </div>

                @if($orders->isEmpty())
                    <p class="text-gray-400">У вас пока нет заказов.</p>
                @else
                    <div class="space-y-3">
                        @foreach($orders as $order)
                            <div class="bg-[#1a1a2e] rounded-xl p-4 border border-[#3a3a5a] flex flex-col sm:flex-row justify-between sm:items-center gap-3">
                                <div>
                                    <p class="text-white font-semibold">Заказ №{{ $order->id }}</p>
                                    <p class="text-gray-400 text-sm">{{ $order->created_at->format('d.m.Y H:i') }}</p>
                                </div>
                                <div class="flex items-center gap-4">
                                    <span class="text-[#c8b88a] font-bold">{{ number_format($order->total, 0, ',', ' ') }} ₽</span>
                                    <span class="px-3 py-1 rounded-full text-xs font-medium
                                        @if($order->status === 'delivered') bg-green-900 text-green-300
                                        @elseif($order->status === 'shipped') bg-blue-900 text-blue-300
                                        @elseif($order->status === 'paid') bg-yellow-900 text-yellow-300
                                        @else bg-gray-700 text-gray-300
                                        @endif">
                                        {{ $order->status }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- СМЕНА ПАРОЛЯ -->
            <div class="bg-[#2a2a4a] rounded-2xl p-6 lg:p-8 border border-[#3a3a5a]">
                <h2 class="text-xl font-bold text-white mb-4">Сменить пароль</h2>
                <form wire:submit="updatePassword" class="space-y-4">

                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Текущий пароль</label>
                        <input type="password" wire:model="current_password"
                               class="w-full bg-[#1a1a2e] text-white border border-[#3a3a5a] rounded-lg py-2 px-4 focus:outline-none focus:border-[#c8b88a]">
                        @error('current_password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Новый пароль</label>
                        <input type="password" wire:model="password"
                               class="w-full bg-[#1a1a2e] text-white border border-[#3a3a5a] rounded-lg py-2 px-4 focus:outline-none focus:border-[#c8b88a]">
                        @error('password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Подтверждение пароля</label>
                        <input type="password" wire:model="password_confirmation"
                               class="w-full bg-[#1a1a2e] text-white border border-[#3a3a5a] rounded-lg py-2 px-4 focus:outline-none focus:border-[#c8b88a]">
                    </div>

                    <button type="submit"
                            class="bg-[#c8b88a] hover:bg-[#b8a87a] text-[#1a1a2e] px-6 py-2.5 rounded-xl font-bold transition-all duration-200">
                        Обновить пароль
                    </button>

                    @if(session('password_success'))
                        <span class="text-green-400 text-sm">{{ session('password_success') }}</span>
                    @endif
                </form>
            </div>

        </div>
    </div>
</div>


