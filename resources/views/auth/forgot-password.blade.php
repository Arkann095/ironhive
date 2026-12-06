<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Восстановление пароля | IRONHIVE</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#1a1a2e] min-h-screen flex items-center justify-center p-6">

    <div class="max-w-md w-full">

        <!-- ЭМБЛЕМА / ЛОГО -->
        <div class="text-center mb-8">
            <div class="w-20 h-20 mx-auto bg-[#2a2a4a] rounded-2xl border-2 border-[#3a3a5a] flex items-center justify-center mb-4 shadow-lg shadow-[#0a0a1a]/50">
                <span class="text-4xl">🔧</span>
            </div>
            <h1 class="text-3xl font-black text-white">
                <span class="text-[#c8b88a]">IRON</span>HIVE
            </h1>
            <p class="text-gray-400 text-sm mt-1">Мощь в твоих руках</p>
        </div>

        <!-- ФОРМА -->
        <div class="bg-[#2a2a4a] rounded-2xl p-8 border border-[#3a3a5a] shadow-xl">

            <h2 class="text-xl font-bold text-white mb-2">Забыли пароль?</h2>
            <p class="text-gray-400 text-sm mb-6">
                Введите email, и мы отправим ссылку для сброса пароля.
            </p>

            @if (session('status'))
                <div class="bg-green-900/50 border border-green-700 text-green-300 text-sm rounded-lg p-3 mb-4">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1">Email</label>
                    <input type="email" 
                           name="email" 
                           value="{{ old('email') }}"
                           required 
                           autofocus
                           placeholder="you@example.com"
                           class="w-full bg-[#1a1a2e] text-white placeholder-gray-500 border border-[#3a3a5a] rounded-lg py-3 px-4 focus:outline-none focus:border-[#c8b88a] transition-colors duration-200">
                    @error('email')
                        <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit"
                        class="w-full bg-[#c8b88a] hover:bg-[#b8a87a] text-[#1a1a2e] py-3 rounded-xl font-bold transition-all duration-200 shadow-lg">
                    Отправить ссылку
                </button>
            </form>

            <div class="mt-6 text-center">
                <a href="{{ route('login') }}" class="text-[#c8b88a] hover:text-[#b8a87a] text-sm font-medium transition-colors duration-200">
                    ← Вернуться ко входу
                </a>
            </div>

        </div>

        <!-- МЕЛКИЙ ТЕКСТ -->
        <p class="text-center text-gray-600 text-xs mt-8">
            © 2026 IRONHIVE. Мощь в твоих руках.
        </p>

    </div>

</body>
</html>