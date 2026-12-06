<?php

use App\Models\Product;
use Livewire\Component;
use App\Models\Review;
use App\Notifications\NewReviewNotification;
use App\Models\User;

new class extends Component
{
    public $product;
    public $rating = '';
    public $comment = '';

    public function mount($slug)
    {
        $this->product = Product::where('slug', $slug)->firstOrFail();
    }

    public function addReview()
    {
        $this->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:3|max:1000',
        ]);

        if (Review::where('user_id', auth()->id())
            ->where('product_id', $this->product->id)->exists()) 
        {
            session()->flash('error', 'вы уже оставляли отзыв');
            return;        
        }

        $review = Review::create([
            'user_id' => auth()->id(),
            'product_id' => $this->product->id,
            'rating' => $this->rating,
            'comment' => $this->comment,
            'is_approved' => true,
        ]);

        $this->reset('rating', 'comment');

        $admins = User::where('is_admin', true)->get();
        foreach ($admins as $admin) {
            $admin->notify(new NewReviewNotification($review));
        }
    }

    public function render()
    {
        return $this->view(['product' => $this->product]);
    }
};
?>

<div>
    <div class="min-h-screen bg-[#1a1a2e] py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <nav class="text-sm text-gray-400 mb-6">
                <a href="/" class="hover:text-[#c8b88a] transition">Главная</a>
                <span class="mx-2">/</span>
                <a href="/catalog" class="hover:text-[#c8b88a] transition">Каталог</a>
                <span class="mx-2">/</span>
                <span class="text-white">{{ $product->title }}</span>
            </nav>

            <div class="flex flex-col lg:flex-row gap-8">
                
                <div class="lg:w-1/2">
                    <div class="bg-[#2a2a4a] rounded-2xl border border-[#3a3a5a] overflow-hidden">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" 
                                alt="{{ $product->title }}" 
                                class="w-full h-auto max-h-[500px] object-contain">
                        @else
                            <div class="w-full h-[400px] flex items-center justify-center text-gray-500 text-sm">
                                🖼️ Фото товара отсутствует
                            </div>
                        @endif
                    </div>
                </div>

                <div class="lg:w-1/2 space-y-6">
                    
                    <h1 class="text-3xl lg:text-4xl font-black text-white">
                        {{ $product->title }}
                    </h1>

                    @if($product->brand)
                        <p class="text-gray-400 text-sm">
                            Бренд: <span class="text-white">{{ $product->brand }}</span>
                        </p>
                    @endif

                    <div class="flex items-center gap-4">
                        <p class="text-4xl font-bold text-[#c8b88a]">
                            {{ number_format($product->price, 0, ',', ' ') }} ₽
                        </p>
                        @if($product->stock > 0)
                            <span class="text-green-400 text-sm font-medium bg-green-400/10 px-3 py-1 rounded-full">
                                В наличии
                            </span>
                        @else
                            <span class="text-red-400 text-sm font-medium bg-red-400/10 px-3 py-1 rounded-full">
                                Нет в наличии
                            </span>
                        @endif
                    </div>

                    @if($product->description)
                        <div class="border-t border-[#2a2a4a] pt-4">
                            <h3 class="text-white font-semibold mb-2">Описание</h3>
                            <p class="text-gray-300 text-sm leading-relaxed">
                                {{ $product->description }}
                            </p>
                        </div>
                    @endif

                    <!-- Характеристики (attributes) -->
                    @if($product->attributes && count($product->attributes) > 0)
                        <div class="border-t border-[#2a2a4a] pt-4">
                            <h3 class="text-white font-semibold mb-2">Характеристики</h3>
                            <ul class="space-y-1 text-sm">
                                @foreach($product->attributes as $key => $value)
                                    <li class="flex justify-between border-b border-[#1e1e32] py-1">
                                        <span class="text-gray-400">{{ ucfirst($key) }}</span>
                                        <span class="text-white">{{ $value }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Кнопка "В корзину" -->
                    <div class="border-t border-[#2a2a4a] pt-6 flex gap-4">
                        <button class="flex-1 bg-[#c8b88a] hover:bg-[#d4c49a] text-[#1a1a2e] py-3 rounded-xl font-bold transition-all duration-200 shadow-lg shadow-[#c8b88a]/20 hover:shadow-[#c8b88a]/30">
                            Добавить в корзину
                        </button>
                    </div>
                </div>
            </div>

            <div class="mt-12 border-t border-[#2a2a4a] pt-8">
                <h2 class="text-2xl font-bold text-white mb-6">Отзывы</h2>

                @if(session('error'))
                    <div class="bg-red-500/20 border border-red-500 text-red-400 px-4 py-3 rounded-lg mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                @auth
                    <div class="bg-[#2a2a4a] rounded-xl p-6 border border-[#3a3a5a] mb-8">
                        <h3 class="text-white font-semibold mb-4">Оставить отзыв</h3>

                        <form wire:submit="addReview" class="space-y-4">
                            {{-- ОЦЕНКА --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-1">Оценка</label>
                                <select wire:model="rating" required
                                        class="w-full bg-[#1e1e32] border border-[#3a3a5a] rounded-lg px-4 py-3 text-white focus:outline-none focus:border-[#c8b88a]">
                                    <option value="">Выберите оценку</option>
                                    <option value="5">★★★★★ Отлично</option>
                                    <option value="4">★★★★ Хорошо</option>
                                    <option value="3">★★★ Нормально</option>
                                    <option value="2">★★ Плохо</option>
                                    <option value="1">★ Ужасно</option>
                                </select>
                                @error('rating') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            {{-- КОММЕНТАРИЙ --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-1">Комментарий</label>
                                <textarea wire:model="comment" rows="3" required
                                        class="w-full bg-[#1e1e32] border border-[#3a3a5a] rounded-lg px-4 py-3 text-white focus:outline-none focus:border-[#c8b88a]"
                                        placeholder="Поделитесь впечатлениями..."></textarea>
                                @error('comment') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <button type="submit"
                                    class="bg-[#c8b88a] hover:bg-[#d4c49a] text-[#1a1a2e] font-bold px-6 py-3 rounded-lg transition">
                                Отправить отзыв
                            </button>
                        </form>
                    </div>
                @else
                    <div class="bg-[#2a2a4a] rounded-xl p-6 border border-[#3a3a5a] mb-8 text-center">
                        <p class="text-gray-400">
                            <a href="{{ route('login') }}" class="text-[#c8b88a] hover:underline">Войдите</a>, чтобы оставить отзыв
                        </p>
                    </div>
                @endauth

                {{-- СПИСОК ОТЗЫВОВ --}}
                @if($product->reviews->count() > 0)
                    <div class="space-y-4">
                        @foreach($product->reviews as $review)
                            <div class="bg-[#2a2a4a] rounded-xl p-4 border border-[#3a3a5a]">
                                <div class="flex justify-between items-start mb-2">
                                    <div>
                                        <span class="text-white font-semibold">{{ $review->user->name }}</span>
                                        <span class="text-gray-500 text-xs ml-2">{{ $review->created_at->format('d.m.Y') }}</span>
                                    </div>
                                    <div class="text-[#c8b88a]">
                                        @for($i = 1; $i <= 5; $i++)
                                            {{ $i <= $review->rating ? '★' : '☆' }}
                                        @endfor
                                    </div>
                                </div>
                                <p class="text-gray-300 text-sm">{{ $review->comment }}</p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-400">Пока нет отзывов. Будьте первым!</p>
                @endif
            </div>
        </div>
    </div>
</div>