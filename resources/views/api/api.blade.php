```blade
<x-app title="API">
    <div class="min-h-screen bg-[#1a1a2e] py-16">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center mb-12">
                <h1 class="text-5xl font-black text-white">
                    <span class="text-[#c8b88a]">API</span> IRONHIVE
                </h1>
                <p class="text-gray-400 mt-4 text-lg">
                    Публичные эндпоинты (открываются в браузере)
                </p>
            </div>

            <div class="bg-[#2a2a4a] rounded-2xl border border-[#3a3a5a] overflow-hidden">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-[#3a3a5a]">
                            <th class="text-left px-6 py-4 text-[#c8b88a] font-bold text-sm uppercase tracking-wider">Метод</th>
                            <th class="text-left px-6 py-4 text-[#c8b88a] font-bold text-sm uppercase tracking-wider">URL</th>
                            <th class="text-left px-6 py-4 text-[#c8b88a] font-bold text-sm uppercase tracking-wider">Описание</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b border-[#3a3a5a] hover:bg-[#333355] transition">
                            <td class="px-6 py-4"><span class="bg-blue-500/20 text-blue-400 px-2 py-1 rounded text-xs font-bold">GET</span></td>
                            <td class="px-6 py-4"><a href="/api/products" target="_blank" class="text-white font-mono text-sm hover:text-[#c8b88a]">/api/products</a></td>
                            <td class="px-6 py-4 text-gray-400 text-sm">Список всех товаров</td>
                        </tr>
                        <tr class="border-b border-[#3a3a5a] hover:bg-[#333355] transition">
                            <td class="px-6 py-4"><span class="bg-blue-500/20 text-blue-400 px-2 py-1 rounded text-xs font-bold">GET</span></td>
                            <td class="px-6 py-4"><a href="/api/products/drehl-bosch" target="_blank" class="text-white font-mono text-sm hover:text-[#c8b88a]">/api/products/{slug}</a></td>
                            <td class="px-6 py-4 text-gray-400 text-sm">Один товар по slug</td>
                        </tr>
                        <tr class="border-b border-[#3a3a5a] hover:bg-[#333355] transition">
                            <td class="px-6 py-4"><span class="bg-blue-500/20 text-blue-400 px-2 py-1 rounded text-xs font-bold">GET</span></td>
                            <td class="px-6 py-4"><a href="/api/categories" target="_blank" class="text-white font-mono text-sm hover:text-[#c8b88a]">/api/categories</a></td>
                            <td class="px-6 py-4 text-gray-400 text-sm">Список категорий</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mt-12 bg-[#2a2a4a] rounded-2xl border border-[#3a3a5a] p-6">
                <h2 class="text-xl font-bold text-white mb-4">🔒 Защищённые эндпоинты</h2>
                <p class="text-gray-400 text-sm mb-4">
                    Эти эндпоинты требуют токен. В браузере не открываются — используй Postman или curl.
                </p>
                <ul class="space-y-2 text-sm font-mono text-gray-300">
                    <li><span class="text-green-400">POST</span> /api/login — вход и получение токена</li>
                    <li><span class="text-blue-400">GET</span> /api/user — данные пользователя</li>
                    <li><span class="text-blue-400">GET</span> /api/cart — содержимое корзины</li>
                    <li><span class="text-green-400">POST</span> /api/cart — добавить товар</li>
                    <li><span class="text-blue-400">GET</span> /api/orders — история заказов</li>
                    <li><span class="text-green-400">POST</span> /api/orders — создать заказ</li>
                    <li><span class="text-red-400">POST</span> /api/logout — выход</li>
                </ul>
            </div>

        </div>
    </div>
</x-app>
```