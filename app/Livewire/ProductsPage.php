<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Product;
use App\Models\Category;

class ProductsPage extends Component
{
    use WithPagination;

    public $search = '';
    public $selectedCategories = [];
    public $sort = 'latest';
    
    protected $queryString = [
        'search' => ['except' => ''],
        'selectedCategories' => ['except' => []],
        'sort' => ['except' => 'latest']
    ];

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedSelectedCategories()
    {
        $this->resetPage();
    }

    public function updatedSort()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Product::where('is_active', true);

        if (!empty($this->search)) {
            $query->where('name', 'like', '%' . $this->search . '%');
        }

        if (!empty($this->selectedCategories)) {
            $query->whereIn('category_id', $this->selectedCategories);
        }

        if ($this->sort == 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($this->sort == 'price_desc') {
            $query->orderBy('price', 'desc');
        } else {
            $query->latest();
        }

        $products = $query->paginate(9);
        $categories = Category::where('is_active', true)->get();

        return view('livewire.products-page', [
            'products' => $products,
            'categories' => $categories
        ]);
    }
}
