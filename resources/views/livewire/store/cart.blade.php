<div>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="text-3xl font-bold mb-8">Keranjang <span class="gradient-text">Belanja</span></h1>

        @if($items->isEmpty())
            <div class="glass rounded-2xl p-12 text-center">
                <svg class="w-16 h-16 text-slate-500 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                <h3 class="text-lg font-semibold mb-2">Keranjang Kosong</h3>
                <p class="text-slate-400 text-sm mb-6">Belum ada produk di keranjang Anda.</p>
                <a href="/produk" class="btn-primary text-white px-6 py-2.5 rounded-xl text-sm font-semibold">Jelajahi Produk</a>
            </div>
        @else
            <div class="space-y-4 mb-8">
                @foreach($items as $item)
                    <div class="glass rounded-2xl p-4 flex items-center gap-4" wire:key="cart-item-{{ $item->id }}">
                        <img src="/images/{{ $item->product->image }}" alt="{{ $item->product->name }}" class="w-20 h-20 rounded-xl object-cover bg-white/5">
                        <div class="flex-1 min-w-0">
                            <a href="/produk/{{ $item->product->slug }}" class="font-semibold text-sm hover:text-indigo-400 transition-colors line-clamp-1">{{ $item->product->name }}</a>
                            <p class="text-xs text-slate-400 mt-0.5">{{ $item->product->brand }} · Ukuran {{ $item->size }}</p>
                            <p class="text-amber-400 font-bold text-sm mt-1">{{ $item->product->formatted_price }}</p>
                        </div>
                        <div class="flex items-center glass rounded-lg overflow-hidden">
                            <button wire:click="updateQuantity({{ $item->id }}, {{ $item->quantity - 1 }})" class="px-3 py-2 hover:bg-white/10 text-sm">−</button>
                            <span class="px-3 py-2 text-sm font-medium">{{ $item->quantity }}</span>
                            <button wire:click="updateQuantity({{ $item->id }}, {{ $item->quantity + 1 }})" class="px-3 py-2 hover:bg-white/10 text-sm">+</button>
                        </div>
                        <p class="font-bold text-sm min-w-[100px] text-right">Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</p>
                        <button wire:click="removeItem({{ $item->id }})" class="text-red-400 hover:text-red-300 p-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>
                @endforeach
            </div>

            <!-- Summary -->
            <div class="glass rounded-2xl p-6">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-slate-400">Total ({{ $items->sum('quantity') }} item)</span>
                    <span class="text-2xl font-bold text-amber-400">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
                <a href="/checkout" class="block w-full btn-primary text-white py-3 rounded-xl font-semibold text-center">Lanjut ke Checkout</a>
            </div>
        @endif
    </div>
</div>
