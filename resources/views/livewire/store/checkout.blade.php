<div>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="text-3xl font-bold mb-8">Checkout</h1>
        @if(session('error'))
            <div class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/20 text-red-400 text-sm">{{ session('error') }}</div>
        @endif
        @if($items->isEmpty())
            <div class="glass rounded-2xl p-12 text-center">
                <h3 class="text-lg font-semibold mb-2">Keranjang Kosong</h3>
                <a href="/produk" class="btn-primary text-white px-6 py-2.5 rounded-xl text-sm font-semibold inline-block mt-4">Jelajahi Produk</a>
            </div>
        @else
            <div class="grid lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-6">
                    <div class="glass rounded-2xl p-6">
                        <h3 class="font-semibold mb-4">Alamat Pengiriman</h3>
                        <div class="space-y-4">
                            <div>
                                <label class="text-sm text-slate-300 mb-1 block">Nama Penerima</label>
                                <input wire:model="shipping_name" type="text" class="w-full glass rounded-lg px-4 py-2.5 text-sm bg-transparent focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                @error('shipping_name') <span class="text-red-400 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="text-sm text-slate-300 mb-1 block">No. Telepon</label>
                                <input wire:model="shipping_phone" type="text" class="w-full glass rounded-lg px-4 py-2.5 text-sm bg-transparent focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                @error('shipping_phone') <span class="text-red-400 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="text-sm text-slate-300 mb-1 block">Alamat Lengkap</label>
                                <textarea wire:model="shipping_address" rows="3" class="w-full glass rounded-lg px-4 py-2.5 text-sm bg-transparent focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
                                @error('shipping_address') <span class="text-red-400 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="text-sm text-slate-300 mb-1 block">Catatan (opsional)</label>
                                <textarea wire:model="notes" rows="2" class="w-full glass rounded-lg px-4 py-2.5 text-sm bg-transparent focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="glass rounded-2xl p-6 sticky top-20">
                        <h3 class="font-semibold mb-4">Ringkasan Pesanan</h3>
                        <div class="space-y-3 mb-4">
                            @foreach($items as $item)
                                <div class="flex justify-between text-sm">
                                    <span class="text-slate-400 truncate max-w-[200px]">{{ $item->product->name }} x{{ $item->quantity }}</span>
                                    <span>Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                        </div>
                        <hr class="border-white/10 my-4">
                        <div class="flex justify-between font-bold">
                            <span>Total</span>
                            <span class="text-amber-400">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <button wire:click="placeOrder" wire:loading.attr="disabled" class="w-full btn-primary text-white py-3 rounded-xl font-semibold mt-6 text-sm">
                            <span wire:loading.remove wire:target="placeOrder">Bayar Sekarang</span>
                            <span wire:loading wire:target="placeOrder">Memproses...</span>
                        </button>
                    </div>
                </div>
            </div>
        @endif
    </div>

    @script
    <script>
        $wire.on('order-placed', ({ snapToken, orderCode }) => {
            if (snapToken && typeof snap !== 'undefined') {
                snap.pay(snapToken, {
                    onSuccess: () => window.location.href = '/pesanan',
                    onPending: () => window.location.href = '/pesanan',
                    onError: () => window.location.href = '/pesanan',
                    onClose: () => window.location.href = '/pesanan',
                });
            } else {
                window.location.href = '/pesanan';
            }
        });
    </script>
    @endscript
</div>
