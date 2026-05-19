<?php

namespace App\Livewire\Admin\Categories;

use App\Models\Category;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class CategoryIndex extends Component
{
    public string $name = '';
    public string $description = '';
    public ?int $editingId = null;

    public function save(): void
    {
        $this->validate(['name' => 'required|string|max:255']);

        if ($this->editingId) {
            Category::findOrFail($this->editingId)->update([
                'name' => $this->name,
                'slug' => Str::slug($this->name),
                'description' => $this->description ?: null,
            ]);
        } else {
            Category::create([
                'name' => $this->name,
                'slug' => Str::slug($this->name),
                'description' => $this->description ?: null,
            ]);
        }

        $this->reset(['name', 'description', 'editingId']);
    }

    public function edit(int $id): void
    {
        $cat = Category::findOrFail($id);
        $this->editingId = $cat->id;
        $this->name = $cat->name;
        $this->description = $cat->description ?? '';
    }

    public function delete(int $id): void
    {
        Category::findOrFail($id)->delete();
    }

    public function render()
    {
        return view('livewire.admin.categories.category-index', [
            'categories' => Category::withCount('products')->orderBy('name')->get(),
        ])->title('Kelola Kategori');
    }
}
