<div>
    <!-- FAB Button -->
    <button wire:click="toggle" data-chatbot-toggle class="chatbot-fab w-14 h-14 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 text-white shadow-lg shadow-indigo-500/30 flex items-center justify-center hover:scale-110 transition-transform duration-200">
        @if($isOpen)
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        @else
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
        @endif
    </button>

    <style>
        .markdown-content p { margin-bottom: 0.75rem; }
        .markdown-content p:last-child { margin-bottom: 0; }
        .markdown-content strong { color: #f8fafc; font-weight: 600; }
        .markdown-content ul { list-style-type: disc; margin-left: 1.25rem; margin-bottom: 0.75rem; }
        .markdown-content ol { list-style-type: decimal; margin-left: 1.25rem; margin-bottom: 0.75rem; }
        .markdown-content li { margin-bottom: 0.25rem; }
        .markdown-content h3 { font-size: 1.1rem; font-weight: 600; color: #f8fafc; margin-top: 1rem; margin-bottom: 0.5rem; }
        .markdown-content a { color: #818cf8; text-decoration: underline; }
    </style>

    <!-- Chat Window -->
    @if($isOpen)
        <div class="fixed bottom-24 right-6 w-[380px] max-w-[calc(100vw-2rem)] h-[520px] glass rounded-2xl shadow-2xl z-50 flex flex-col overflow-hidden" style="border: 1px solid rgba(99,102,241,0.3);">
            <!-- Header -->
            <div class="flex items-center justify-between px-4 py-3 border-b border-white/10 bg-gradient-to-r from-indigo-600/30 to-purple-600/30">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-500 to-amber-500 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-sm">AI Shopping Assistant</h3>
                        <p class="text-xs text-green-400">Online</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    @if(auth()->check() && auth()->user()->isAdmin())
                        <select wire:model="topK" class="text-xs bg-white/10 rounded-lg px-2 py-1 border border-white/10 focus:outline-none">
                            <option value="1">k=1</option>
                            <option value="3">k=3</option>
                            <option value="5">k=5</option>
                            <option value="10">k=10</option>
                        </select>
                    @endif
                    <button wire:click="clearChat" class="text-slate-400 hover:text-white" title="Hapus Chat">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </div>
            </div>

            <!-- Messages -->
            <div class="flex-1 overflow-y-auto p-4 space-y-4 scrollbar-hide" id="chat-messages">
                @if(empty($messages))
                    <div class="text-center py-8">
                        <div class="w-12 h-12 mx-auto mb-3 rounded-2xl bg-gradient-to-br from-indigo-500/20 to-amber-500/20 flex items-center justify-center">
                            <svg class="w-6 h-6 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        </div>
                        <h4 class="font-semibold text-sm mb-1">Halo! 👋</h4>
                        <p class="text-xs text-slate-400 max-w-[250px] mx-auto">Saya asisten AI Anda. Tanya apa saja tentang sepatu, misalnya:</p>
                        <div class="mt-3 space-y-1.5">
                            <button wire:click="$set('message', 'Sepatu running di bawah 1 juta')" class="block w-full text-xs text-left px-3 py-2 rounded-lg bg-white/5 hover:bg-white/10 text-indigo-300 transition-colors">💬 "Sepatu running di bawah 1 juta"</button>
                            <button wire:click="$set('message', 'Rekomendasi sepatu hiking waterproof')" class="block w-full text-xs text-left px-3 py-2 rounded-lg bg-white/5 hover:bg-white/10 text-indigo-300 transition-colors">💬 "Rekomendasi sepatu hiking waterproof"</button>
                            <button wire:click="$set('message', 'Sepatu futsal Nike yang ringan')" class="block w-full text-xs text-left px-3 py-2 rounded-lg bg-white/5 hover:bg-white/10 text-indigo-300 transition-colors">💬 "Sepatu futsal Nike yang ringan"</button>
                        </div>
                    </div>
                @else
                    @foreach($messages as $msg)
                        <div class="{{ $msg['role'] === 'user' ? 'flex justify-end' : 'flex justify-start' }}">
                            <div class="max-w-[85%] {{ $msg['role'] === 'user' ? 'bg-indigo-500/30 rounded-2xl rounded-br-md' : 'bg-white/5 rounded-2xl rounded-bl-md' }} px-4 py-3">
                                @if($msg['role'] === 'user')
                                    <p class="text-sm whitespace-pre-wrap leading-relaxed">{!! nl2br(e($msg['text'])) !!}</p>
                                @else
                                    <div class="text-sm leading-relaxed markdown-content">
                                        {!! str($msg['text'])->markdown() !!}
                                    </div>
                                @endif

                                @if(!empty($msg['products']))
                                    <div class="mt-3 space-y-2">
                                        @foreach(array_slice($msg['products'], 0, 3) as $product)
                                            <a href="/produk/{{ $product['slug'] }}" class="flex items-center gap-2 p-2 rounded-lg bg-white/5 hover:bg-white/10 transition-colors">
                                                <img src="/images/{{ $product['image'] }}" class="w-10 h-10 rounded-lg object-cover bg-white/5">
                                                <div class="flex-1 min-w-0">
                                                    <p class="text-xs font-medium truncate">{{ $product['name'] }}</p>
                                                    <p class="text-xs text-amber-400 font-bold">{{ $product['formatted_price'] }}</p>
                                                </div>
                                            </a>
                                        @endforeach
                                    </div>
                                @endif

                                @if($msg['role'] === 'assistant' && isset($msg['response_time_ms']) && auth()->check() && auth()->user()->isAdmin())
                                    <p class="text-[10px] text-slate-500 mt-2" title="Informasi debug admin">{{ $msg['response_time_ms'] }}ms · noise: {{ number_format(($msg['noise_ratio'] ?? 0) * 100, 0) }}%</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                @endif

                @if($isTyping)
                    <div class="flex justify-start w-full">
                        <div class="bg-white/5 rounded-2xl rounded-bl-md px-4 py-3">
                            <div class="flex space-x-1.5">
                                <div class="w-2 h-2 bg-indigo-400 rounded-full animate-bounce" style="animation-delay: 0ms"></div>
                                <div class="w-2 h-2 bg-indigo-400 rounded-full animate-bounce" style="animation-delay: 150ms"></div>
                                <div class="w-2 h-2 bg-indigo-400 rounded-full animate-bounce" style="animation-delay: 300ms"></div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Input -->
            <form wire:submit="sendMessage" class="p-3 border-t border-white/10">
                <div class="flex items-center gap-2">
                    <input wire:model="message" type="text" placeholder="Tanya tentang sepatu..." class="flex-1 bg-white/5 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 border border-white/10" autocomplete="off" {{ $isTyping ? 'disabled' : '' }}>
                    <button type="submit" class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center hover:scale-105 transition-transform" {{ $isTyping ? 'disabled' : '' }}>
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                    </button>
                </div>
            </form>
        </div>
    @endif

    @script
    <script>
        $wire.on('sendMessage', () => {
            setTimeout(() => {
                const el = document.getElementById('chat-messages');
                if (el) el.scrollTop = el.scrollHeight;
            }, 50);
        });
        
        $wire.on('scroll-bottom', () => {
            setTimeout(() => {
                const el = document.getElementById('chat-messages');
                if (el) el.scrollTop = el.scrollHeight;
            }, 50);
        });
    </script>
    @endscript
</div>
