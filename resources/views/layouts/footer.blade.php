<!-- ФУТЕР -->
<footer class="min-h-screen w-full bg-[#000000] border-t-2 border-[#2a2a4a]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
        
        <!-- ОСНОВНАЯ СЕТКА: 4 колонки -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12">
            
            <!-- КОЛОНКА 1: ТОЛЬКО ЭМБЛЕМА (на пол-экрана) -->
            <div class="flex items-center justify-center lg:justify-start">
                <!-- ЗДЕСЬ БУДЕТ БОЛЬШАЯ ЭМБЛЕМА -->
                <div class="w-full aspect-square max-w-[300px] lg:max-w-[350px] rounded-2xl flex items-center justify-center shadow-lg shadow-[#0a0a1a]/50">
                    <!-- ЗАМЕНИ ЭТОТ БЛОК НА <img> -->
                    <img src="{{ asset('images/footer-logo.png') }}" alt="">
                </div>
            </div>

            <!-- КОЛОНКА 2: Каталог -->
            <div>
                <h3 class="text-white font-bold text-lg mb-4 border-b border-[#2a2a4a] pb-2">
                    Каталог
                </h3>
                <ul class="space-y-2">
                    <li><a href="/catalog?category=1" class="text-gray-400 hover:text-[#c8b88a] transition-colors duration-200 text-sm">Дрели</a></li>
                    <li><a href="/catalog?category=2" class="text-gray-400 hover:text-[#c8b88a] transition-colors duration-200 text-sm">Пилы</a></li>
                    <li><a href="/catalog?category=3" class="text-gray-400 hover:text-[#c8b88a] transition-colors duration-200 text-sm">Шлифмашины</a></li>
                    <li><a href="/catalog?category=4" class="text-gray-400 hover:text-[#c8b88a] transition-colors duration-200 text-sm">Перфораторы</a></li>
                    <li><a href="/catalog?category=5" class="text-gray-400 hover:text-[#c8b88a] transition-colors duration-200 text-sm">Электролобзики</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-white font-bold text-lg mb-4 border-b border-[#2a2a4a] pb-2">
                    Информация
                </h3>
                <ul class="space-y-2">
                    <li><a href="#" class="text-gray-400 hover:text-[#c8b88a] transition-colors duration-200 text-sm">О магазине</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-[#c8b88a] transition-colors duration-200 text-sm">Доставка и оплата</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-[#c8b88a] transition-colors duration-200 text-sm">Гарантия и возврат</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-[#c8b88a] transition-colors duration-200 text-sm">Контакты</a></li>
                    <li>
                        <a href="{{ route('api') }}" 
                        class="inline-flex items-center space-x-2 bg-[#2a2a4a] hover:bg-[#3a3a5a] text-[#c8b88a] hover:text-white px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200 border border-[#3a3a5a] mt-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                            </svg>
                            <span>API</span>
                        </a>
                    </li>
                </ul>
            </div>
            <!-- КОЛОНКА 4: Контакты -->
            <div>
                <h3 class="text-white font-bold text-lg mb-4 border-b border-[#2a2a4a] pb-2">
                    Контакты
                </h3>
                <ul class="space-y-3">
                    <li class="flex items-start space-x-3">
                        <svg class="w-5 h-5 text-[#c8b88a] mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <span class="text-gray-400 text-sm">+7 (999) 888-77-66</span>
                    </li>
                    <li class="flex items-start space-x-3">
                        <svg class="w-5 h-5 text-[#c8b88a] mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span class="text-gray-400 text-sm">info@ironhive.ru</span>
                    </li>
                    <li class="flex items-start space-x-3">
                        <svg class="w-5 h-5 text-[#c8b88a] mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="text-gray-400 text-sm">Пн–Пт: 10:00 – 20:00</span>
                    </li>
                    <li class="flex items-start space-x-3">
                        <svg class="w-5 h-5 text-[#c8b88a] mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span class="text-gray-400 text-sm">Москва, ул. Инструментальная 1</span>
                    </li>
                </ul>
            </div>

        </div>

        <!-- НИЖНЯЯ ПОЛОСА: CopyRight -->
        <div class="mt-12 pt-6 border-t border-[#2a2a4a] flex flex-col sm:flex-row justify-between items-center gap-4">
            <p class="text-gray-500 text-sm">
                © 2026 IRONHIVE. Все права защищены.
            </p>
            <div class="flex space-x-4 text-sm">
                <a href="#" class="text-gray-500 hover:text-[#c8b88a] transition-colors duration-200">Политика конфиденциальности</a>
                <a href="#" class="text-gray-500 hover:text-[#c8b88a] transition-colors duration-200">Пользовательское соглашение</a>
            </div>
        </div>

    </div>
</footer>