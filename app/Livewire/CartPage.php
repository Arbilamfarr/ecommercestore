<?php

namespace App\Livewire;

use Livewire\Component;
use App\Helpers\CartManagement;

class CartPage extends Component
{
    public $cart_items = [];
    public $grand_total = 0;

    public function mount()
    {
        $this->cart_items = CartManagement::getCartItemsFromCookie();
        $this->grand_total = CartManagement::calculateGrandTotal($this->cart_items);
    }

    public function removeItem($product_id)
    {
        $this->cart_items = CartManagement::removeCartItem($product_id);
        $this->grand_total = CartManagement::calculateGrandTotal($this->cart_items);
        $this->dispatch('refresh-cart');
    }

    public function incrementQty($product_id)
    {
        $this->cart_items = CartManagement::incrementQuantityToCartItem($product_id);
        $this->grand_total = CartManagement::calculateGrandTotal($this->cart_items);
        $this->dispatch('refresh-cart');
    }

    public function decrementQty($product_id)
    {
        $this->cart_items = CartManagement::decrementQuantityToCartItem($product_id);
        $this->grand_total = CartManagement::calculateGrandTotal($this->cart_items);
        $this->dispatch('refresh-cart');
    }

    public function render()
    {
        return view('livewire.cart-page');
    }
}
