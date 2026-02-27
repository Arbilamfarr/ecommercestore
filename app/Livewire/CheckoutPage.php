<?php

namespace App\Livewire;

use Livewire\Component;
use App\Helpers\CartManagement;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class CheckoutPage extends Component
{
    public $cart_items = [];
    public $grand_total = 0;

    public $first_name;
    public $last_name;
    public $email;
    public $phone;
    public $address;
    public $city;
    public $state;
    public $zip_code;
    public $payment_method = 'cod';
    public $notes;

    public function mount()
    {
        $this->cart_items = CartManagement::getCartItemsFromCookie();
        $this->grand_total = CartManagement::calculateGrandTotal($this->cart_items);

        if (count($this->cart_items) == 0) {
            return redirect()->route('products');
        }

        if (auth()->check()) {
            $names = explode(' ', auth()->user()->name);
            $this->first_name = $names[0];
            $this->last_name = $names[1] ?? '';
            $this->email = auth()->user()->email;
        }
    }

    public function placeOrder()
    {
        $this->validate([
            'first_name' => 'required|max:255',
            'last_name' => 'required|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|max:20',
            'address' => 'required|max:255',
            'city' => 'required|max:255',
            'state' => 'required|max:255',
            'zip_code' => 'required|max:20',
            'payment_method' => 'required',
        ]);

        DB::beginTransaction();

        try {
            // Create Order
            $order = Order::create([
                'user_id' => auth()->id() ?? User::first()->id, // fallback if not authenticated but route is protected
                'grand_total' => $this->grand_total,
                'payment_method' => $this->payment_method,
                'payment_status' => 'pending',
                'status' => 'new',
                'currency' => 'usd',
                'shipping_amount' => 0,
                'shipping_method' => 'Standard',
                'notes' => $this->notes,
            ]);

            // Create Order Items
            foreach ($this->cart_items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_amount' => $item['unit_amount'],
                    'total_amount' => $item['total_amount'],
                ]);
            }

            // Create Payment for COD
            if ($this->payment_method == 'cod') {
                $order->payments()->create([
                    'amount' => $this->grand_total,
                    'payment_method' => 'Cash on Delivery',
                    'status' => 'pending',
                ]);
            }

            DB::commit();

            // Clear Cart
            CartManagement::clearCartItems();
            $this->dispatch('refresh-cart');

            // Redirect to Orders page or success page
            session()->flash('success', 'Order placed successfully! Order ID: #' . $order->id);
            return redirect()->route('my-orders');

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Something went wrong while placing your order. Please try again.');
        }
    }

    public function render()
    {
        return view('livewire.checkout-page');
    }
}
