<?php

namespace App\Livewire\Store;

use App\Models\Order;
use App\Models\OrderItem;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Midtrans\Config;
use Midtrans\Snap;

#[Layout('components.layouts.store')]
class Checkout extends Component
{
    public string $shipping_name = '';
    public string $shipping_phone = '';
    public string $shipping_address = '';
    public string $notes = '';
    public ?string $snapToken = null;

    public function mount(): void
    {
        $user = auth()->user();
        $this->shipping_name = $user->name;
        $this->shipping_phone = $user->phone ?? '';
        $this->shipping_address = $user->address ?? '';
    }

    public function placeOrder(): void
    {
        $this->validate([
            'shipping_name' => 'required|string|max:255',
            'shipping_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string',
        ]);

        $user = auth()->user();
        $cart = $user->cart;

        if (! $cart || $cart->items->isEmpty()) {
            session()->flash('error', 'Keranjang Anda kosong.');
            return;
        }

        $items = $cart->items()->with('product')->get();
        $total = $items->sum(fn ($item) => $item->product->price * $item->quantity);

        $orderCode = 'ORD-' . strtoupper(uniqid());

        $order = Order::create([
            'order_code' => $orderCode,
            'user_id' => $user->id,
            'status' => 'pending',
            'total_price' => $total,
            'shipping_name' => $this->shipping_name,
            'shipping_phone' => $this->shipping_phone,
            'shipping_address' => $this->shipping_address,
            'notes' => $this->notes,
        ]);

        foreach ($items as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'size' => $item->size,
                'price' => $item->product->price,
            ]);
        }

        // Generate Midtrans Snap Token
        try {
            Config::$serverKey = config('midtrans.server_key');
            Config::$isProduction = config('midtrans.is_production');
            Config::$isSanitized = config('midtrans.is_sanitized');
            Config::$is3ds = config('midtrans.is_3ds');

            $params = [
                'transaction_details' => [
                    'order_id' => $orderCode,
                    'gross_amount' => $total,
                ],
                'customer_details' => [
                    'first_name' => $this->shipping_name,
                    'email' => $user->email,
                    'phone' => $this->shipping_phone,
                ],
            ];

            $snapToken = Snap::getSnapToken($params);
            $order->update(['snap_token' => $snapToken]);
            $this->snapToken = $snapToken;
        } catch (\Throwable $e) {
            // If Midtrans fails, still mark as pending
            $order->update(['status' => 'pending']);
        }

        // Clear cart
        $cart->items()->delete();

        $this->dispatch('order-placed', snapToken: $this->snapToken, orderCode: $orderCode);
    }

    public function render()
    {
        $cart = auth()->user()->cart;
        $items = $cart ? $cart->items()->with('product')->get() : collect();
        $total = $items->sum(fn ($item) => $item->product->price * $item->quantity);

        return view('livewire.store.checkout', [
            'items' => $items,
            'total' => $total,
        ])->title('Checkout');
    }
}
