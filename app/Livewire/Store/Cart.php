<?php

namespace App\Livewire\Store;

use App\Models\Cart as CartModel;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.store')]
class Cart extends Component
{
    public function updateQuantity(int $itemId, int $quantity): void
    {
        $cart = auth()->user()->cart;
        if (! $cart) return;

        $item = $cart->items()->find($itemId);
        if (! $item) return;

        if ($quantity <= 0) {
            $item->delete();
        } else {
            $item->update(['quantity' => $quantity]);
        }
    }

    public function removeItem(int $itemId): void
    {
        $cart = auth()->user()->cart;
        $cart?->items()->where('id', $itemId)->delete();
    }

    public function render()
    {
        $cart = auth()->user()->cart;
        $items = $cart ? $cart->items()->with('product.category')->get() : collect();
        $total = $items->sum(fn ($item) => $item->product->price * $item->quantity);

        return view('livewire.store.cart', [
            'items' => $items,
            'total' => $total,
        ])->title('Keranjang');
    }
}
