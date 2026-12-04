<x-layouts.app title="Masuk ke Akun">
    <div class="max-w-md mx-auto my-8">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Masuk ke PRINT.CO</h1>
            <p class="text-sm text-slate-500 mt-1">Gunakan akun Anda untuk mengelola pesanan cetak dan fotokopi</p>
        </div>

        <x-card>
            <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Alamat Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        class="w-full px-3.5 py-2 text-sm rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white"
                        placeholder="nama@email.com"
                    >
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label for="password" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider">Kata Sandi</label>
                    </div>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        class="w-full px-3.5 py-2 text-sm rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white"
                        placeholder="••••••••"
                    >
                </div>

                <div class="flex items-center justify-between text-xs text-slate-600">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                        <span>Ingat saya</span>
                    </label>
                </div>

                <x-button type="submit" variant="primary" class="w-full py-2.5">
                    Masuk Sekarang
                </x-button>
            </form>

            <div class="mt-6 pt-6 border-t border-slate-100 text-center text-xs text-slate-500">
                Belum punya akun pelanggan?
                <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:text-blue-700 ml-1">Daftar sekarang</a>
            </div>
        </x-card>

        @if (app()->isLocal() || env('PRINTCO_SEED_DEMO_USERS', false))
            <!-- Demo Accounts Quick Switcher for Local Environment -->
            <div class="mt-6 p-4 rounded-xl border border-blue-200 bg-blue-50/70 text-xs text-slate-700">
                <div class="font-semibold text-blue-900 mb-2 flex items-center gap-1.5">
                    <x-icon name="shield" class="w-4 h-4 text-blue-700" />
                    <span>Akun Demo Cepat (Lingkungan Lokal)</span>
                </div>
                <p class="text-slate-600 mb-3">Klik tombol di bawah untuk mengisi formulir login secara otomatis:</p>
                <div class="grid grid-cols-3 gap-2">
                    <button type="button" onclick="fillLogin('admin@printco.local', 'PrintCoAdmin#2026')" class="px-2.5 py-1.5 rounded-md bg-white border border-blue-300 text-slate-800 font-medium hover:bg-blue-100 text-center shadow-2xs">
                        Admin
                    </button>
                    <button type="button" onclick="fillLogin('pegawai@printco.local', 'PrintCoPegawai#2026')" class="px-2.5 py-1.5 rounded-md bg-white border border-blue-300 text-slate-800 font-medium hover:bg-blue-100 text-center shadow-2xs">
                        Pegawai
                    </button>
                    <button type="button" onclick="fillLogin('pelanggan@printco.local', 'PrintCoPelanggan#2026')" class="px-2.5 py-1.5 rounded-md bg-white border border-blue-300 text-slate-800 font-medium hover:bg-blue-100 text-center shadow-2xs">
                        Pelanggan
                    </button>
                </div>
            </div>

            <script>
                function fillLogin(email, password) {
                    document.getElementById('email').value = email;
                    document.getElementById('password').value = password;
                }
            </script>
        @endif
    </div>
</x-layouts.app>

