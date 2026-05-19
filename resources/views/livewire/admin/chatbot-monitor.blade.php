<div>
    <x-slot name="title">Monitor Chatbot</x-slot>
    <div class="space-y-6">
        <h1 class="text-2xl font-bold">Monitor Chatbot RAG</h1>

        <!-- Stats -->
        <div class="grid grid-cols-3 gap-4">
            <div class="bg-white dark:bg-zinc-800 rounded-xl p-5 border border-zinc-200 dark:border-zinc-700">
                <p class="text-sm text-zinc-500">Total Query</p>
                <p class="text-2xl font-bold mt-1">{{ number_format($totalQueries) }}</p>
            </div>
            <div class="bg-white dark:bg-zinc-800 rounded-xl p-5 border border-zinc-200 dark:border-zinc-700">
                <p class="text-sm text-zinc-500">Avg Response Time</p>
                <p class="text-2xl font-bold mt-1">{{ number_format($avgResponseTime ?? 0, 0) }}ms</p>
            </div>
            <div class="bg-white dark:bg-zinc-800 rounded-xl p-5 border border-zinc-200 dark:border-zinc-700">
                <p class="text-sm text-zinc-500">Avg Noise Ratio</p>
                <p class="text-2xl font-bold mt-1">{{ number_format(($avgNoiseRatio ?? 0) * 100, 1) }}%</p>
            </div>
        </div>

        <!-- Filter -->
        <div class="flex gap-2">
            <button wire:click="$set('topKFilter', null)" class="px-3 py-1.5 rounded-lg text-xs font-medium {{ !$topKFilter ? 'bg-indigo-600 text-white' : 'bg-zinc-100 dark:bg-zinc-700' }}">Semua</button>
            @foreach([1, 3, 5, 10] as $k)
                <button wire:click="$set('topKFilter', {{ $k }})" class="px-3 py-1.5 rounded-lg text-xs font-medium {{ $topKFilter === $k ? 'bg-indigo-600 text-white' : 'bg-zinc-100 dark:bg-zinc-700' }}">k={{ $k }}</button>
            @endforeach
        </div>

        <!-- Logs -->
        <div class="bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700 overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-zinc-200 dark:border-zinc-700">
                    <tr>
                        <th class="text-left p-4 font-medium text-zinc-500">Query</th>
                        <th class="text-left p-4 font-medium text-zinc-500">k</th>
                        <th class="text-left p-4 font-medium text-zinc-500">Noise</th>
                        <th class="text-left p-4 font-medium text-zinc-500">Time</th>
                        <th class="text-left p-4 font-medium text-zinc-500">User</th>
                        <th class="text-left p-4 font-medium text-zinc-500">Waktu</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                    @foreach($logs as $log)
                        <tr wire:key="log-{{ $log->id }}">
                            <td class="p-4 max-w-xs">
                                <p class="font-medium truncate">{{ $log->query }}</p>
                                <p class="text-xs text-zinc-500 truncate mt-1">{{ Str::limit($log->response, 80) }}</p>
                            </td>
                            <td class="p-4">{{ $log->top_k }}</td>
                            <td class="p-4">
                                <span class="px-2 py-0.5 rounded-full text-xs {{ ($log->noise_ratio ?? 0) > 0.5 ? 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400' : 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400' }}">
                                    {{ number_format(($log->noise_ratio ?? 0) * 100, 0) }}%
                                </span>
                            </td>
                            <td class="p-4 text-zinc-500">{{ $log->response_time_ms }}ms</td>
                            <td class="p-4 text-zinc-500">{{ $log->user?->name ?? 'Anon' }}</td>
                            <td class="p-4 text-zinc-500 text-xs">{{ $log->created_at->diffForHumans() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="p-4">{{ $logs->links() }}</div>
        </div>
    </div>
</div>
