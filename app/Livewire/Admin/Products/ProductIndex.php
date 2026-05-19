<?php

namespace App\Livewire\Admin\Products;

use App\Models\Product;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class ProductIndex extends Component
{
    use WithPagination;

    public string $search = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function deleteProduct(int $id): void
    {
        Product::findOrFail($id)->delete();
    }

    public function render()
    {
        $products = Product::with('category')
            ->when($this->search, fn ($q) => $q->where('name', 'ilike', "%{$this->search}%")->orWhere('brand', 'ilike', "%{$this->search}%"))
            ->latest()
            ->paginate(15);

        return view('livewire.admin.products.product-index', ['products' => $products])->title('Kelola Produk');
    }
}
