<div class="bg-gray-50 min-h-screen py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumbs -->
        <nav class="flex text-sm text-gray-500 mb-8">
            <a href="/" wire:navigate class="hover:text-indigo-600 transition">Home</a>
            <span class="mx-2">/</span>
            <span class="text-gray-900 font-medium">My Orders</span>
        </nav>

        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight mb-8">Order History</h1>

        @if (session()->has('success'))
            <div class="mb-8 p-4 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-lg shadow-sm flex items-center">
                <svg class="w-5 h-5 mr-3 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        @endif

        <div class="space-y-8">
            @if($orders->count() > 0)
                @foreach($orders as $order)
                    <div class="bg-white shadow-sm border border-gray-100 rounded-xl overflow-hidden hover:shadow-md transition">
                        
                        <!-- Order Header -->
                        <div class="bg-gray-50 border-b border-gray-100 px-6 py-4 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
                            <div class="flex flex-wrap gap-x-8 gap-y-2">
                                <div>
                                    <p class="text-xs text-gray-500 uppercase font-medium tracking-wide">Order placed</p>
                                    <p class="mt-1 text-sm font-semibold text-gray-900">{{ $order->created_at->format('M d, Y') }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 uppercase font-medium tracking-wide">Total</p>
                                    <p class="mt-1 text-sm font-semibold text-gray-900">${{ number_format($order->grand_total, 2) }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 uppercase font-medium tracking-wide">Order #</p>
                                    <p class="mt-1 text-sm font-semibold text-gray-900">{{ $order->id }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 uppercase font-medium tracking-wide">Status</p>
                                    @php
                                        $statusClass = match($order->status) {
                                            'new' => 'bg-blue-50 text-blue-700',
                                            'processing' => 'bg-amber-50 text-amber-700',
                                            'shipped' => 'bg-indigo-50 text-indigo-700',
                                            'delivered' => 'bg-green-50 text-green-700',
                                            'cancelled' => 'bg-red-50 text-red-700',
                                            default => 'bg-gray-50 text-gray-700'
                                        };
                                    @endphp
                                    <div class="mt-1 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold capitalize {{ $statusClass }}">
                                        {{ $order->status }}
                                    </div>
                                </div>
                            </div>
                            <!-- Future link to view invoice / track -->
                            <div class="flex-shrink-0">
                                <a href="#" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition">
                                    View Invoice
                                </a>
                            </div>
                        </div>

                        <!-- Order Items -->
                        <div class="px-6 py-4">
                            <h4 class="sr-only">Items</h4>
                            <ul role="list" class="divide-y divide-gray-100">
                                @foreach($order->items as $item)
                                    <li class="py-4 flex">
                                        <div class="h-20 w-20 flex-shrink-0 overflow-hidden rounded-md border border-gray-200">
                                            @if(isset($item->product->image))
                                                <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="h-full w-full object-cover object-center">
                                            @else
                                                <div class="h-full w-full bg-gray-100 flex items-center justify-center">
                                                    <svg class="h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                </div>
                                            @endif
                                        </div>

                                        <div class="ml-4 flex-1 flex flex-col justify-center">
                                            <div class="flex justify-between items-start">
                                                <div>
                                                    <h4 class="text-sm font-bold text-gray-900">
                                                        <a href="/products/{{ $item->product->slug ?? '#' }}" wire:navigate class="hover:text-indigo-600 transition">{{ $item->product->name ?? 'Product Unavailable' }}</a>
                                                    </h4>
                                                    <p class="mt-1 text-sm text-gray-500">Qty: {{ $item->quantity }}</p>
                                                </div>
                                                <p class="text-sm font-bold text-gray-900">${{ number_format($item->total_amount, 2) }}</p>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endforeach
                
                <!-- Pagination -->
                <div class="mt-8">
                    {{ $orders->links() }}
                </div>

            @else
                <!-- Empty State -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
                    <svg class="mx-auto h-16 w-16 text-gray-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    <h2 class="text-xl font-bold text-gray-900 mb-2">No orders found</h2>
                    <p class="text-gray-500 mb-8 max-w-sm mx-auto">You haven't placed any orders yet. Start exploring our collection!</p>
                    <a href="/products" wire:navigate class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition">
                        Shop Now
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
