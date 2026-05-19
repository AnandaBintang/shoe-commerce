<div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if(session('success'))
            <div class="mb-6 p-4 rounded-xl bg-green-500/10 border border-green-500/20 text-green-400 text-sm">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/20 text-red-400 text-sm">{{ session('error') }}</div>
        @endif

        <div class="grid lg:grid-cols-2 gap-12">
            <!-- Image -->
            <div class="glass rounded-3xl overflow-hidden aspect-square">
                <img src="/images/{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
            </div>

            <!-- Details -->
            <div class="space-y-6">
                <div>
                    <a href="/produk?kategori={{ $product->category?->slug }}" class="text-indigo-400 text-sm font-medium hover:text-indigo-300">{{ $product->category?->name }}</a>
                    <h1 class="text-3xl font-bold mt-2">{{ $product->name }}</h1>
                    <p class="text-slate-400 mt-1">{{ $product->brand }} · {{ $product->gender }}</p>
                </div>

                <p class="text-3xl font-bold text-amber-400">{{ $product->formatted_price }}</p>

                <!-- Specs -->
                <div class="glass rounded-2xl p-5 space-y-3">
                    <h3 class="font-semibold text-sm text-slate-300">Spesifikasi</h3>
                    <div class="grid grid-cols-2 gap-3 text-sm">
                        @if($product->upper_material)
                            <div><span class="text-slate-400">Material Atas:</span> <span class="text-white">{{ $product->upper_material }}</span></div>
                        @endif
                        @if($product->sole_material)
                            <div><span class="text-slate-400">Material Sol:</span> <span class="text-white">{{ $product->sole_material }}</span></div>
                        @endif
                        @if($product->weight_gram)
                            <div><span class="text-slate-400">Berat:</span> <span class="text-white">{{ $product->weight_gram }}g</span></div>
                        @endif
                        @if($product->cushioning_level)
                            <div><span class="text-slate-400">Bantalan:</span> <span class="text-white">{{ $product->cushioning_level }}</span></div>
                        @endif
                        @if($product->color_options)
                            <div><span class="text-slate-400">Warna:</span> <span class="text-white">{{ $product->color_options }}</span></div>
                        @endif
                        <div><span class="text-slate-400">Waterproof:</span> <span class="text-white">{{ $product->waterproof ? 'Ya' : 'Tidak' }}</span></div>
                    </div>
                </div>

                <!-- Size Selection -->
                @if(count($sizeOptions) > 0)
                    <div>
                        <h3 class="font-semibold text-sm text-slate-300 mb-3">Pilih Ukuran</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach($sizeOptions as $size)
                                <button wire:click="$set('selectedSize', '{{ $size }}')" class="w-12 h-12 rounded-xl text-sm font-medium transition-all {{ $selectedSize == $size ? 'bg-indigo-500 text-white ring-2 ring-indigo-400' : 'glass glass-hover' }}">
                                    {{ $size }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Quantity & Add to Cart -->
                <div class="flex items-center gap-4">
                    <div class="flex items-center glass rounded-xl overflow-hidden">
                        <button wire:click="$set('quantity', Math.max(1, {{ $quantity }} - 1))" class="px-4 py-3 hover:bg-white/10 transition-colors text-lg">−</button>
                        <span class="px-4 py-3 font-semibold min-w-[3rem] text-center">{{ $quantity }}</span>
                        <button wire:click="$set('quantity', {{ $quantity }} + 1)" class="px-4 py-3 hover:bg-white/10 transition-colors text-lg">+</button>
                    </div>
                    <button wire:click="addToCart" class="flex-1 btn-primary text-white py-3 rounded-xl font-semibold text-sm flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        Tambah ke Keranjang
                    </button>
                </div>

                <!-- Description -->
                @if($product->description)
                    <div>
                        <h3 class="font-semibold text-sm text-slate-300 mb-2">Deskripsi</h3>
                        <p class="text-sm text-slate-400 leading-relaxed">{{ $product->description }}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Related Products -->
        @if($relatedProducts->isNotEmpty())
            <div class="mt-16">
                <h2 class="text-2xl font-bold mb-6">Produk <span class="gradient-text">Terkait</span></h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    @foreach($relatedProducts as $related)
                        <a href="/produk/{{ $related->slug }}" class="product-card glass rounded-2xl overflow-hidden group">
                            <div class="aspect-square overflow-hidden bg-white/5">
                                <img src="/images/{{ $related->image }}" alt="{{ $related->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            </div>
                            <div class="p-4">
                                <h3 class="font-semibold text-sm line-clamp-2">{{ $related->name }}</h3>
                                <p class="text-amber-400 font-bold mt-2 text-sm">{{ $related->formatted_price }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
