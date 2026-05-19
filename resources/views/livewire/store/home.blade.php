<x-layouts.store title="Beranda">
    <!-- Hero Section -->
    <section class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-indigo-900/50 via-purple-900/30 to-amber-900/20"></div>
        <div class="absolute inset-0" style="background: radial-gradient(circle at 30% 50%, rgba(99,102,241,0.15) 0%, transparent 50%), radial-gradient(circle at 70% 50%, rgba(245,158,11,0.1) 0%, transparent 50%);"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 md:py-32">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <div class="inline-flex items-center px-3 py-1 rounded-full glass text-xs text-indigo-300 mb-6">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        Didukung AI Pintar
                    </div>
                    <h1 class="text-4xl md:text-6xl font-bold leading-tight mb-6">
                        Temukan Sepatu
                        <span class="gradient-text">Sempurna</span>
                        dengan AI
                    </h1>
                    <p class="text-lg text-slate-400 mb-8 max-w-lg">
                        Tanya asisten AI kami dalam bahasa sehari-hari. Cukup katakan apa yang Anda butuhkan, dan kami akan menemukan sepatu terbaik untuk Anda.
                    </p>
                    <div class="flex flex-wrap gap-4">
                        <a href="/produk" class="btn-primary text-white px-8 py-3 rounded-xl font-semibold text-sm inline-flex items-center gap-2">
                            Jelajahi Produk
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                        <button onclick="document.querySelector('[data-chatbot-toggle]')?.click()" class="glass glass-hover text-white px-8 py-3 rounded-xl font-semibold text-sm inline-flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                            Tanya AI
                        </button>
                    </div>
                </div>
                <div class="hidden md:block relative">
                    <div class="animate-float">
                        <img src="/images/products/running_1.webp" alt="Sepatu" class="w-96 mx-auto drop-shadow-2xl rounded-2xl">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold mb-3">Kategori <span class="gradient-text">Unggulan</span></h2>
            <p class="text-slate-400">Temukan sepatu berdasarkan kebutuhan Anda</p>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            @php $categories = \App\Models\Category::withCount('products')->get(); @endphp
            @foreach($categories as $category)
                <a href="/produk?kategori={{ $category->slug }}" class="glass glass-hover rounded-2xl p-4 text-center group">
                    <div class="w-16 h-16 mx-auto mb-3 rounded-xl overflow-hidden bg-white/5">
                        <img src="/images/{{ $category->image }}" alt="{{ $category->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                    </div>
                    <h3 class="font-semibold text-sm mb-1">{{ $category->name }}</h3>
                    <p class="text-xs text-slate-400">{{ $category->products_count }} produk</p>
                </a>
            @endforeach
        </div>
    </section>

    <!-- Trending Products -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-3xl font-bold">Produk <span class="gradient-text">Terlaris</span></h2>
                <p class="text-slate-400 mt-1">Pilihan terbaik dari pelanggan kami</p>
            </div>
            <a href="/produk" class="text-indigo-400 hover:text-indigo-300 text-sm font-medium flex items-center gap-1">
                Lihat Semua
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @php $products = \App\Models\Product::with('category')->inRandomOrder()->limit(8)->get(); @endphp
            @foreach($products as $product)
                <a href="/produk/{{ $product->slug }}" class="product-card glass rounded-2xl overflow-hidden group">
                    <div class="aspect-square overflow-hidden bg-white/5">
                        <img src="/images/{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="p-4">
                        <span class="text-xs text-indigo-400 font-medium">{{ $product->category?->name }}</span>
                        <h3 class="font-semibold text-sm mt-1 line-clamp-2">{{ $product->name }}</h3>
                        <p class="text-xs text-slate-400 mt-1">{{ $product->brand }}</p>
                        <p class="text-amber-400 font-bold mt-2">{{ $product->formatted_price }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <!-- AI CTA -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="glass rounded-3xl p-8 md:p-12 relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-r from-indigo-600/20 to-purple-600/20"></div>
            <div class="relative text-center max-w-2xl mx-auto">
                <div class="w-16 h-16 mx-auto mb-6 rounded-2xl bg-gradient-to-br from-indigo-500 to-amber-500 flex items-center justify-center">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                </div>
                <h2 class="text-3xl font-bold mb-4">Butuh Bantuan Memilih?</h2>
                <p class="text-slate-400 mb-8">Tanya asisten AI kami! Cukup jelaskan kebutuhan Anda dengan kata-kata sendiri, misalnya: <em class="text-indigo-300">"Saya cari sepatu running hitam di bawah 1 juta"</em></p>
                <button onclick="document.querySelector('[data-chatbot-toggle]')?.click()" class="btn-primary text-white px-8 py-3 rounded-xl font-semibold inline-flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    Mulai Chat dengan AI
                </button>
            </div>
        </div>
    </section>
</x-layouts.store>
