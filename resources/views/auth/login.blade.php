<x-app title="Вход">
    <div class="min-h-screen flex items-center justify-center px-4 py-8">
        <div class="w-full max-w-md bg-[#2a2a4a] rounded-2xl border border-[#3a3a5a] shadow-2xl p-8">

            <!-- Заголовок -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-black text-white tracking-tight">
                    <span class="text-[#c8b88a]">IRON</span>HIVE
                </h1>
                <p class="text-gray-400 text-sm mt-1">Войдите в свой аккаунт</p>
            </div>

            <!-- Форма входа -->
            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-300 mb-1">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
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

                <!-- Запомнить меня -->
                <div class="flex items-center justify-between">
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" name="remember" value="1" 
                               class="w-4 h-4 bg-[#1e1e32] border border-[#3a3a5a] rounded focus:ring-2 focus:ring-[#c8b88a] text-[#c8b88a]">
                        <span class="text-sm text-gray-300">Запомнить меня</span>
                    </label>

                    <a href="{{ route('password.request') }}" class="text-sm text-[#c8b88a] hover:underline">
                        Забыли пароль?
                    </a>
                </div>

                <!-- Кнопка -->
                <button type="submit"
                        class="w-full bg-[#c8b88a] hover:bg-[#d4c49a] text-[#1a1a2e] font-bold py-3 rounded-lg transition shadow-lg shadow-[#c8b88a]/10 hover:shadow-[#c8b88a]/20">
                    Войти
                </button>

                <p class="text-center text-sm text-gray-400 mt-4">
                    Нет аккаунта?
                    <a href="{{ route('register') }}" class="text-[#c8b88a] hover:underline font-medium">
                        Зарегистрироваться
                    </a>
                </p>
            </form>

        </div>
    </div>
</x-app>