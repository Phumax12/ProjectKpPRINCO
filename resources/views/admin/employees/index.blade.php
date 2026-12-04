<x-layouts.app title="Kelola Akun Pegawai">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Akun Pegawai Percetakan</h1>
            <p class="text-sm text-slate-500 mt-0.5">Kelola akses staf operasional yang menangani pesanan dan stok</p>
        </div>
        <div>
            <x-button href="{{ route('admin.employees.create') }}" variant="primary" size="md">
                <x-icon name="plus" class="w-4 h-4" />
                <span>Tambah Pegawai Baru</span>
            </x-button>
        </div>
    </div>

    @if ($employees->isNotEmpty())
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-semibold uppercase tracking-wider">
                        <tr>
                            <th class="px-5 py-3">Nama Pegawai</th>
                            <th class="px-5 py-3">Alamat Email</th>
                            <th class="px-5 py-3">Login Terakhir</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @foreach ($employees as $emp)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-5 py-3.5 font-bold text-slate-900 text-sm">
                                    {{ $emp->name }}
                                </td>
                                <td class="px-5 py-3.5 text-slate-600">
                                    {{ $emp->email }}
                                </td>
                                <td class="px-5 py-3.5 text-slate-500 whitespace-nowrap">
                                    {{ $emp->last_login_at?->format('d/m/Y H:i') ?? 'Belum pernah login' }}
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    @if ($emp->is_active)
                                        <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 font-semibold">Aktif</span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full bg-rose-50 text-rose-700 border border-rose-200 font-semibold">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-center">
                                    <x-button href="{{ route('admin.employees.edit', $emp) }}" variant="secondary" size="sm">
                                        Edit / Atur Akses
                                    </x-button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($employees->hasPages())
                <div class="px-5 py-3 border-t border-slate-100">
                    {{ $employees->links() }}
                </div>
            @endif
        </div>
    @else
        <x-empty-state
            icon="users"
            title="Belum ada akun pegawai"
            description="Tambahkan staf operasional untuk membantu pengelolaan pesanan dan stok."
        >
            <x-button href="{{ route('admin.employees.create') }}" variant="primary" size="sm">
                Tambah Pegawai Baru
            </x-button>
        </x-empty-state>
    @endif
</x-layouts.app>

