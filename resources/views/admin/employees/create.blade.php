<x-layouts.app title="Tambah Pegawai Baru">
    <div class="max-w-md mx-auto">
        <div class="mb-6">
            <a href="{{ route('admin.employees.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 mb-2">
                <x-icon name="arrow-left" class="w-4 h-4" />
                <span>Kembali ke Daftar Pegawai</span>
            </a>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Tambah Pegawai Baru</h1>
            <p class="text-sm text-slate-500 mt-0.5">Buat akun untuk staf operasional percetakan</p>
        </div>

        <x-card>
            <form method="POST" action="{{ route('admin.employees.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Nama Pegawai</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        class="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Contoh: Siti Rahma"
                    >
                </div>

                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Alamat Email Login</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        class="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="staf@printco.local"
                    >
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Kata Sandi Awal</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        class="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Minimal 8 karakter"
                    >
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2">
                    <x-button href="{{ route('admin.employees.index') }}" variant="secondary" size="md">
                        Batal
                    </x-button>
                    <x-button type="submit" variant="primary" size="md">
                        Simpan Pegawai
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>
</x-layouts.app>

