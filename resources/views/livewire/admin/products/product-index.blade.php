<div>
    <x-slot name="title">Kelola Produk</x-slot>
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">Kelola Produk</h1>
            <a href="{{ route('admin.products.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium">+ Tambah Produk</a>
        </div>

        <div class="bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700">
            <div class="p-4 border-b border-zinc-200 dark:border-zinc-700">
                <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari produk..." class="w-full md:w-80 rounded-lg border border-zinc-300 dark:border-zinc-600 bg-transparent px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="border-b border-zinc-200 dark:border-zinc-700">
                        <tr>
                            <th class="text-left p-4 font-medium text-zinc-500">Produk</th>
                            <th class="text-left p-4 font-medium text-zinc-500">Kategori</th>
                            <th class="text-left p-4 font-medium text-zinc-500">Merek</th>
                            <th class="text-left p-4 font-medium text-zinc-500">Harga</th>
                            <th class="text-left p-4 font-medium text-zinc-500">Embedding</th>
                            <th class="text-right p-4 font-medium text-zinc-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                        @foreach($products as $product)
                            <tr wire:key="product-{{ $product->id }}">
                                <td class="p-4">
                                    <div class="flex items-center gap-3">
                                        <img src="/images/{{ $product->image }}" class="w-10 h-10 rounded-lg object-cover bg-zinc-100 dark:bg-zinc-700">
                                        <div>
                                            <p class="font-medium">{{ $product->name }}</p>
                                            <p class="text-xs text-zinc-500">{{ $product->product_code }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4 text-zinc-600 dark:text-zinc-400">{{ $product->category?->name }}</td>
                                <td class="p-4 text-zinc-600 dark:text-zinc-400">{{ $product->brand }}</td>
                                <td class="p-4 font-medium">{{ $product->formatted_price }}</td>
                                <td class="p-4">
                                    @if($product->embedding)
                                        <span class="text-green-500 text-xs">✓ Ada</span>
                                    @else
                                        <span class="text-red-500 text-xs">✗ Belum</span>
                                    @endif
                                </td>
                                <td class="p-4 text-right space-x-2">
                                    <a href="{{ route('admin.products.edit', $product->id) }}" class="text-indigo-600 hover:text-indigo-500 text-xs">Edit</a>
                                    <button wire:click="deleteProduct({{ $product->id }})" wire:confirm="Hapus produk ini?" class="text-red-600 hover:text-red-500 text-xs">Hapus</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-4">{{ $products->links() }}</div>
        </div>
    </div>
</div>
