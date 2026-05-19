<div>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="text-3xl font-bold mb-8">Riwayat <span class="gradient-text">Pesanan</span></h1>
        @if($orders->isEmpty())
            <div class="glass rounded-2xl p-12 text-center">
                <h3 class="text-lg font-semibold mb-2">Belum Ada Pesanan</h3>
                <p class="text-slate-400 text-sm mb-6">Anda belum pernah melakukan pemesanan.</p>
                <a href="/produk" class="btn-primary text-white px-6 py-2.5 rounded-xl text-sm font-semibold">Belanja Sekarang</a>
            </div>
        @else
            <div class="space-y-4">
                @foreach($orders as $order)
                    <div class="glass rounded-2xl p-6" wire:key="order-{{ $order->id }}">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <span class="text-sm text-slate-400">{{ $order->order_code }}</span>
                                <span class="text-xs text-slate-500 ml-2">{{ $order->created_at->format('d M Y H:i') }}</span>
                            </div>
                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-{{ $order->status_color }}-500/20 text-{{ $order->status_color }}-400">{{ $order->status_label }}</span>
                        </div>
                        <div class="space-y-3">
                            @foreach($order->items as $item)
                                <div class="flex items-center gap-3">
                                    <img src="/images/{{ $item->product->image }}" class="w-12 h-12 rounded-lg object-cover bg-white/5">
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium truncate">{{ $item->product->name }}</p>
                                        <p class="text-xs text-slate-400">Ukuran {{ $item->size }} · x{{ $item->quantity }}</p>
                                    </div>
                                    <p class="text-sm font-medium">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</p>
                                </div>
                            @endforeach
                        </div>
                        <hr class="border-white/10 my-4">
                        <div class="flex justify-between">
                            <span class="text-sm text-slate-400">Total</span>
                            <span class="font-bold text-amber-400">{{ $order->formatted_total }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
