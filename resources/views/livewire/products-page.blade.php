<div class="bg-gray-50 min-h-screen py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumbs & Title -->
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-8">
            <div>
                <nav class="flex text-sm text-gray-500 mb-2">
                    <a href="/" class="hover:text-indigo-600 transition">Home</a>
                    <span class="mx-2">/</span>
                    <span class="text-gray-900 font-medium">Products</span>
                </nav>
                <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">All Products</h1>
            </div>
            
            <div class="mt-4 md:mt-0 relative w-full md:w-64 lg:w-96">
                <!-- Search Bar -->
                <input wire:model.live.debounce.300ms="search" type="text" class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition" placeholder="Search products...">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
            </div>
        </div>

        <div class="flex flex-col lg:flex-row gap-8">
            
            <!-- Filters Sidebar -->
            <div class="w-full lg:w-1/4 bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex-shrink-0 h-fit">
                <!-- Sorting -->
                <div class="mb-8 border-b border-gray-100 pb-6">
                    <h3 class="text-sm font-bold tracking-wide text-gray-900 uppercase mb-4">Sort By</h3>
                    <select wire:model.live="sort" class="w-full bg-gray-50 border border-gray-200 text-gray-700 py-2 px-3 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-sm transition transition">
                        <option value="latest">Latest Arrivals</option>
                        <option value="price_asc">Price: Low to High</option>
                        <option value="price_desc">Price: High to Low</option>
                    </select>
                </div>

                <!-- Category Filter -->
                <div>
                    <h3 class="text-sm font-bold tracking-wide text-gray-900 uppercase mb-4">Categories</h3>
                    <div class="space-y-3">
                        @foreach($categories as $category)
                            <div class="flex items-center">
                                <input wire:model.live="selectedCategories" id="category-{{ $category->id }}" value="{{ $category->id }}" type="checkbox" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded transition cursor-pointer">
                                <label for="category-{{ $category->id }}" class="ml-3 text-sm text-gray-600 cursor-pointer hover:text-indigo-600 transition hidden sm:inline-block truncate">
                                    {{ $category->name }}
                                </label>
                                <span class="ml-auto text-xs text-gray-400 bg-gray-100 py-0.5 px-2 rounded-full">
                                    {{ $category->products()->count() }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
                
                <div class="mt-8 pt-6 border-t border-gray-100">
                    <button wire:click="$set('selectedCategories', [])" class="w-full py-2 text-sm font-medium text-indigo-600 bg-indigo-50 rounded-lg hover:bg-indigo-100 transition">
                        Clear Filters
                    </button>
                </div>
            </div>

            <!-- Product Grid -->
            <div class="w-full lg:w-3/4">
                
                <div wire:loading.class="opacity-50" class="transition-opacity duration-300">
                    @if($products->count() > 0)
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($products as $product)
                                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden group hover:shadow-lg transition-all transform hover:-translate-y-1 duration-300 relative flex flex-col h-full">
                                    <a href="/products/{{ $product->slug }}" wire:navigate class="block relative aspect-w-1 aspect-h-1 overflow-hidden bg-gray-200">
                                        @if($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="object-center object-cover group-hover:scale-105 transition-transform duration-500 w-full h-56">
                                        @else
                                            <div class="w-full h-56 text-gray-400 flex items-center justify-center bg-gray-100 group-hover:scale-105 transition-transform duration-500">
                                                <svg class="h-16 w-16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            </div>
                                        @endif
                                        
                                        @if($product->is_featured)
                                            <div class="absolute top-3 right-3 bg-indigo-600 text-white text-xs font-bold px-2 py-1 rounded-md mb-2 shadow-sm">
                                                Featured
                                            </div>
                                        @endif
                                    </a>
                                    
                                    <div class="p-5 flex-grow flex flex-col">
                                        <div class="text-xs font-medium text-indigo-600 tracking-wide uppercase mb-1">
                                            {{ $product->category->name ?? 'Category' }}
                                        </div>
                                        <h3 class="text-lg font-bold text-gray-900 mb-1 leading-tight line-clamp-2">
                                            <a href="/products/{{ $product->slug }}" wire:navigate class="hover:text-indigo-600 transition">
                                                {{ $product->name }}
                                            </a>
                                        </h3>
                                        <div class="flex items-center mt-auto pt-4 flex-wrap gap-2">
                                            <span class="text-xl font-black text-gray-900">${{ number_format($product->price, 2) }}</span>
                                            
                                            <button class="ml-auto flex items-center justify-center bg-gray-900 text-white p-2 rounded-lg hover:bg-gray-800 transition shadow-sm group-hover:shadow group-hover:-translate-y-0.5" title="Add to Cart">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <div class="mt-10">
                            {{ $products->links() }}
                        </div>
                    @else
                        <!-- Empty State -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
                            <svg class="mx-auto h-16 w-16 text-gray-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <h3 class="text-lg font-medium text-gray-900 mb-1">No products found</h3>
                            <p class="text-gray-500 max-w-sm mx-auto">We couldn't find anything matching your search criteria. Try adjusting your filters or search term.</p>
                            <div class="mt-6">
                                <button wire:click="$set('search', ''); $set('selectedCategories', [])" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-indigo-700 bg-indigo-100 hover:bg-indigo-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition">
                                    Clear all filters
                                </button>
                            </div>
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
</div>
