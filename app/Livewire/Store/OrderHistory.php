<?php

namespace App\Livewire\Store;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.store')]
class OrderHistory extends Component
{
    public function render()
    {
        $orders = auth()->user()->orders()->with('items.product')->latest()->get();

        return view('livewire.store.order-history', [
            'orders' => $orders,
        ])->title('Riwayat Pesanan');
    }
}
