<div>
    <x-slot name="title">Kelola Kategori</x-slot>
    <div class="space-y-6">
        <h1 class="text-2xl font-bold">Kelola Kategori</h1>

        <!-- Form -->
        <form wire:submit="save" class="bg-white dark:bg-zinc-800 rounded-xl p-6 border border-zinc-200 dark:border-zinc-700 flex flex-wrap gap-4 items-end">
            <div class="flex-1 min-w-[200px]">
                <label class="text-sm font-medium block mb-1">Nama Kategori</label>
                <input wire:model="name" type="text" class="w-full rounded-lg border border-zinc-300 dark:border-zinc-600 bg-transparent px-3 py-2 text-sm" placeholder="e.g. Running">
            </div>
            <div class="flex-1 min-w-[200px]">
                <label class="text-sm font-medium block mb-1">Deskripsi</label>
                <input wire:model="description" type="text" class="w-full rounded-lg border border-zinc-300 dark:border-zinc-600 bg-transparent px-3 py-2 text-sm" placeholder="Opsional">
            </div>
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium">{{ $editingId ? 'Perbarui' : 'Tambah' }}</button>
            @if($editingId)
                <button type="button" wire:click="$set('editingId', null)" class="px-4 py-2 rounded-lg text-sm border border-zinc-300 dark:border-zinc-600">Batal</button>
            @endif
        </form>

        <!-- Table -->
        <div class="bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="border-b border-zinc-200 dark:border-zinc-700">
                    <tr>
                        <th class="text-left p-4 font-medium text-zinc-500">Nama</th>
                        <th class="text-left p-4 font-medium text-zinc-500">Slug</th>
                        <th class="text-left p-4 font-medium text-zinc-500">Produk</th>
                        <th class="text-right p-4 font-medium text-zinc-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                    @foreach($categories as $cat)
                        <tr>
                            <td class="p-4 font-medium">{{ $cat->name }}</td>
                            <td class="p-4 text-zinc-500">{{ $cat->slug }}</td>
                            <td class="p-4">{{ $cat->products_count }}</td>
                            <td class="p-4 text-right space-x-2">
                                <button wire:click="edit({{ $cat->id }})" class="text-indigo-600 text-xs">Edit</button>
                                <button wire:click="delete({{ $cat->id }})" wire:confirm="Hapus kategori?" class="text-red-600 text-xs">Hapus</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
