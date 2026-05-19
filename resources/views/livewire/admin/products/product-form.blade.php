<div>
    <x-slot name="title">{{ $isEditing ? 'Edit Produk' : 'Tambah Produk' }}</x-slot>
    <div class="max-w-3xl">
        <h1 class="text-2xl font-bold mb-6">{{ $isEditing ? 'Edit Produk' : 'Tambah Produk Baru' }}</h1>

        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 rounded-lg text-sm">{{ session('success') }}</div>
        @endif

        <form wire:submit="save" class="space-y-6 bg-white dark:bg-zinc-800 rounded-xl p-6 border border-zinc-200 dark:border-zinc-700">
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="text-sm font-medium block mb-1">Kode Produk</label>
                    <input wire:model="product_code" type="text" class="w-full rounded-lg border border-zinc-300 dark:border-zinc-600 bg-transparent px-3 py-2 text-sm">
                    @error('product_code') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="text-sm font-medium block mb-1">Nama</label>
                    <input wire:model="name" type="text" class="w-full rounded-lg border border-zinc-300 dark:border-zinc-600 bg-transparent px-3 py-2 text-sm">
                    @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="text-sm font-medium block mb-1">Kategori</label>
                    <select wire:model="category_id" class="w-full rounded-lg border border-zinc-300 dark:border-zinc-600 bg-transparent px-3 py-2 text-sm">
                        <option value="0">Pilih Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-sm font-medium block mb-1">Merek</label>
                    <input wire:model="brand" type="text" class="w-full rounded-lg border border-zinc-300 dark:border-zinc-600 bg-transparent px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="text-sm font-medium block mb-1">Harga (Rp)</label>
                    <input wire:model="price" type="number" class="w-full rounded-lg border border-zinc-300 dark:border-zinc-600 bg-transparent px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="text-sm font-medium block mb-1">Gender</label>
                    <select wire:model="gender" class="w-full rounded-lg border border-zinc-300 dark:border-zinc-600 bg-transparent px-3 py-2 text-sm">
                        <option value="Men">Pria</option>
                        <option value="Women">Wanita</option>
                        <option value="Unisex">Unisex</option>
                    </select>
                </div>
                <div>
                    <label class="text-sm font-medium block mb-1">Material Atas</label>
                    <input wire:model="upper_material" type="text" class="w-full rounded-lg border border-zinc-300 dark:border-zinc-600 bg-transparent px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="text-sm font-medium block mb-1">Material Sol</label>
                    <input wire:model="sole_material" type="text" class="w-full rounded-lg border border-zinc-300 dark:border-zinc-600 bg-transparent px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="text-sm font-medium block mb-1">Berat (gram)</label>
                    <input wire:model="weight_gram" type="number" class="w-full rounded-lg border border-zinc-300 dark:border-zinc-600 bg-transparent px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="text-sm font-medium block mb-1">Level Bantalan</label>
                    <input wire:model="cushioning_level" type="text" class="w-full rounded-lg border border-zinc-300 dark:border-zinc-600 bg-transparent px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="text-sm font-medium block mb-1">Warna</label>
                    <input wire:model="color_options" type="text" class="w-full rounded-lg border border-zinc-300 dark:border-zinc-600 bg-transparent px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="text-sm font-medium block mb-1">Ukuran (range, e.g. 39-45)</label>
                    <input wire:model="size_range" type="text" class="w-full rounded-lg border border-zinc-300 dark:border-zinc-600 bg-transparent px-3 py-2 text-sm">
                </div>
            </div>
            <div class="flex items-center gap-2">
                <input wire:model="waterproof" type="checkbox" id="waterproof" class="rounded">
                <label for="waterproof" class="text-sm">Waterproof</label>
            </div>
            <div>
                <label class="text-sm font-medium block mb-1">Deskripsi</label>
                <textarea wire:model="description" rows="3" class="w-full rounded-lg border border-zinc-300 dark:border-zinc-600 bg-transparent px-3 py-2 text-sm"></textarea>
            </div>
            <div class="flex gap-3">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg text-sm font-medium">{{ $isEditing ? 'Perbarui' : 'Simpan' }}</button>
                <a href="{{ route('admin.products.index') }}" class="px-6 py-2 rounded-lg text-sm border border-zinc-300 dark:border-zinc-600 hover:bg-zinc-100 dark:hover:bg-zinc-700">Batal</a>
            </div>
        </form>
    </div>
</div>
