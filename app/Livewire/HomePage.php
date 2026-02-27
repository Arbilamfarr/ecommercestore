<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Category;
use App\Models\Product;

class HomePage extends Component
{
    public function render()
    {
        $categories = Category::where('is_active', true)->take(4)->get();
        $featuredProducts = Product::where('is_active', true)->where('is_featured', true)->take(8)->get();

        return view('livewire.home-page', [
            'categories' => $categories,
            'featuredProducts' => $featuredProducts
        ]);
    }
}
