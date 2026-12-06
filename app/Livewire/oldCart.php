<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Product;
use App\Models\User;
use App\Models\CartItem;

class Cart extends Component
{
    use WithPagination;

    public $userStatus = false;
    public $userId = 0;
    public $sessionId = '';
    public function mount()
    {
        if (auth()->id()) {
            $this->userStatus = true;
            $this->userId = auth()->id();
        } else {
            $this->sessionId = session()->getId();
        }
    }
    public function render()
    {
        if ($this->userStatus) {
            $cartItems = CartItem::with('product')
                ->where('user_id', $this->userId)
                ->get();
        } elseif (!$this->userStatus) {
            $cartItems = CartItem::with('product')
                ->where('session_id', $this->sessionId)
                ->get();
        }
        return view('livewire.cart', compact('cartItems'));
    }
}
