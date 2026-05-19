<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="AI Commerce - Toko sepatu online dengan asisten AI pintar">
    <title>{{ $title ?? 'AI Commerce' }} - Toko Sepatu Cerdas</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>
        :root {
            --store-bg: #0f0f23;
            --store-surface: #1a1a2e;
            --store-surface-elevated: #16213e;
            --store-primary: #6366f1;
            --store-primary-light: #818cf8;
            --store-accent: #f59e0b;
            --store-text: #e2e8f0;
            --store-text-muted: #94a3b8;
            --store-border: rgba(99, 102, 241, 0.2);
        }
        body { font-family: 'Inter', sans-serif; background: var(--store-bg); color: var(--store-text); }
        .glass { background: rgba(26, 26, 46, 0.8); backdrop-filter: blur(20px); border: 1px solid var(--store-border); }
        .glass-hover:hover { background: rgba(22, 33, 62, 0.9); border-color: var(--store-primary-light); }
        .gradient-text { background: linear-gradient(135deg, var(--store-primary-light), var(--store-accent)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .btn-primary { background: linear-gradient(135deg, var(--store-primary), #4f46e5); transition: all 0.3s; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 10px 30px rgba(99, 102, 241, 0.3); }
        .product-card { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .product-card:hover { transform: translateY(-8px); box-shadow: 0 20px 40px rgba(0,0,0,0.3); }
        .animate-float { animation: float 3s ease-in-out infinite; }
        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
        .chatbot-fab { position: fixed; bottom: 24px; right: 24px; z-index: 50; }
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="antialiased min-h-screen">
    <!-- Navigation -->
    <nav class="glass sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Logo -->
                <a href="/" class="flex items-center space-x-2">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-indigo-500 to-amber-500 flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <span class="text-lg font-bold gradient-text">AI Commerce</span>
                </a>

                <!-- Desktop Nav -->
                <div class="hidden md:flex items-center space-x-6">
                    <a href="/" class="text-sm text-slate-300 hover:text-white transition-colors">Beranda</a>
                    <a href="/produk" class="text-sm text-slate-300 hover:text-white transition-colors">Produk</a>
                    @php $cats = \App\Models\Category::orderBy('name')->get(); @endphp
                    <div class="relative group">
                        <button class="text-sm text-slate-300 hover:text-white transition-colors flex items-center gap-1">
                            Kategori
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div class="absolute top-full left-0 mt-2 w-48 glass rounded-xl py-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200">
                            @foreach($cats as $cat)
                                <a href="/produk?kategori={{ $cat->slug }}" class="block px-4 py-2 text-sm text-slate-300 hover:text-white hover:bg-white/5">{{ $cat->name }}</a>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Right Nav -->
                <div class="flex items-center space-x-4">
                    @auth
                        <a href="/keranjang" class="relative text-slate-300 hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                            @php
                                $cartCount = auth()->user()->cart?->items?->sum('quantity') ?? 0;
                            @endphp
                            @if($cartCount > 0)
                                <span class="absolute -top-2 -right-2 bg-amber-500 text-black text-xs font-bold w-5 h-5 rounded-full flex items-center justify-center">{{ $cartCount }}</span>
                            @endif
                        </a>
                        <div class="relative group">
                            <button class="flex items-center space-x-2 text-sm text-slate-300 hover:text-white">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-xs font-bold">
                                    {{ auth()->user()->initials() }}
                                </div>
                            </button>
                            <div class="absolute right-0 top-full mt-2 w-48 glass rounded-xl py-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200">
                                <a href="/pesanan" class="block px-4 py-2 text-sm text-slate-300 hover:text-white hover:bg-white/5">Pesanan Saya</a>
                                @if(auth()->user()->isAdmin())
                                    <a href="/admin" class="block px-4 py-2 text-sm text-slate-300 hover:text-white hover:bg-white/5">Admin Panel</a>
                                @endif
                                <hr class="my-1 border-white/10">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-400 hover:text-red-300 hover:bg-white/5">Keluar</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-sm text-slate-300 hover:text-white transition-colors">Masuk</a>
                        <a href="{{ route('register') }}" class="btn-primary text-sm text-white px-4 py-2 rounded-lg">Daftar</a>
                    @endauth
                </div>

                <!-- Mobile menu button -->
                <button onclick="document.getElementById('mobile-menu').classList.toggle('hidden')" class="md:hidden text-slate-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden border-t border-white/10 pb-4">
            <a href="/" class="block px-4 py-2 text-sm text-slate-300 hover:text-white">Beranda</a>
            <a href="/produk" class="block px-4 py-2 text-sm text-slate-300 hover:text-white">Produk</a>
            @foreach($cats as $cat)
                <a href="/produk?kategori={{ $cat->slug }}" class="block px-6 py-2 text-sm text-slate-400 hover:text-white">{{ $cat->name }}</a>
            @endforeach
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="border-t border-white/10 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-indigo-500 to-amber-500 flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <span class="text-lg font-bold gradient-text">AI Commerce</span>
                    </div>
                    <p class="text-sm text-slate-400">Toko sepatu online dengan asisten AI pintar untuk membantu Anda menemukan sepatu sempurna.</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-3">Kategori</h4>
                    @foreach($cats as $cat)
                        <a href="/produk?kategori={{ $cat->slug }}" class="block text-sm text-slate-400 hover:text-white py-1">{{ $cat->name }}</a>
                    @endforeach
                </div>
                <div>
                    <h4 class="font-semibold mb-3">Bantuan</h4>
                    <p class="text-sm text-slate-400 py-1">Cara Belanja</p>
                    <p class="text-sm text-slate-400 py-1">Pengembalian</p>
                    <p class="text-sm text-slate-400 py-1">FAQ</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-3">Kontak</h4>
                    <p class="text-sm text-slate-400 py-1">support@aicommerce.com</p>
                    <p class="text-sm text-slate-400 py-1">+62 812 3456 7890</p>
                </div>
            </div>
            <div class="border-t border-white/10 mt-8 pt-8 text-center text-sm text-slate-500">
                &copy; {{ date('Y') }} AI Commerce. Hak Cipta Dilindungi.
            </div>
        </div>
    </footer>

    <!-- Chatbot FAB -->
    <livewire:store.chatbot />

    @livewireScripts
</body>
</html>
