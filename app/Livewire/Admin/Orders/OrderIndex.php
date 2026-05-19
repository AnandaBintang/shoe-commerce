<?php

namespace App\Livewire\Admin\Orders;

use App\Models\Order;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class OrderIndex extends Component
{
    use WithPagination;

    public string $statusFilter = '';

    public function updateStatus(int $orderId, string $status): void
    {
        Order::findOrFail($orderId)->update(['status' => $status]);
    }

    public function render()
    {
        $orders = Order::with('user', 'items.product')
            ->when($this->statusFilter, fn ($q) => $q->where('status', $this->statusFilter))
            ->latest()
            ->paginate(15);

        return view('livewire.admin.orders.order-index', ['orders' => $orders])->title('Kelola Pesanan');
    }
}
