<x-layouts::auth :title="__('Daftar')">
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('Buat Akun Baru')" :description="__('Isi data di bawah untuk mendaftar')" />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('register') }}" class="flex flex-col gap-6">
            @csrf

            <!-- Name -->
            <flux:input
                name="name"
                :label="__('Nama Lengkap')"
                :value="old('name')"
                type="text"
                required
                autofocus
                autocomplete="name"
                placeholder="John Doe"
            />

            <!-- Email Address -->
            <flux:input
                name="email"
                :label="__('Email')"
                :value="old('email')"
                type="email"
                required
                autocomplete="email"
                placeholder="email@example.com"
            />

            <!-- Password -->
            <flux:input
                name="password"
                :label="__('Password')"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="__('Minimal 8 karakter')"
                viewable
            />

            <!-- Confirm Password -->
            <flux:input
                name="password_confirmation"
                :label="__('Konfirmasi Password')"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="__('Ulangi password')"
                viewable
            />

            <div class="flex items-center justify-end">
                <flux:button variant="primary" type="submit" class="w-full">
                    {{ __('Daftar') }}
                </flux:button>
            </div>
        </form>

        <!-- Divider -->
        <div class="relative my-2">
            <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-zinc-200 dark:border-zinc-700"></div></div>
            <div class="relative flex justify-center text-xs uppercase">
                <span class="bg-white dark:bg-zinc-800 px-2 text-zinc-500">atau</span>
            </div>
        </div>

        <!-- Google Login -->
        <div id="firebase-login-container">
            <button type="button" id="google-login-btn" class="w-full flex items-center justify-center gap-3 rounded-lg border border-zinc-300 dark:border-zinc-600 px-4 py-2.5 text-sm font-medium hover:bg-zinc-50 dark:hover:bg-zinc-700 transition-colors">
                <svg class="w-5 h-5" viewBox="0 0 24 24"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 01-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/></svg>
                Masuk dengan Google
            </button>
            <p id="google-login-status" class="text-xs text-center text-zinc-500 mt-2 hidden"></p>
        </div>

        <div class="text-center text-sm text-zinc-600 dark:text-zinc-400">
            Sudah punya akun?
            <flux:link :href="route('login')" wire:navigate>Masuk</flux:link>
        </div>
    </div>

    @push('scripts')
    <script type="module">
        import { initializeApp } from 'https://www.gstatic.com/firebasejs/11.0.1/firebase-app.js';
        import { getAuth, signInWithPopup, GoogleAuthProvider } from 'https://www.gstatic.com/firebasejs/11.0.1/firebase-auth.js';

        const firebaseConfig = {
            apiKey: '{{ config("services.firebase.api_key", env("VITE_FIREBASE_API_KEY", "")) }}',
            authDomain: '{{ config("services.firebase.auth_domain", env("VITE_FIREBASE_AUTH_DOMAIN", "")) }}',
            projectId: '{{ config("services.firebase.project_id", env("VITE_FIREBASE_PROJECT_ID", "")) }}',
        };

        if (firebaseConfig.apiKey) {
            const app = initializeApp(firebaseConfig);
            const auth = getAuth(app);
            const provider = new GoogleAuthProvider();

            document.getElementById('google-login-btn')?.addEventListener('click', async () => {
                const statusEl = document.getElementById('google-login-status');
                statusEl?.classList.remove('hidden');
                statusEl.textContent = 'Memproses...';

                try {
                    const result = await signInWithPopup(auth, provider);
                    const idToken = await result.user.getIdToken();
                    statusEl.textContent = 'Login berhasil, mengalihkan...';

                    // Send token to backend
                    const response = await fetch('/auth/firebase', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}',
                        },
                        body: JSON.stringify({ id_token: idToken }),
                    });

                    if (response.ok) {
                        window.location.href = '/';
                    } else {
                        statusEl.textContent = 'Login gagal. Silakan coba lagi.';
                    }
                } catch (error) {
                    statusEl.textContent = 'Error: ' + error.message;
                }
            });
        }
    </script>
    @endpush
</x-layouts::auth>
