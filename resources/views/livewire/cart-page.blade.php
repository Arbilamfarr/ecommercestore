<div class="bg-gray-50 min-h-screen py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumbs -->
        <nav class="flex text-sm text-gray-500 mb-8">
            <a href="/" wire:navigate class="hover:text-indigo-600 transition">Home</a>
            <span class="mx-2">/</span>
            <span class="text-gray-900 font-medium">Shopping Cart</span>
        </nav>

        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight mb-8">Shopping Cart</h1>

        <div class="lg:grid lg:grid-cols-12 lg:gap-x-12 lg:items-start">
            <div class="lg:col-span-8 space-y-6">
                @if(count($cart_items) > 0)
                    <div class="bg-white px-4 py-5 sm:p-6 shadow-sm sm:rounded-xl border border-gray-100">
                        <ul role="list" class="divide-y divide-gray-200">
                            @foreach($cart_items as $item)
                                <li class="flex py-6">
                                    <div class="h-24 w-24 flex-shrink-0 overflow-hidden rounded-md border border-gray-200">
                                        @if($item['image'])
                                            <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}" class="h-full w-full object-cover object-center">
                                        @else
                                            <div class="h-full w-full bg-gray-100 flex items-center justify-center">
                                                <svg class="h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="ml-4 flex flex-1 flex-col">
                                        <div>
                                            <div class="flex justify-between text-base font-medium text-gray-900">
                                                <h3 class="text-lg">
                                                    <a href="/products/{{ App\Models\Product::find($item['product_id'])->slug ?? '' }}" class="hover:text-indigo-600">{{ $item['name'] }}</a>
                                                </h3>
                                                <p class="ml-4 font-bold">${{ number_format($item['total_amount'], 2) }}</p>
                                            </div>
                                            <p class="mt-1 text-sm text-gray-500">${{ number_format($item['unit_amount'], 2) }} each</p>
                                        </div>
                                        <div class="flex flex-1 items-end justify-between text-sm">
                                            <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden bg-white shadow-sm flex-shrink-0 h-10">
                                                <button wire:click="decrementQty({{ $item['product_id'] }})" class="w-8 h-full flex items-center justify-center text-gray-500 hover:bg-gray-100 transition focus:outline-none">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                                                </button>
                                                <span class="w-10 text-center text-gray-900 font-bold font-mono">{{ $item['quantity'] }}</span>
                                                <button wire:click="incrementQty({{ $item['product_id'] }})" class="w-8 h-full flex items-center justify-center text-gray-500 hover:bg-gray-100 transition focus:outline-none">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                                </button>
                                            </div>

                                            <button wire:click="removeItem({{ $item['product_id'] }})" type="button" class="font-medium text-red-600 hover:text-red-500 flex items-center p-2 rounded-md hover:bg-red-50 transition">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                Remove
                                            </button>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @else
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
                        <div class="flex justify-center mb-4">
                            <div class="h-24 w-24 bg-indigo-50 rounded-full flex items-center justify-center">
                                <svg class="h-12 w-12 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            </div>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900 mb-2">Your cart is empty</h2>
                        <p class="text-gray-500 mb-8 max-w-sm mx-auto">Looks like you haven't added anything to your cart yet.</p>
                        <a href="/products" wire:navigate class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition">
                            Start Shopping
                        </a>
                    </div>
                @endif
            </div>

            <!-- Order summary -->
            @if(count($cart_items) > 0)
                <div class="lg:col-span-4 mt-8 lg:mt-0">
                    <div class="bg-white shadow-sm border border-gray-100 rounded-xl px-4 py-6 sm:p-6 lg:p-8 sticky top-28">
                        <h2 class="text-lg font-medium text-gray-900 mb-6 border-b border-gray-100 pb-4">Order Summary</h2>

                        <div class="flow-root">
                            <dl class="-my-4 text-sm divide-y divide-gray-100">
                                <div class="py-4 flex items-center justify-between">
                                    <dt class="text-gray-600">Subtotal</dt>
                                    <dd class="font-medium text-gray-900">${{ number_format($grand_total, 2) }}</dd>
                                </div>
                                <div class="py-4 flex items-center justify-between">
                                    <dt class="text-gray-600">Shipping estimate</dt>
                                    <dd class="font-medium text-gray-900">Calculated at checkout</dd>
                                </div>
                                <div class="py-4 flex items-center justify-between">
                                    <dt class="text-base font-bold text-gray-900">Order total</dt>
                                    <dd class="text-2xl font-black text-gray-900">${{ number_format($grand_total, 2) }}</dd>
                                </div>
                            </dl>
                        </div>

                        <div class="mt-8">
                            <a href="/checkout" wire:navigate class="w-full flex items-center justify-center px-4 py-3 border border-transparent shadow-md rounded-lg text-base font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition transform hover:-translate-y-0.5">
                                Proceed to Checkout
                                <svg class="ml-2 -mr-1 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </a>
                        </div>
                        
                        <div class="mt-6 text-center text-sm text-gray-500">
                            <p>
                                or <a href="/products" wire:navigate class="text-indigo-600 font-medium hover:text-indigo-500 transition">Continue Shopping<span aria-hidden="true"> &rarr;</span></a>
                            </p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
