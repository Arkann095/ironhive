<x-app title="Регистрация">
    <div class="min-h-screen flex items-center justify-center px-4 py-8">
        <div class="w-full max-w-md bg-[#2a2a4a] rounded-2xl border border-[#3a3a5a] shadow-2xl p-8">

            <!-- Заголовок -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-black text-white tracking-tight">
                    <span class="text-[#c8b88a]">IRON</span>HIVE
                </h1>
                <p class="text-gray-400 text-sm mt-1">Создайте аккаунт</p>
            </div>

            <!-- Форма -->
            <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <!-- Имя -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-300 mb-1">Имя</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                           class="w-full bg-[#1e1e32] border border-[#3a3a5a] rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#c8b88a] focus:border-transparent transition" 
                           placeholder="Ваше имя" />
                    @error('name')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-300 mb-1">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required
                           class="w-full bg-[#1e1e32] border border-[#3a3a5a] rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#c8b88a] focus:border-transparent transition" 
                           placeholder="your@email.com" />
                    @error('email')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Пароль -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-300 mb-1">Пароль</label>
                    <input id="password" type="password" name="password" required
                           class="w-full bg-[#1e1e32] border border-[#3a3a5a] rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#c8b88a] focus:border-transparent transition" 
                           placeholder="••••••••" />
                    @error('password')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Подтверждение пароля -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-300 mb-1">Подтвердите пароль</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                           class="w-full bg-[#1e1e32] border border-[#3a3a5a] rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#c8b88a] focus:border-transparent transition" 
                           placeholder="••••••••" />
                </div>

                <!-- АВАТАР (НОВОЕ ПОЛЕ) -->
                <div>
                    <label for="avatar" class="block text-sm font-medium text-gray-300 mb-1">Аватар (необязательно)</label>
                    <input id="avatar" type="file" name="avatar" accept="image/*"
                           class="w-full bg-[#1e1e32] border border-[#3a3a5a] rounded-lg px-4 py-3 text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-[#c8b88a] file:text-[#1a1a2e] hover:file:bg-[#d4c49a] transition cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#c8b88a] focus:border-transparent" />
                    @error('avatar')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Кнопка -->
                <button type="submit"
                        class="w-full bg-[#c8b88a] hover:bg-[#d4c49a] text-[#1a1a2e] font-bold py-3 rounded-lg transition shadow-lg shadow-[#c8b88a]/10 hover:shadow-[#c8b88a]/20">
                    Зарегистрироваться
                </button>

                <p class="text-center text-sm text-gray-400 mt-4">
                    Уже есть аккаунт?
                    <a href="#" class="text-[#c8b88a] hover:underline font-medium">
                        Войти
                    </a>
                </p>
            </form>

        </div>
    </div>
</x-app>