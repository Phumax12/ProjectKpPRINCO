<x-layouts.app title="Antrean Pesanan Pegawai">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Antrean Pesanan Percetakan</h1>
            <p class="text-sm text-slate-500 mt-0.5">Daftar seluruh pesanan yang perlu diproduksi, diselesaikan, atau diserahkan</p>
        </div>
    </div>

    <!-- Filters -->
    <x-card class="mb-6 p-4">
        <form method="GET" action="{{ route('employee.orders.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="No. pesanan atau nama pelanggan..."
                    class="w-full px-3 py-1.5 text-xs rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>
            <div>
                <select name="status" class="w-full px-3 py-1.5 text-xs rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Semua Status Pesanan --</option>
                    <option value="menunggu" {{ request('status') === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option value="diproses" {{ request('status') === 'diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="diambil" {{ request('status') === 'diambil' ? 'selected' : '' }}>Diambil</option>
                </select>
            </div>
            <div>
                <select name="payment_status" class="w-full px-3 py-1.5 text-xs rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Semua Status Pembayaran --</option>
                    <option value="belum_dibayar" {{ request('payment_status') === 'belum_dibayar' ? 'selected' : '' }}>Belum Dibayar</option>
                    <option value="menunggu_verifikasi" {{ request('payment_status') === 'menunggu_verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                    <option value="terverifikasi" {{ request('payment_status') === 'terverifikasi' ? 'selected' : '' }}>Terverifikasi</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <x-button type="submit" variant="secondary" size="sm" class="w-full">
                    <x-icon name="filter" class="w-3.5 h-3.5" />
                    <span>Filter</span>
                </x-button>
                @if (request()->hasAny(['search', 'status', 'payment_status']))
                    <a href="{{ route('employee.orders.index') }}" class="p-1.5 text-slate-400 hover:text-slate-600" title="Reset filter">
                        <x-icon name="x" class="w-4 h-4" />
                    </a>
                @endif
            </div>
        </form>
    </x-card>

    @if ($orders->isNotEmpty())
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-semibold uppercase tracking-wider">
                        <tr>
                            <th class="px-5 py-3">No. Pesanan</th>
                            <th class="px-5 py-3">Pelanggan</th>
                            <th class="px-5 py-3">Layanan</th>
                            <th class="px-5 py-3">Waktu Masuk</th>
                            <th class="px-5 py-3">Status Pesanan</th>
                            <th class="px-5 py-3">Pembayaran</th>
                            <th class="px-5 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @foreach ($orders as $order)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-5 py-3.5 font-mono font-bold text-slate-900 whitespace-nowrap">
                                    <a href="{{ route('employee.orders.show', $order) }}" class="text-blue-600 hover:text-blue-800">
                                        #{{ $order->order_number }}
                                    </a>
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap font-medium text-slate-900">
                                    {{ $order->user?->name ?? 'Pelanggan' }}
                                </td>
                                <td class="px-5 py-3.5">
                                    @foreach ($order->items as $item)
                                        <div>{{ $item->service_name_snapshot }} ({{ $item->page_count }} hal &times; {{ $item->quantity }})</div>
                                    @endforeach
                                </td>
                                <td class="px-5 py-3.5 text-slate-500 whitespace-nowrap">
                                    {{ $order->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <x-status-badge :status="$order->status" type="order" />
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <x-status-badge :status="$order->payment_status" type="payment" />
                                </td>
                                <td class="px-5 py-3.5 text-center whitespace-nowrap">
                                    <x-button href="{{ route('employee.orders.show', $order) }}" variant="secondary" size="sm">
                                        Periksa & Kerjakan
                                    </x-button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($orders->hasPages())
                <div class="px-5 py-3 border-t border-slate-100">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>
    @else
        <x-empty-state
            icon="package"
            title="Tidak ada pesanan dalam antrean"
            description="Semua pesanan telah diproses atau tidak ada pesanan baru."
        />
    @endif
</x-layouts.app>

