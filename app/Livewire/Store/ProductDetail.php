<?php

namespace App\Livewire\Store;

use App\Models\Product;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.store')]
class ProductDetail extends Component
{
    public Product $product;
    public string $selectedSize = '';
    public int $quantity = 1;

    public function mount(string $slug): void
    {
        $this->product = Product::with('category')->where('slug', $slug)->firstOrFail();
    }

    public function addToCart(): void
    {
        if (! auth()->check()) {
            $this->redirect(route('login'));
            return;
        }

        if (! $this->selectedSize) {
            session()->flash('error', 'Silakan pilih ukuran terlebih dahulu.');
            return;
        }

        $user = auth()->user();
        $cart = $user->cart ?? $user->cart()->create();

        $existingItem = $cart->items()->where('product_id', $this->product->id)->where('size', $this->selectedSize)->first();

        if ($existingItem) {
            $existingItem->increment('quantity', $this->quantity);
        } else {
            $cart->items()->create([
                'product_id' => $this->product->id,
                'quantity' => $this->quantity,
                'size' => $this->selectedSize,
            ]);
        }

        session()->flash('success', 'Produk berhasil ditambahkan ke keranjang!');
        $this->dispatch('cart-updated');
    }

    public function render()
    {
        $sizes = $this->product->size_range ? explode('-', $this->product->size_range) : [];
        $sizeOptions = [];
        if (count($sizes) === 2) {
            for ($i = (int) $sizes[0]; $i <= (int) $sizes[1]; $i++) {
                $sizeOptions[] = $i;
            }
        }

        $relatedProducts = Product::where('category_id', $this->product->category_id)
            ->where('id', '!=', $this->product->id)
            ->inRandomOrder()
            ->limit(4)
            ->get();

        return view('livewire.store.product-detail', [
            'sizeOptions' => $sizeOptions,
            'relatedProducts' => $relatedProducts,
        ])->title($this->product->name);
    }
}
