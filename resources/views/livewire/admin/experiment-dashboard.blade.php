<div>
    <x-slot name="title">Eksperimen RAG</x-slot>
    <div class="space-y-6">
        <h1 class="text-2xl font-bold">Eksperimen RAG — Top-K Analysis</h1>

        <!-- Test Input -->
        <form wire:submit="runExperiment" class="bg-white dark:bg-zinc-800 rounded-xl p-6 border border-zinc-200 dark:border-zinc-700">
            <label class="text-sm font-medium block mb-2">Query Pengujian</label>
            <div class="flex gap-3">
                <input wire:model="testQuery" type="text" placeholder="e.g. Sepatu running Nike di bawah 1 juta" class="flex-1 rounded-lg border border-zinc-300 dark:border-zinc-600 bg-transparent px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-lg text-sm font-medium" {{ $isRunning ? 'disabled' : '' }}>
                    {{ $isRunning ? 'Running...' : 'Jalankan (k=1,3,5,10)' }}
                </button>
            </div>
        </form>

        <!-- Results -->
        @if(!empty($results))
            <!-- Noise Ratio Comparison -->
            <div class="bg-white dark:bg-zinc-800 rounded-xl p-6 border border-zinc-200 dark:border-zinc-700">
                <h3 class="font-semibold mb-4">Perbandingan Noise Ratio</h3>
                <div class="flex items-end gap-6 h-40">
                    @foreach($results as $r)
                        <div class="flex-1 text-center">
                            <div class="relative mx-auto w-16">
                                <div class="bg-zinc-200 dark:bg-zinc-700 rounded-t-lg w-full" style="height: 120px;">
                                    <div class="absolute bottom-0 w-full rounded-t-lg {{ ($r['noise_ratio'] ?? 0) > 0.5 ? 'bg-red-500' : ($r['noise_ratio'] > 0.2 ? 'bg-amber-500' : 'bg-green-500') }}" style="height: {{ max(4, ($r['noise_ratio'] ?? 0) * 120) }}px;"></div>
                                </div>
                            </div>
                            <p class="text-xs font-bold mt-2">k={{ $r['k'] }}</p>
                            <p class="text-xs text-zinc-500">{{ number_format(($r['noise_ratio'] ?? 0) * 100, 1) }}%</p>
                            <p class="text-xs text-zinc-500">{{ $r['response_time_ms'] }}ms</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Detailed Results -->
            <div class="grid md:grid-cols-2 gap-4">
                @foreach($results as $r)
                    <div class="bg-white dark:bg-zinc-800 rounded-xl p-5 border border-zinc-200 dark:border-zinc-700">
                        <div class="flex items-center justify-between mb-3">
                            <h4 class="font-bold">k = {{ $r['k'] }}</h4>
                            <div class="flex gap-2 text-xs text-zinc-500">
                                <span>noise: {{ number_format(($r['noise_ratio'] ?? 0) * 100, 0) }}%</span>
                                <span>{{ $r['response_time_ms'] }}ms</span>
                            </div>
                        </div>

                        <!-- Classifications -->
                        <div class="mb-3 space-y-1">
                            @foreach($r['classifications'] as $c)
                                <div class="flex items-center justify-between text-xs">
                                    <span class="truncate max-w-[200px]">{{ $c['product_name'] }}</span>
                                    <span class="px-2 py-0.5 rounded-full {{ $c['relevance'] === 'relevant' ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400' : ($c['relevance'] === 'partially_relevant' ? 'bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400' : 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400') }}">
                                        {{ $c['relevance'] }} ({{ $c['distance'] }})
                                    </span>
                                </div>
                            @endforeach
                        </div>

                        <!-- Response -->
                        <div class="text-xs text-zinc-600 dark:text-zinc-400 bg-zinc-50 dark:bg-zinc-900 rounded-lg p-3 max-h-40 overflow-y-auto">
                            {!! nl2br(e(Str::limit($r['response'], 500))) !!}
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
