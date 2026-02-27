<div class="bg-gray-50 min-h-screen py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumbs -->
        <nav class="flex text-sm text-gray-500 mb-8">
            <a href="/" wire:navigate class="hover:text-indigo-600 transition">Home</a>
            <span class="mx-2">/</span>
            <a href="/cart" wire:navigate class="hover:text-indigo-600 transition">Cart</a>
            <span class="mx-2">/</span>
            <span class="text-gray-900 font-medium">Checkout</span>
        </nav>

        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight mb-8">Checkout</h1>

        <form wire:submit.prevent="placeOrder">
            <div class="lg:grid lg:grid-cols-12 lg:gap-x-12 lg:items-start">
                
                <!-- Main Form -->
                <div class="lg:col-span-8 space-y-8">
                    
                    @if (session()->has('error'))
                        <div class="p-4 bg-red-50 text-red-700 border border-red-200 rounded-lg shadow-sm">
                            {{ session('error') }}
                        </div>
                    @endif

                    <!-- Contact & Shipping Info -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 sm:p-8">
                        <h2 class="text-xl font-bold text-gray-900 mb-6 border-b border-gray-100 pb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                            Shipping Information
                        </h2>
                        
                        <div class="grid grid-cols-1 gap-y-6 sm:grid-cols-2 sm:gap-x-6">
                            <div>
                                <label for="first_name" class="block text-sm font-medium text-gray-700 mb-1">First name</label>
                                <input type="text" wire:model="first_name" id="first_name" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('first_name') border-red-300 @enderror">
                                @error('first_name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="last_name" class="block text-sm font-medium text-gray-700 mb-1">Last name</label>
                                <input type="text" wire:model="last_name" id="last_name" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('last_name') border-red-300 @enderror">
                                @error('last_name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email address</label>
                                <input type="email" wire:model="email" id="email" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('email') border-red-300 @enderror">
                                @error('email') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone number</label>
                                <input type="text" wire:model="phone" id="phone" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('phone') border-red-300 @enderror">
                                @error('phone') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                                <input type="text" wire:model="address" id="address" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('address') border-red-300 @enderror">
                                @error('address') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="city" class="block text-sm font-medium text-gray-700 mb-1">City</label>
                                <input type="text" wire:model="city" id="city" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('city') border-red-300 @enderror">
                                @error('city') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="state" class="block text-sm font-medium text-gray-700 mb-1">State / Province</label>
                                <input type="text" wire:model="state" id="state" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('state') border-red-300 @enderror">
                                @error('state') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="zip_code" class="block text-sm font-medium text-gray-700 mb-1">Postal code</label>
                                <input type="text" wire:model="zip_code" id="zip_code" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('zip_code') border-red-300 @enderror">
                                @error('zip_code') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Payment Details -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 sm:p-8">
                        <h2 class="text-xl font-bold text-gray-900 mb-6 border-b border-gray-100 pb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                            Payment Method
                        </h2>
                        
                        <fieldset>
                            <legend class="sr-only">Payment method</legend>
                            <div class="space-y-4">
                                <label class="relative block cursor-pointer rounded-lg border bg-white px-6 py-4 shadow-sm focus:outline-none sm:flex sm:justify-between transition @if($payment_method == 'cod') border-indigo-600 ring-1 ring-indigo-600 @else border-gray-300 hover:border-indigo-400 @endif">
                                    <input type="radio" wire:model="payment_method" value="cod" class="sr-only" aria-labelledby="payment-method-cod-label" aria-describedby="payment-method-cod-description">
                                    <div class="flex items-center">
                                        <div class="text-sm">
                                            <p id="payment-method-cod-label" class="font-bold text-gray-900">
                                                Cash on Delivery
                                            </p>
                                            <div id="payment-method-cod-description" class="text-gray-500 mt-1">
                                                <p>Pay with cash when your order is delivered.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <svg class="h-6 w-6 text-indigo-600 @if($payment_method != 'cod') hidden @endif" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                                </label>
                                
                                <label class="relative block cursor-pointer rounded-lg border bg-gray-50 px-6 py-4 shadow-sm focus:outline-none sm:flex sm:justify-between border-gray-200 opacity-60">
                                    <input type="radio" value="stripe" disabled class="sr-only">
                                    <div class="flex items-center">
                                        <div class="text-sm">
                                            <p class="font-bold text-gray-900 flex items-center">
                                                Credit Card (Stripe) 
                                                <span class="ml-2 text-[10px] bg-gray-200 text-gray-600 px-2 py-0.5 rounded uppercase tracking-wider font-bold">Coming Soon</span>
                                            </p>
                                            <div class="text-gray-500 mt-1">
                                                <p>Pay securely with your credit card.</p>
                                            </div>
                                        </div>
                                    </div>
                                </label>
                            </div>
                            @error('payment_method') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </fieldset>

                        <div class="mt-8">
                            <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Order notes (optional)</label>
                            <textarea id="notes" wire:model="notes" rows="3" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Notes about your order, e.g. special notes for delivery."></textarea>
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="lg:col-span-4 mt-8 lg:mt-0">
                    <div class="bg-white shadow-sm border border-gray-100 rounded-xl px-4 py-6 sm:p-6 lg:p-8 sticky top-28">
                        <h2 class="text-lg font-bold text-gray-900 mb-6 border-b border-gray-100 pb-4">Order Summary</h2>

                        <div class="flow-root">
                            <ul role="list" class="-my-4 divide-y divide-gray-100 overflow-y-auto max-h-64 pr-2">
                                @foreach($cart_items as $item)
                                    <li class="flex items-center py-4">
                                        <div class="h-16 w-16 flex-shrink-0 overflow-hidden rounded border border-gray-200">
                                            @if($item['image'])
                                                <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}" class="h-full w-full object-cover object-center">
                                            @else
                                                <div class="h-full w-full bg-gray-100 flex items-center justify-center">
                                                    <svg class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="ml-4 flex-1">
                                            <h3 class="text-sm text-gray-900 font-medium truncate">{{ $item['name'] }}</h3>
                                            <p class="mt-1 text-sm text-gray-500">Qty: {{ $item['quantity'] }}</p>
                                        </div>
                                        <div class="ml-4 flex-shrink-0 text-sm font-medium text-gray-900">
                                            ${{ number_format($item['total_amount'], 2) }}
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                            
                            <dl class="mt-6 text-sm divide-y divide-gray-100 border-t border-gray-100 pt-6">
                                <div class="py-3 flex items-center justify-between">
                                    <dt class="text-gray-600">Subtotal</dt>
                                    <dd class="font-medium text-gray-900">${{ number_format($grand_total, 2) }}</dd>
                                </div>
                                <div class="py-3 flex items-center justify-between">
                                    <dt class="text-gray-600">Shipping</dt>
                                    <dd class="font-medium text-green-600">Free</dd>
                                </div>
                                <div class="py-4 flex items-center justify-between">
                                    <dt class="text-base font-bold text-gray-900">Total</dt>
                                    <dd class="text-2xl font-black text-gray-900">${{ number_format($grand_total, 2) }}</dd>
                                </div>
                            </dl>
                        </div>

                        <div class="mt-8">
                            <button type="submit" class="w-full flex items-center justify-center px-4 py-3 border border-transparent shadow-md rounded-lg text-base font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition transform hover:-translate-y-0.5" wire:loading.attr="disabled">
                                <span wire:loading.remove wire:target="placeOrder">Place Order</span>
                                <span wire:loading wire:target="placeOrder" class="flex items-center">
                                    <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    Processing...
                                </span>
                            </button>
                        </div>
                        <div class="mt-4 flex justify-center text-xs text-gray-500 flex items-center gap-1">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                            Secure Checkout
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
