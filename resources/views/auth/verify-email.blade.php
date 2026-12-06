<x-app title="Подтверждение Email">
    <div class="min-h-screen flex items-center justify-center px-4 py-8">
        <div class="w-full max-w-md bg-[#2a2a4a] rounded-2xl border border-[#3a3a5a] shadow-2xl p-8 text-center">

            <!-- Иконка -->
            <div class="text-6xl mb-4">📧</div>

            <!-- Заголовок -->
            <h1 class="text-2xl font-bold text-white mb-2">
                Подтвердите ваш email
            </h1>

            <!-- Описание -->
            <p class="text-gray-400 text-sm leading-relaxed">
                Мы отправили письмо на ваш почтовый ящик.
                Перейдите по ссылке в письме, чтобы подтвердить адрес.
            </p>

            <!-- Повторная отправка -->
            <form method="POST" action="{{ route('verification.send') }}" class="mt-6">
                @csrf
                <button type="submit"
                        class="w-full bg-[#c8b88a] hover:bg-[#d4c49a] text-[#1a1a2e] font-bold py-3 rounded-lg transition shadow-lg shadow-[#c8b88a]/10 hover:shadow-[#c8b88a]/20">
                    Отправить письмо повторно
                </button>
            </form>

            <!-- Сообщение об успехе -->
            @if(session('success'))
                <p class="mt-4 text-sm text-green-400">
                    ✅ Новое письмо отправлено на ваш email.
                </p>
            @endif

            <!-- Выход -->
            <div class="mt-6">
                <form method="POST" action="#">
                    @csrf
                    <button type="submit" class="text-sm text-gray-500 hover:text-gray-300 transition">
                        Выйти
                    </button>
                </form>
            </div>

        </div>
    </div>
</x-app>