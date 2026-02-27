<?php

namespace App\Livewire\Partials;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Helpers\CartManagement;

class Navbar extends Component
{
    public $total_count = 0;

    public function mount()
    {
        $this->total_count = count(CartManagement::getCartItemsFromCookie());
    }

    #[On('refresh-cart')]
    public function updateCartCount($total_count = null)
    {
        $this->total_count = count(CartManagement::getCartItemsFromCookie());
    }

    public function render()
    {
        return view('livewire.partials.navbar');
    }
}
