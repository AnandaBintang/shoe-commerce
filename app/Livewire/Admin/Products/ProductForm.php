<?php

namespace App\Livewire\Admin\Products;

use App\Models\Category;
use App\Models\Product;
use App\Services\GeminiService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class ProductForm extends Component
{
    public ?int $productId = null;
    public string $product_code = '';
    public string $name = '';
    public int $category_id = 0;
    public string $brand = '';
    public int $price = 0;
    public string $gender = 'Unisex';
    public string $upper_material = '';
    public string $sole_material = '';
    public int $weight_gram = 0;
    public string $cushioning_level = '';
    public string $color_options = '';
    public string $size_range = '';
    public bool $waterproof = false;
    public string $description = '';

    public function mount(?int $productId = null): void
    {
        if ($productId) {
            $product = Product::findOrFail($productId);
            $this->productId = $product->id;
            $this->product_code = $product->product_code;
            $this->name = $product->name;
            $this->category_id = $product->category_id;
            $this->brand = $product->brand;
            $this->price = $product->price;
            $this->gender = $product->gender;
            $this->upper_material = $product->upper_material ?? '';
            $this->sole_material = $product->sole_material ?? '';
            $this->weight_gram = $product->weight_gram ?? 0;
            $this->cushioning_level = $product->cushioning_level ?? '';
            $this->color_options = $product->color_options ?? '';
            $this->size_range = $product->size_range ?? '';
            $this->waterproof = $product->waterproof;
            $this->description = $product->description ?? '';
        }
    }

    public function save(): void
    {
        $this->validate([
            'product_code' => 'required|string',
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'brand' => 'required|string',
            'price' => 'required|integer|min:0',
        ]);

        $data = [
            'product_code' => $this->product_code,
            'name' => $this->name,
            'slug' => Str::slug($this->name) . '-' . strtolower($this->product_code),
            'category_id' => $this->category_id,
            'brand' => $this->brand,
            'price' => $this->price,
            'gender' => $this->gender,
            'upper_material' => $this->upper_material ?: null,
            'sole_material' => $this->sole_material ?: null,
            'weight_gram' => $this->weight_gram ?: null,
            'cushioning_level' => $this->cushioning_level ?: null,
            'color_options' => $this->color_options ?: null,
            'size_range' => $this->size_range ?: null,
            'waterproof' => $this->waterproof,
            'description' => $this->description ?: null,
            'image' => 'products/default.webp',
        ];

        if ($this->productId) {
            Product::findOrFail($this->productId)->update($data);
            session()->flash('success', 'Produk berhasil diperbarui.');
        } else {
            Product::create($data);
            session()->flash('success', 'Produk berhasil dibuat.');
        }

        $this->redirect(route('admin.products.index'));
    }

    public function render()
    {
        return view('livewire.admin.products.product-form', [
            'categories' => Category::orderBy('name')->get(),
            'isEditing' => (bool) $this->productId,
        ])->title($this->productId ? 'Edit Produk' : 'Tambah Produk');
    }
}
