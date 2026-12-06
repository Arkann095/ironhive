<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 — Ошибка сервера | IRONHIVE</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#1a1a2e] min-h-screen flex items-center justify-center p-6">

    <div class="max-w-lg w-full text-center">

        <!-- ИКОНКА -->
        <div class="w-24 h-24 mx-auto bg-[#2a2a4a] rounded-2xl border-2 border-[#3a3a5a] flex items-center justify-center mb-8 shadow-lg shadow-[#0a0a1a]/50">
            <span class="text-5xl">⚙️</span>
        </div>

        <!-- КОД -->
        <h1 class="text-8xl font-black text-[#c8b88a] leading-none">500</h1>

        <!-- ЗАГОЛОВОК -->
        <h2 class="text-2xl font-bold text-white mt-4">
            Что-то сломалось
        </h2>

        <!-- ПОДПИСЬ -->
        <p class="text-gray-400 mt-3 text-lg">
            Даже у самого мощного инструмента бывают осечки.
            Мы уже чиним — попробуйте обновить страницу чуть позже.
        </p>

        <!-- КНОПКИ -->
        <div class="mt-8 flex flex-col sm:flex-row justify-center gap-4">
            <a href="/" 
               class="bg-[#c8b88a] hover:bg-[#b8a87a] text-[#1a1a2e] px-8 py-3 rounded-full font-bold transition-all duration-200 shadow-lg">
                На главную
            </a>
            <a href="/catalog" 
               class="border-2 border-[#c8b88a] hover:bg-[#c8b88a] hover:text-[#1a1a2e] text-[#c8b88a] px-8 py-3 rounded-full font-bold transition-all duration-200">
                В каталог
            </a>
        </div>

        <!-- МЕЛКИЙ ТЕКСТ -->
        <p class="text-gray-600 text-xs mt-10">
            © 2026 IRONHIVE. Мощь в твоих руках.
        </p>

    </div>

</body>
</html>