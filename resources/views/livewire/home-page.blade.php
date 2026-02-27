<div>
    <!-- Hero Section -->
    <div class="relative bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto">
            <div class="relative z-10 pb-8 bg-white sm:pb-16 md:pb-20 lg:max-w-2xl lg:w-full lg:pb-28 xl:pb-32 pt-10 sm:pt-16 lg:pt-20">
                <main class="mt-10 mx-auto max-w-7xl px-4 sm:mt-12 sm:px-6 md:mt-16 lg:mt-20 lg:px-8 xl:mt-28">
                    <div class="sm:text-center lg:text-left">
                        <h1 class="text-4xl tracking-tight font-extrabold text-gray-900 sm:text-5xl md:text-6xl">
                            <span class="block xl:inline">Premium exactly for</span>
                            <span class="block text-indigo-600 xl:inline">your lifestyle.</span>
                        </h1>
                        <p class="mt-3 text-base text-gray-500 sm:mt-5 sm:text-lg sm:max-w-xl sm:mx-auto md:mt-5 md:text-xl lg:mx-0">
                            Discover the latest collection of electronics, fashion, and accessories. Experience the best shopping journey with curated deals just for you.
                        </p>
                        <div class="mt-5 sm:mt-8 sm:flex sm:justify-center lg:justify-start">
                            <div class="rounded-md shadow">
                                <a href="/products" wire:navigate class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 md:py-4 md:text-lg md:px-10 transition">
                                    Shop Now
                                </a>
                            </div>
                            <div class="mt-3 sm:mt-0 sm:ml-3">
                                <a href="#categories" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-indigo-700 bg-indigo-100 hover:bg-indigo-200 md:py-4 md:text-lg md:px-10 transition">
                                    Categories
                                </a>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </div>
        <div class="lg:absolute lg:inset-y-0 lg:right-0 lg:w-1/2 bg-indigo-50 flex items-center justify-center">
            <!-- Hero placeholder image or pattern -->
            <div class="w-full h-64 sm:h-72 md:h-96 lg:h-full flex items-center justify-center bg-gradient-to-br from-indigo-500 to-purple-600 rounded-l-[100px] shadow-2xl transform translate-x-8">
                <svg class="w-32 h-32 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
            </div>
        </div>
    </div>

    <!-- Featured Categories Section -->
    <div id="categories" class="bg-gray-50 py-16 sm:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="sm:flex sm:items-baseline sm:justify-between">
                <h2 class="text-2xl font-extrabold tracking-tight text-gray-900">Shop by Category</h2>
                <a href="/categories" class="hidden text-sm font-semibold text-indigo-600 hover:text-indigo-500 sm:block">Browse all categories<span aria-hidden="true"> &rarr;</span></a>
            </div>

            <div class="mt-6 grid grid-cols-1 gap-y-6 sm:grid-cols-2 sm:grid-rows-2 sm:gap-x-6 lg:gap-8">
                @if($categories->count() > 0)
                    @foreach($categories as $index => $category)
                        <div class="group aspect-w-2 aspect-h-1 rounded-lg overflow-hidden sm:aspect-h-1 sm:aspect-w-1 sm:row-span-2 relative shadow-md hover:shadow-xl transition-shadow cursor-pointer">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent z-10 transition-opacity group-hover:opacity-90"></div>
                            @if($category->image)
                                <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="object-center object-cover group-hover:scale-105 transition-transform duration-500">
                            @else
                                <div class="w-full h-full bg-indigo-100 flex items-center justify-center group-hover:scale-105 transition-transform duration-500">
                                    <span class="text-indigo-300 font-bold text-4xl">{{ substr($category->name, 0, 1) }}</span>
                                </div>
                            @endif
                            <div class="absolute inset-0 flex items-end p-6 z-20">
                                <div>
                                    <h3 class="font-semibold text-xl text-white">
                                        <a href="#">
                                            <span class="absolute inset-0"></span>
                                            {{ $category->name }}
                                        </a>
                                    </h3>
                                    <p aria-hidden="true" class="mt-1 text-sm text-gray-300">Shop now</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="col-span-full py-10 text-center bg-white rounded-lg border border-gray-200 shadow-sm">
                        <p class="text-gray-500">No categories found.</p>
                    </div>
                @endif
            </div>

            <div class="mt-6 sm:hidden">
                <a href="/categories" class="block text-sm font-semibold text-indigo-600 hover:text-indigo-500">Browse all categories<span aria-hidden="true"> &rarr;</span></a>
            </div>
        </div>
    </div>

    <!-- Featured Products Section -->
    <div class="bg-white py-16 sm:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="md:flex md:items-center md:justify-between">
                <h2 class="text-2xl font-extrabold tracking-tight text-gray-900">Trending Products</h2>
                <a href="/products" class="hidden text-sm font-medium text-indigo-600 hover:text-indigo-500 md:block">Shop the collection<span aria-hidden="true"> &rarr;</span></a>
            </div>

            <div class="mt-6 grid grid-cols-2 gap-x-4 gap-y-10 sm:gap-x-6 md:grid-cols-4 md:gap-y-0 lg:gap-x-8">
                @if($featuredProducts->count() > 0)
                    @foreach($featuredProducts as $product)
                        <div class="group relative">
                            <div class="w-full h-56 bg-gray-200 rounded-md overflow-hidden group-hover:opacity-75 lg:h-72 xl:h-80 shadow-sm group-hover:shadow-md transition">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-center object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-400">
                                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    </div>
                                @endif
                                <div class="absolute top-2 right-2">
                                    <button class="p-1.5 bg-white shadow rounded-full text-gray-400 hover:text-red-500 transition focus:outline-none">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                                    </button>
                                </div>
                            </div>
                            <h3 class="mt-4 text-sm text-gray-700 font-medium">
                                <a href="/products/{{ $product->slug }}" wire:navigate>
                                    <span class="absolute inset-0"></span>
                                    {{ $product->name }}
                                </a>
                            </h3>
                            <p class="mt-1 text-sm text-gray-500">{{ $product->category->name ?? 'Uncategorized' }}</p>
                            <p class="mt-1 text-sm font-bold text-gray-900">${{ number_format($product->price, 2) }}</p>
                        </div>
                    @endforeach
                @else
                    <div class="col-span-full py-10 text-center bg-gray-50 rounded-lg border border-gray-100 shadow-inner">
                        <p class="text-gray-500">No featured products available at the moment.</p>
                    </div>
                @endif
            </div>

            <div class="mt-8 text-sm md:hidden">
                <a href="/products" class="font-medium text-indigo-600 hover:text-indigo-500">Shop the collection<span aria-hidden="true"> &rarr;</span></a>
            </div>
        </div>
    </div>
</div>
