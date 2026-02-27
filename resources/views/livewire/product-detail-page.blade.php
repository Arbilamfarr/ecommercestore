<div class="bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        
        <!-- Breadcrumbs -->
        <nav class="flex text-sm text-gray-500 mb-8">
            <a href="/" wire:navigate class="hover:text-indigo-600 transition">Home</a>
            <span class="mx-2">/</span>
            <a href="/products" wire:navigate class="hover:text-indigo-600 transition">Products</a>
            <span class="mx-2">/</span>
            <span class="text-gray-900 font-medium truncate max-w-xs">{{ $product->name }}</span>
        </nav>

        <div class="lg:grid lg:grid-cols-2 lg:gap-x-12 xl:gap-x-16">
            
            <!-- Product Images -->
            <div class="flex flex-col-reverse">
                <div class="w-full aspect-w-1 aspect-h-1 bg-gray-200 rounded-2xl overflow-hidden sm:aspect-w-4 sm:aspect-h-3">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-center object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-400 bg-gray-50">
                            <svg class="h-24 w-24" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Product Info -->
            <div class="mt-10 px-4 sm:px-0 lg:mt-0 relative group">
                <div class="flex justify-between items-start">
                    <h1 class="text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">{{ $product->name }}</h1>
                    <button class="p-2 bg-gray-50 rounded-full text-gray-400 hover:text-red-500 hover:bg-gray-100 transition focus:outline-none flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                    </button>
                </div>
                
                <div class="mt-3">
                    <h2 class="sr-only">Product information</h2>
                    <p class="text-3xl font-black text-gray-900 border-b border-gray-100 pb-6">${{ number_format($product->price, 2) }}</p>
                </div>

                <div class="mt-6">
                    <h3 class="sr-only">Description</h3>
                    <div class="text-base text-gray-600 leading-relaxed font-normal space-y-4">
                        {!! nl2br(e($product->description ?? 'No description available for this product.')) !!}
                    </div>
                </div>

                <div class="mt-8 flex items-center mb-8">
                    @if($product->in_stock)
                        <div class="flex items-center text-sm font-medium text-emerald-600 bg-emerald-50 px-3 py-1 rounded-full">
                            <span class="w-2h-2 mr-2 bg-emerald-600 rounded-full shadow-sm"></span>
                            In Stock and Ready to Ship
                        </div>
                    @else
                        <div class="flex items-center text-sm font-medium text-red-600 bg-red-50 px-3 py-1 rounded-full">
                            <span class="w-2 h-2 mr-2 bg-red-600 rounded-full shadow-sm"></span>
                            Out of Stock
                        </div>
                    @endif
                </div>

                <!-- Add to cart -->
                @if($product->in_stock)
                    <div class="mt-8 border-t border-gray-100 pt-8">
                        @if (session()->has('success'))
                            <div class="mb-4 p-4 text-sm text-green-700 bg-green-50 rounded-lg flex items-center" role="alert">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                {{ session('success') }}
                                <a href="/cart" wire:navigate class="ml-auto font-medium shadow-sm border border-green-200 bg-white px-3 py-1 rounded-md text-green-700 hover:bg-green-100 transition">View Cart</a>
                            </div>
                        @endif

                        <div class="flex sm:flex-col1 space-y-4 sm:space-y-0 sm:space-x-4 items-center">
                            
                            <!-- Quantity -->
                            <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden bg-white shadow-sm flex-shrink-0">
                                <button wire:click="decrementQuantity" type="button" class="w-12 h-12 flex items-center justify-center text-gray-500 hover:bg-gray-100 transition focus:outline-none">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                                </button>
                                <input type="number" wire:model.live="quantity" readonly class="w-14 h-12 text-center text-gray-900 border-none font-bold outline-none focus:ring-0 cursor-default" min="1" max="100">
                                <button wire:click="incrementQuantity" type="button" class="w-12 h-12 flex items-center justify-center text-gray-500 hover:bg-gray-100 transition focus:outline-none">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                </button>
                            </div>

                            <button wire:click="addToCart" type="button" class="w-full flex-1 bg-indigo-600 border border-transparent rounded-lg py-3 px-8 flex items-center justify-center text-base font-medium text-white shadow-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-white focus:ring-indigo-600 transition hover:shadow-indigo-500/30 transform hover:-translate-y-0.5" wire:loading.attr="disabled">
                                <span wire:loading.remove wire:target="addToCart" class="flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                    Add to bag
                                </span>
                                <span wire:loading wire:target="addToCart">Adding...</span>
                            </button>
                        </div>
                    </div>
                @endif
                
                <!-- Trust Badges -->
                <div class="mt-8 pt-8 border-t border-gray-100">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="flex items-start text-sm text-gray-500">
                            <svg class="w-6 h-6 text-indigo-500 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span>Fast & Secure Delivery</span>
                        </div>
                        <div class="flex items-start text-sm text-gray-500">
                            <svg class="w-6 h-6 text-indigo-500 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                            <span>30 Days Return Policy</span>
                        </div>
                        <div class="flex items-start text-sm text-gray-500">
                            <svg class="w-6 h-6 text-indigo-500 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                            <span>100% Secure Checkout</span>
                        </div>
                        <div class="flex items-start text-sm text-gray-500">
                            <svg class="w-6 h-6 text-indigo-500 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                            <span>24/7 Dedicated Support</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
