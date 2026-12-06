<header class="top-0 left-0 w-full z-50 bg-[#1a1a2e] border-b-2 border-[#3a3a5a] shadow-lg shadow-[#0a0a1a]/50">
    <div class="w-full px-4 sm:px-6 lg:px-12">
        <div class="flex items-center justify-between h-20 sm:h-24 lg:h-28 gap-2 sm:gap-4">

            {{-- ЛЕВАЯ ЧАСТЬ: Лого + текст --}}
            <div class="flex items-center gap-2 sm:gap-3 flex-shrink-0">
                <img src="{{ asset('images/header-logo.webp') }}" 
                     alt="IRONHIVE"
                     class="w-auto h-10 sm:h-14 lg:h-20 object-contain">
                <div class="flex flex-col">
                    <span class="text-lg sm:text-2xl lg:text-4xl font-black tracking-tight text-white leading-none">
                        IRONHIVE
                    </span>
                    <span class="hidden sm:block text-[8px] lg:text-xs font-medium text-gray-400 tracking-widest uppercase mt-1">
                        Мощь в твоих руках
                    </span>
                </div>
            </div>

            {{-- ЦЕНТР: Поиск (скрыт на мобилке, на планшете уже) --}}
            <div class="hidden md:flex items-center flex-1 max-w-md lg:max-w-xl mx-2 lg:mx-6">
                <form action="/catalog" method="GET" class="relative w-full">
                    <input type="text" 
                           name="search" 
                           placeholder="Поиск..." 
                           class="w-full bg-[#2a2a4a] text-gray-300 placeholder-gray-500 border border-[#3a3a5a] rounded-full py-2 px-4 pr-10 text-sm focus:outline-none focus:border-[#5a5a8a] transition-colors duration-200">
                    <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2">
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </button>
                </form>
            </div>

            {{-- ПРАВАЯ ЧАСТЬ: Навигация + авторизация --}}
            <div class="flex items-center gap-2 sm:gap-4 lg:gap-8 flex-shrink-0">
                <nav class="hidden lg:flex items-center space-x-6 xl:space-x-8">
                    <a href="/" 
                       class="transition-all duration-200 text-sm font-medium pb-1
                              {{ request()->is('/') 
                                    ? 'text-white border-b-2 border-[#c8b88a]' 
                                    : 'text-gray-300 hover:text-white hover:border-b-2 hover:border-[#5a5a8a]' }}">
                        Главная
                    </a>
                    <a href="/catalog" 
                       class="transition-all duration-200 text-sm font-medium pb-1
                              {{ request()->is('catalog*') 
                                    ? 'text-white border-b-2 border-[#c8b88a]' 
                                    : 'text-gray-300 hover:text-white hover:border-b-2 hover:border-[#5a5a8a]' }}">
                        Каталог
                    </a>
                    <a href="{{ route('cart.index') }}" 
                       class="transition-all duration-200 text-sm font-medium pb-1
                              {{ request()->routeIs('cart.*') 
                                    ? 'text-white border-b-2 border-[#c8b88a]' 
                                    : 'text-gray-300 hover:text-white hover:border-b-2 hover:border-[#5a5a8a]' }}">
                        Корзина
                    </a>
                </nav>

                @auth    
                    <a href="{{route('cart.index')}}" class="lg:hidden text-gray-300 hover:text-white transition-colors duration-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </a>
                
                    <div class="flex items-center gap-2 sm:gap-4">
                        @if(auth()->user()->avatar)
                            <a href="{{ route('profile') }}">
                                <img src="{{ asset('storage/' . auth()->user()->avatar) }}" 
                                     alt="Аватар" 
                                     class="w-9 h-9 sm:w-12 sm:h-12 rounded-full object-cover border-2 border-[#c8b88a]">
                            </a>
                        @else
                            <a href="{{ route('profile') }}">
                                <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-[#2a2a4a] border-2 border-[#3a3a5a] flex items-center justify-center text-gray-400 text-sm font-bold">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                            </a>
                        @endif
                        <a href="{{ route('profile') }}" class="hidden sm:block">
                            <span class="text-gray-300 text-sm font-medium">
                                {{ auth()->user()->name }}
                            </span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" 
                                    class="bg-[#2a2a4a] hover:bg-[#3a3a5a] text-white px-3 sm:px-4 py-2 rounded-full text-xs sm:text-sm font-medium transition-all duration-200 border border-[#4a4a6a]">
                                Выйти
                            </button>
                        </form>
                    </div>
                @else               
                    <a href="{{ route('register') }}" class="hidden sm:inline-block bg-gradient-to-r from-[#2a2a4a] to-[#3a3a5a] hover:from-[#3a3a5a] hover:to-[#4a4a6a] text-white px-4 lg:px-5 py-2.5 rounded-full text-xs lg:text-sm font-medium transition-all duration-200 border border-[#4a4a6a] shadow-lg shadow-[#0a0a1a]/30">
                        Регистрация
                    </a>
                    <a href="{{ route('login') }}" class="bg-gradient-to-r from-[#2a2a4a] to-[#3a3a5a] hover:from-[#3a3a5a] hover:to-[#4a4a6a] text-white px-4 lg:px-5 py-2.5 rounded-full text-xs lg:text-sm font-medium transition-all duration-200 border border-[#4a4a6a] shadow-lg shadow-[#0a0a1a]/30">
                        Войти
                    </a>
                @endauth
            </div>
        </div>
    </div>
</header>