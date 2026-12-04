<x-layouts.app :title="'Edit Pegawai: ' . $employee->name">
    <div class="max-w-md mx-auto">
        <div class="mb-6">
            <a href="{{ route('admin.employees.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 mb-2">
                <x-icon name="arrow-left" class="w-4 h-4" />
                <span>Kembali ke Daftar Pegawai</span>
            </a>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Edit Akun Pegawai</h1>
            <p class="text-sm text-slate-500 mt-0.5">Kelola status aktif dan ubah kata sandi staf</p>
        </div>

        <x-card>
            <form method="POST" action="{{ route('admin.employees.update', $employee) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Nama Pegawai</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $employee->name) }}"
                        required
                        class="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                </div>

                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Alamat Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $employee->email) }}"
                        required
                        class="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Ubah Kata Sandi (Opsional)</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Kosongkan jika tidak diubah"
                    >
                </div>

                <div class="flex items-center gap-2 pt-2">
                    <input
                        type="checkbox"
                        id="is_active"
                        name="is_active"
                        value="1"
                        {{ $employee->is_active ? 'checked' : '' }}
                        class="rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                    >
                    <label for="is_active" class="text-xs text-slate-700 font-medium cursor-pointer">Akun Aktif (Dapat Login)</label>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2">
                    <x-button href="{{ route('admin.employees.index') }}" variant="secondary" size="md">
                        Batal
                    </x-button>
                    <x-button type="submit" variant="primary" size="md">
                        Simpan Perubahan
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>
</x-layouts.app>

