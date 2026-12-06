<?php

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Product;
// use App\Livewire\Traits\CartTrait;
use Livewire\Attributes\Url;
use App\Services\CartService;

new class extends Component
{
    use WithPagination;
    #[Url]
    public $search = '';
    #[Url]
    public $categoryId = '';
    #[Url]
    public $sort = '';

    public $priceMin = '';
    public $priceMax = '';

    public $addedItems = [];

    public function mount()
    {
        $this->search = request()->query('search', '');
        $this->categoryId = request()->query('category', '');
    }

    public function applySearchFilter($query)
    {
        if($this->search) {
            $query->where('title', 'like', '%' . $this->search . '%');
        }
    }

    public function addToCart(int $itemId, CartService $cart): void
    {
        $cart->add(
            $itemId,
            auth()->id(),
            session()->getId()
        );

        $this->addedItems[] = $itemId;
    }

    public function applyCategoryFilter($query)
    {
        switch ($this->categoryId) {
            case 1:
                $query->where('category_id', '=', 1);
                break;
            case 2:
                $query->where('category_id', '=', 2);
                break;
            case 3:
                $query->where('category_id', '=', 3);
                break;
            case 4:
                $query->where('category_id', '=', 4);
                break;
        }
    }

    private function applyPriceFilter($query)
    {
        if ($this->priceMin && $this->priceMax) {
            $query->whereBetween('price', [$this->priceMin, $this->priceMax]);
        } elseif ($this->priceMin) {
            $query->where('price', '>=', $this->priceMin);
        } elseif ($this->priceMax) {
            $query->where('price', '<=', $this->priceMax);
        }
    }

    public function applySortFilter($query)
    {
        switch ($this->sort) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
        }
    }

    public function render()
    {
        $query = Product::query();

        $this->applySearchFilter($query);
        $this->applyCategoryFilter($query);
        $this->applyPriceFilter($query);
        $this->applySortFilter($query);

        $products = $query->paginate(16);

        return $this->view(compact('products'));
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingCategoryId()
    {
        $this->resetPage();
    }

    public function updatingSort()
    {
        $this->resetPage();
    }

    public function updatingPriceMin()
    {
        $this->resetPage();
    }

    public function updatingPriceMax()
    {
        $this->resetPage();
}
};
?>

<div class="min-h-screen bg-[#1a1a2e] py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <h1 class="text-4xl font-black text-white mb-2">
            Каталог <span class="text-[#c8b88a]">инструментов</span>
        </h1>
        <p class="text-gray-400 text-sm mb-8">
            Профессиональный инструмент для дома и бизнеса
        </p>

        <div class="flex flex-col sm:flex-row gap-4 mb-8">

            <div class="relative flex-1">
                <input wire:model.live="search" type="text" 
                       placeholder="Поиск инструментов..." 
                       class="w-full bg-[#2a2a4a] text-gray-300 placeholder-gray-500 border border-[#3a3a5a] rounded-full py-3 px-5 pl-12 text-sm focus:outline-none focus:border-[#c8b88a] transition-colors duration-200">
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>

            <div class="relative min-w-[180px]">
                <select wire:model.live="categoryId" class="w-full bg-[#2a2a4a] text-gray-300 border border-[#3a3a5a] rounded-full py-3 px-5 pr-10 text-sm appearance-none focus:outline-none focus:border-[#c8b88a] transition-colors duration-200 cursor-pointer hover:bg-[#333355]">
                    <option value="">Все категории</option>
                    <option value="1">Дрели</option>
                    <option value="2">Пилы</option>
                    <option value="3">Шлифмашины</option>
                    <option value="4">Перфораторы</option>
                </select>
                <svg class="absolute right-4 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-500 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </div>

            <div class="relative min-w-[180px]">
                <select wire:model.live="sort" class="w-full bg-[#2a2a4a] text-gray-300 border border-[#3a3a5a] rounded-full py-3 px-5 pr-10 text-sm appearance-none focus:outline-none focus:border-[#c8b88a] transition-colors duration-200 cursor-pointer hover:bg-[#333355]">
                    <option value="default">По умолчанию</option>
                    <option value="price_asc">Сначала дешёвые</option>
                    <option value="price_desc">Сначала дорогие</option>
                    <option value="newest">Сначала новинки</option>
                </select>
                <svg class="absolute right-4 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-500 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </div>

            <input
                type="text"
                wire:model.live="priceMin"
                inputmode="numeric"
                pattern="[0-9]*"
                oninput="this.value=this.value.replace(/\D/g,'')"
                placeholder="От"
                class="w-24 bg-[#2a2a4a] text-gray-300 placeholder-gray-500 border border-[#3a3a5a] rounded-full py-3 px-4 text-sm focus:outline-none focus:border-[#c8b88a] transition-colors duration-200">

            <input
                type="text"
                wire:model.live="priceMax"
                inputmode="numeric"
                pattern="[0-9]*"
                oninput="this.value=this.value.replace(/\D/g,'')"
                placeholder="До"
                class="w-24 bg-[#2a2a4a] text-gray-300 placeholder-gray-500 border border-[#3a3a5a] rounded-full py-3 px-4 text-sm focus:outline-none focus:border-[#c8b88a] transition-colors duration-200">

        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6 mb-6">
            @foreach ($products as $product)
                <div class="bg-[#2a2a4a] rounded-2xl overflow-hidden border border-[#3a3a5a] hover:border-[#c8b88a] transition-all duration-300 hover:scale-105 hover:shadow-2xl hover:shadow-[#c8b88a]/10 group">
                    <div class="h-48 bg-[#333355] flex items-center justify-center text-gray-500 text-sm">
                        <a href="{{Route('product.show', $product->slug)}}" class="block h-48 bg-[#333355] flex items-center justify-center">
                            <img src="{{ asset('storage/' . $product->image) }}" 
                                alt="{{ $product->title }}" 
                                class="w-full h-full object-cover">
                        </a>
                    </div>
                    <div class="p-4">
                        <h3 class="text-white font-semibold text-sm truncate">{{ $product->title }}</h3>
                        <p class="text-[#c8b88a] font-bold text-lg mt-1">{{ number_format($product->price, 0, ',', ' ') }} ₽</p>
                        <button class="w-full mt-3 py-2 rounded-lg text-sm font-bold transition-all duration-200
                                {{ in_array($product->id, $this->addedItems) 
                                    ? 'bg-gray-600 text-gray-300 cursor-not-allowed' 
                                    : 'bg-[#c8b88a] hover:bg-[#b8a87a] text-[#1a1a2e]' }}"
                            {{ in_array($product->id, $this->addedItems) ? 'disabled' : '' }}
                            wire:click="addToCart({{ $product->id }})">
                                {{ in_array($product->id, $this->addedItems) ? 'В корзине' : 'В корзину' }}
                        </button>
                    </div>
                </div>
            @endforeach
        </div>

        {{ $products->links() }}

    </div>
</div>