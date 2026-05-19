<div>
    <x-slot name="title">Admin Dashboard</x-slot>
    <div class="space-y-6">
        <h1 class="text-2xl font-bold">Dashboard Admin</h1>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white dark:bg-zinc-800 rounded-xl p-5 border border-zinc-200 dark:border-zinc-700">
                <p class="text-sm text-zinc-500 dark:text-zinc-400">Total Produk</p>
                <p class="text-3xl font-bold mt-1">{{ number_format($totalProducts) }}</p>
            </div>
            <div class="bg-white dark:bg-zinc-800 rounded-xl p-5 border border-zinc-200 dark:border-zinc-700">
                <p class="text-sm text-zinc-500 dark:text-zinc-400">Total Pesanan</p>
                <p class="text-3xl font-bold mt-1">{{ number_format($totalOrders) }}</p>
            </div>
            <div class="bg-white dark:bg-zinc-800 rounded-xl p-5 border border-zinc-200 dark:border-zinc-700">
                <p class="text-sm text-zinc-500 dark:text-zinc-400">Total Pelanggan</p>
                <p class="text-3xl font-bold mt-1">{{ number_format($totalUsers) }}</p>
            </div>
            <div class="bg-white dark:bg-zinc-800 rounded-xl p-5 border border-zinc-200 dark:border-zinc-700">
                <p class="text-sm text-zinc-500 dark:text-zinc-400">Query Chatbot</p>
                <p class="text-3xl font-bold mt-1">{{ number_format($totalQueries) }}</p>
            </div>
        </div>

        <!-- Revenue -->
        <div class="bg-white dark:bg-zinc-800 rounded-xl p-5 border border-zinc-200 dark:border-zinc-700">
            <p class="text-sm text-zinc-500 dark:text-zinc-400">Pendapatan</p>
            <p class="text-3xl font-bold mt-1 text-green-600 dark:text-green-400">Rp {{ number_format($revenue, 0, ',', '.') }}</p>
        </div>

        <div class="grid lg:grid-cols-2 gap-6">
            <!-- Recent Orders -->
            <div class="bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700">
                <div class="p-4 border-b border-zinc-200 dark:border-zinc-700 flex justify-between items-center">
                    <h3 class="font-semibold">Pesanan Terbaru</h3>
                    <a href="{{ route('admin.orders.index') }}" class="text-sm text-indigo-600 dark:text-indigo-400">Lihat Semua</a>
                </div>
                <div class="divide-y divide-zinc-200 dark:divide-zinc-700">
                    @foreach($recentOrders as $order)
                        <div class="p-4 flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium">{{ $order->order_code }}</p>
                                <p class="text-xs text-zinc-500">{{ $order->user?->name }} · {{ $order->created_at->diffForHumans() }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-bold">{{ $order->formatted_total }}</p>
                                <span class="text-xs px-2 py-0.5 rounded-full bg-{{ $order->status_color }}-100 dark:bg-{{ $order->status_color }}-900/30 text-{{ $order->status_color }}-700 dark:text-{{ $order->status_color }}-400">{{ $order->status_label }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Recent Chatbot Queries -->
            <div class="bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700">
                <div class="p-4 border-b border-zinc-200 dark:border-zinc-700 flex justify-between items-center">
                    <h3 class="font-semibold">Query Chatbot Terbaru</h3>
                    <a href="{{ route('admin.chatbot') }}" class="text-sm text-indigo-600 dark:text-indigo-400">Lihat Semua</a>
                </div>
                <div class="divide-y divide-zinc-200 dark:divide-zinc-700">
                    @foreach($recentLogs as $log)
                        <div class="p-4">
                            <p class="text-sm font-medium truncate">{{ $log->query }}</p>
                            <div class="flex gap-3 mt-1 text-xs text-zinc-500">
                                <span>k={{ $log->top_k }}</span>
                                <span>noise: {{ number_format($log->noise_ratio * 100, 0) }}%</span>
                                <span>{{ $log->response_time_ms }}ms</span>
                                <span>{{ $log->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Quick Links -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <a href="{{ route('admin.products.index') }}" class="bg-white dark:bg-zinc-800 rounded-xl p-4 border border-zinc-200 dark:border-zinc-700 hover:border-indigo-500 transition-colors text-center">
                <p class="font-semibold text-sm">Kelola Produk</p>
            </a>
            <a href="{{ route('admin.categories.index') }}" class="bg-white dark:bg-zinc-800 rounded-xl p-4 border border-zinc-200 dark:border-zinc-700 hover:border-indigo-500 transition-colors text-center">
                <p class="font-semibold text-sm">Kelola Kategori</p>
            </a>
            <a href="{{ route('admin.chatbot') }}" class="bg-white dark:bg-zinc-800 rounded-xl p-4 border border-zinc-200 dark:border-zinc-700 hover:border-indigo-500 transition-colors text-center">
                <p class="font-semibold text-sm">Monitor Chatbot</p>
            </a>
            <a href="{{ route('admin.experiment') }}" class="bg-white dark:bg-zinc-800 rounded-xl p-4 border border-zinc-200 dark:border-zinc-700 hover:border-indigo-500 transition-colors text-center">
                <p class="font-semibold text-sm">Eksperimen RAG</p>
            </a>
        </div>
    </div>
</div>
