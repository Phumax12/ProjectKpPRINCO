<x-layouts.app title="Kelola Pelanggan">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Daftar Pelanggan</h1>
            <p class="text-sm text-slate-500 mt-0.5">Kelola data akun pelanggan, kontak, dan riwayat pesanan mereka</p>
        </div>
    </div>

    <x-card class="mb-6 p-4">
        <form method="GET" action="{{ route('admin.customers.index') }}" class="flex gap-3">
            <div class="flex-1">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari berdasarkan nama, email, atau nomor telepon..."
                    class="w-full px-3 py-1.5 text-xs rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>
            <x-button type="submit" variant="secondary" size="sm">
                <x-icon name="search" class="w-3.5 h-3.5" />
                <span>Cari</span>
            </x-button>
            @if (request('search'))
                <a href="{{ route('admin.customers.index') }}" class="p-2 text-slate-400 hover:text-slate-600" title="Reset pencarian">
                    <x-icon name="x" class="w-4 h-4" />
                </a>
            @endif
        </form>
    </x-card>

    @if ($customers->isNotEmpty())
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-semibold uppercase tracking-wider">
                        <tr>
                            <th class="px-5 py-3">Nama Pelanggan</th>
                            <th class="px-5 py-3">Email</th>
                            <th class="px-5 py-3">No. Telepon / WA</th>
                            <th class="px-5 py-3 text-center">Total Pesanan</th>
                            <th class="px-5 py-3">Terdaftar Sejak</th>
                            <th class="px-5 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @foreach ($customers as $cust)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-5 py-3.5 font-bold text-slate-900 text-sm">
                                    {{ $cust->name }}
                                </td>
                                <td class="px-5 py-3.5 text-slate-600">
                                    {{ $cust->email }}
                                </td>
                                <td class="px-5 py-3.5 text-slate-600">
                                    {{ $cust->customerProfile?->phone ?? '-' }}
                                </td>
                                <td class="px-5 py-3.5 text-center font-bold text-slate-900">
                                    <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-800">
                                        {{ $cust->orders_count }} pesanan
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-slate-500">
                                    {{ $cust->created_at->format('d/m/Y') }}
                                </td>
                                <td class="px-5 py-3.5 text-center">
                                    <x-button href="{{ route('admin.customers.show', $cust) }}" variant="secondary" size="sm">
                                        Lihat Riwayat
                                    </x-button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($customers->hasPages())
                <div class="px-5 py-3 border-t border-slate-100">
                    {{ $customers->links() }}
                </div>
            @endif
        </div>
    @else
        <x-empty-state
            icon="users"
            title="Tidak ada pelanggan ditemukan"
            description="Pelanggan yang mendaftar akan tampil di daftar ini."
        />
    @endif
</x-layouts.app>

