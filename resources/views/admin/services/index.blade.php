<x-layouts.app title="Kelola Layanan & Harga">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Katalog Layanan & Tarif</h1>
            <p class="text-sm text-slate-500 mt-0.5">Kelola jenis layanan cetak, harga dasar, opsi spesifikasi, dan bahan baku</p>
        </div>
        <div>
            <x-button href="{{ route('admin.services.create') }}" variant="primary" size="md">
                <x-icon name="plus" class="w-4 h-4" />
                <span>Tambah Layanan Baru</span>
            </x-button>
        </div>
    </div>

    @if ($services->isNotEmpty())
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-semibold uppercase tracking-wider">
                        <tr>
                            <th class="px-5 py-3">Nama Layanan</th>
                            <th class="px-5 py-3">Kategori</th>
                            <th class="px-5 py-3">Satuan</th>
                            <th class="px-5 py-3 text-right">Tarif Dasar</th>
                            <th class="px-5 py-3 text-center">Jumlah Opsi</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @foreach ($services as $srv)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-5 py-3.5">
                                    <div class="font-bold text-slate-900 text-sm">{{ $srv->name }}</div>
                                    <div class="text-[11px] text-slate-400 max-w-xs truncate">{{ $srv->description }}</div>
                                </td>
                                <td class="px-5 py-3.5 uppercase font-semibold text-slate-600 whitespace-nowrap">
                                    {{ $srv->category }}
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    per {{ $srv->unit }}
                                </td>
                                <td class="px-5 py-3.5 text-right font-bold text-blue-600 text-sm whitespace-nowrap">
                                    Rp {{ number_format($srv->base_price, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-3.5 text-center whitespace-nowrap">
                                    <span class="px-2 py-0.5 rounded-full bg-slate-100 font-semibold text-slate-700">
                                        {{ $srv->options->count() }} opsi
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    @if ($srv->is_active)
                                        <span class="px-2.5 py-0.5 text-xs rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 font-semibold">Aktif</span>
                                    @else
                                        <span class="px-2.5 py-0.5 text-xs rounded-full bg-slate-100 text-slate-600 border border-slate-200">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-center whitespace-nowrap">
                                    <x-button href="{{ route('admin.services.edit', $srv) }}" variant="secondary" size="sm">
                                        Kelola Opsi & Harga
                                    </x-button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($services->hasPages())
                <div class="px-5 py-3 border-t border-slate-100">
                    {{ $services->links() }}
                </div>
            @endif
        </div>
    @else
        <x-empty-state
            icon="printer"
            title="Belum ada data layanan"
            description="Tambahkan layanan percetakan pertama Anda untuk mulai beroperasi."
        >
            <x-button href="{{ route('admin.services.create') }}" variant="primary" size="sm">
                Tambah Layanan Baru
            </x-button>
        </x-empty-state>
    @endif
</x-layouts.app>

