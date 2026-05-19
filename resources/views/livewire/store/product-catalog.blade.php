<div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
            <div>
                <h1 class="text-3xl font-bold">Katalog <span class="gradient-text">Sepatu</span></h1>
                <p class="text-slate-400 mt-1">{{ $products->total() }} produk ditemukan</p>
            </div>
            <!-- Search -->
            <div class="relative w-full md:w-80">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input wire:model.live.debounce.300ms="cari" type="text" placeholder="Cari sepatu..." class="w-full pl-10 pr-4 py-2.5 glass rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-transparent">
            </div>
        </div>

        <div class="grid lg:grid-cols-4 gap-8">
            <!-- Filters Sidebar -->
            <div class="lg:col-span-1">
                <div class="glass rounded-2xl p-5 space-y-6 sticky top-20">
                    <div class="flex items-center justify-between">
                        <h3 class="font-semibold">Filter</h3>
                        <button wire:click="resetFilters" class="text-xs text-indigo-400 hover:text-indigo-300">Reset</button>
                    </div>

                    <!-- Category -->
                    <div>
                        <label class="text-sm font-medium text-slate-300 mb-2 block">Kategori</label>
                        <select wire:model.live="kategori" class="w-full glass rounded-lg px-3 py-2 text-sm bg-transparent focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->slug }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Brand -->
                    <div>
                        <label class="text-sm font-medium text-slate-300 mb-2 block">Merek</label>
                        <select wire:model.live="merek" class="w-full glass rounded-lg px-3 py-2 text-sm bg-transparent focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="">Semua Merek</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand }}">{{ $brand }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Gender -->
                    <div>
                        <label class="text-sm font-medium text-slate-300 mb-2 block">Gender</label>
                        <select wire:model.live="gender" class="w-full glass rounded-lg px-3 py-2 text-sm bg-transparent focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="">Semua</option>
                            <option value="Men">Pria</option>
                            <option value="Women">Wanita</option>
                            <option value="Unisex">Unisex</option>
                        </select>
                    </div>

                    <!-- Sort -->
                    <div>
                        <label class="text-sm font-medium text-slate-300 mb-2 block">Urutkan</label>
                        <select wire:model.live="sort" class="w-full glass rounded-lg px-3 py-2 text-sm bg-transparent focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="terbaru">Terbaru</option>
                            <option value="harga_asc">Harga Terendah</option>
                            <option value="harga_desc">Harga Tertinggi</option>
                            <option value="nama">Nama A-Z</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Product Grid -->
            <div class="lg:col-span-3">
                @if($products->isEmpty())
                    <div class="glass rounded-2xl p-12 text-center">
                        <svg class="w-16 h-16 text-slate-500 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <h3 class="text-lg font-semibold mb-2">Produk tidak ditemukan</h3>
                        <p class="text-slate-400 text-sm">Coba ubah filter atau kata kunci pencarian Anda.</p>
                    </div>
                @else
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4 md:gap-6">
                        @foreach($products as $product)
                            <a href="/produk/{{ $product->slug }}" class="product-card glass rounded-2xl overflow-hidden group" wire:key="product-{{ $product->id }}">
                                <div class="aspect-square overflow-hidden bg-white/5 relative">
                                    <img src="/images/{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">
                                    @if($product->waterproof)
                                        <span class="absolute top-2 right-2 bg-blue-500/80 text-white text-xs px-2 py-0.5 rounded-full">Waterproof</span>
                                    @endif
                                </div>
                                <div class="p-4">
                                    <span class="text-xs text-indigo-400 font-medium">{{ $product->category?->name }}</span>
                                    <h3 class="font-semibold text-sm mt-1 line-clamp-2">{{ $product->name }}</h3>
                                    <p class="text-xs text-slate-400 mt-1">{{ $product->brand }} · {{ $product->gender }}</p>
                                    <p class="text-amber-400 font-bold mt-2">{{ $product->formatted_price }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>

                    <div class="mt-8">
                        {{ $products->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
