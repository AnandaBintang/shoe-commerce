<div>
    <x-slot name="title">Kelola Pesanan</x-slot>
    <div class="space-y-6">
        <h1 class="text-2xl font-bold">Kelola Pesanan</h1>

        <div class="flex gap-2 mb-4">
            <button wire:click="$set('statusFilter', '')" class="px-3 py-1.5 rounded-lg text-xs font-medium {{ !$statusFilter ? 'bg-indigo-600 text-white' : 'bg-zinc-100 dark:bg-zinc-700' }}">Semua</button>
            @foreach(['pending','paid','processing','shipped','delivered','cancelled'] as $s)
                <button wire:click="$set('statusFilter', '{{ $s }}')" class="px-3 py-1.5 rounded-lg text-xs font-medium {{ $statusFilter === $s ? 'bg-indigo-600 text-white' : 'bg-zinc-100 dark:bg-zinc-700' }}">{{ ucfirst($s) }}</button>
            @endforeach
        </div>

        <div class="bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700 overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-zinc-200 dark:border-zinc-700">
                    <tr>
                        <th class="text-left p-4 font-medium text-zinc-500">Order</th>
                        <th class="text-left p-4 font-medium text-zinc-500">Pelanggan</th>
                        <th class="text-left p-4 font-medium text-zinc-500">Total</th>
                        <th class="text-left p-4 font-medium text-zinc-500">Status</th>
                        <th class="text-left p-4 font-medium text-zinc-500">Tanggal</th>
                        <th class="text-right p-4 font-medium text-zinc-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                    @foreach($orders as $order)
                        <tr wire:key="order-{{ $order->id }}">
                            <td class="p-4 font-medium">{{ $order->order_code }}</td>
                            <td class="p-4 text-zinc-600 dark:text-zinc-400">{{ $order->user?->name }}</td>
                            <td class="p-4 font-medium">{{ $order->formatted_total }}</td>
                            <td class="p-4">
                                <select wire:change="updateStatus({{ $order->id }}, $event.target.value)" class="text-xs rounded-lg border border-zinc-300 dark:border-zinc-600 bg-transparent px-2 py-1">
                                    @foreach(['pending','paid','processing','shipped','delivered','cancelled'] as $s)
                                        <option value="{{ $s }}" {{ $order->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="p-4 text-zinc-500 text-xs">{{ $order->created_at->format('d M Y H:i') }}</td>
                            <td class="p-4 text-right text-xs text-zinc-500">{{ $order->items->count() }} item</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="p-4">{{ $orders->links() }}</div>
        </div>
    </div>
</div>
