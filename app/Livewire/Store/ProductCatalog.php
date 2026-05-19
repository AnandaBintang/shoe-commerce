<?php

namespace App\Livewire\Store;

use App\Models\Category;
use App\Models\Product;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.store')]
class ProductCatalog extends Component
{
    use WithPagination;

    #[Url]
    public string $kategori = '';

    #[Url]
    public string $merek = '';

    #[Url]
    public string $gender = '';

    #[Url]
    public string $cari = '';

    #[Url]
    public string $sort = 'terbaru';

    #[Url]
    public int $min_harga = 0;

    #[Url]
    public int $max_harga = 5000000;

    public function updatedCari(): void
    {
        $this->resetPage();
    }

    public function updatedKategori(): void
    {
        $this->resetPage();
    }

    public function updatedMerek(): void
    {
        $this->resetPage();
    }

    public function updatedGender(): void
    {
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset(['kategori', 'merek', 'gender', 'cari', 'min_harga', 'max_harga', 'sort']);
        $this->resetPage();
    }

    public function render()
    {
        $query = Product::with('category');

        if ($this->cari) {
            $query->where(function ($q) {
                $q->where('name', 'ilike', "%{$this->cari}%")
                  ->orWhere('brand', 'ilike', "%{$this->cari}%")
                  ->orWhere('description', 'ilike', "%{$this->cari}%");
            });
        }

        if ($this->kategori) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $this->kategori));
        }

        if ($this->merek) {
            $query->where('brand', $this->merek);
        }

        if ($this->gender) {
            $query->where('gender', $this->gender);
        }

        if ($this->min_harga > 0) {
            $query->where('price', '>=', $this->min_harga);
        }

        if ($this->max_harga < 5000000) {
            $query->where('price', '<=', $this->max_harga);
        }

        $query->orderBy(match ($this->sort) {
            'harga_asc' => 'price',
            'harga_desc' => 'price',
            'nama' => 'name',
            default => 'created_at',
        }, match ($this->sort) {
            'harga_asc' => 'asc',
            'harga_desc' => 'desc',
            'nama' => 'asc',
            default => 'desc',
        });

        return view('livewire.store.product-catalog', [
            'products' => $query->paginate(12),
            'categories' => Category::orderBy('name')->get(),
            'brands' => Product::select('brand')->distinct()->orderBy('brand')->pluck('brand'),
        ])->title('Katalog Produk');
    }
}
