<x-layouts.app title="Kelola Pesanan">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Semua Pesanan</h1>
            <p class="text-sm text-slate-500 mt-0.5">Kelola antrean dan status seluruh pesanan pelanggan</p>
        </div>
    </div>

    <!-- Filters -->
    <x-card class="mb-6 p-4">
        <form method="GET" action="{{ route('admin.orders.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="No. pesanan, nama, email..."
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
                    <option value="batal" {{ request('status') === 'batal' ? 'selected' : '' }}>Batal</option>
                </select>
            </div>
            <div>
                <select name="payment_status" class="w-full px-3 py-1.5 text-xs rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Semua Status Pembayaran --</option>
                    <option value="belum_dibayar" {{ request('payment_status') === 'belum_dibayar' ? 'selected' : '' }}>Belum Dibayar</option>
                    <option value="menunggu_verifikasi" {{ request('payment_status') === 'menunggu_verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                    <option value="terverifikasi" {{ request('payment_status') === 'terverifikasi' ? 'selected' : '' }}>Terverifikasi</option>
                    <option value="ditolak" {{ request('payment_status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <x-button type="submit" variant="secondary" size="sm" class="w-full">
                    <x-icon name="filter" class="w-3.5 h-3.5" />
                    <span>Filter</span>
                </x-button>
                @if (request()->hasAny(['search', 'status', 'payment_status']))
                    <a href="{{ route('admin.orders.index') }}" class="p-1.5 text-slate-400 hover:text-slate-600" title="Reset filter">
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
                            <th class="px-5 py-3">Layanan & Item</th>
                            <th class="px-5 py-3">Waktu</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3">Pembayaran</th>
                            <th class="px-5 py-3 text-right">Total</th>
                            <th class="px-5 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @foreach ($orders as $order)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-5 py-3.5 font-mono font-bold text-slate-900 whitespace-nowrap">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-600 hover:text-blue-800">
                                        #{{ $order->order_number }}
                                    </a>
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <div class="font-medium text-slate-900">{{ $order->user?->name ?? 'Anonim' }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $order->user?->email }}</div>
                                </td>
                                <td class="px-5 py-3.5">
                                    @foreach ($order->items as $item)
                                        <div class="font-medium text-slate-800">{{ $item->service_name_snapshot }}</div>
                                        <div class="text-[11px] text-slate-400">{{ $item->page_count }} hal &times; {{ $item->quantity }} set</div>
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
                                <td class="px-5 py-3.5 text-right font-bold text-slate-900 whitespace-nowrap">
                                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-3.5 text-center whitespace-nowrap">
                                    <x-button href="{{ route('admin.orders.show', $order) }}" variant="secondary" size="sm">
                                        Buka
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
            title="Tidak ada pesanan ditemukan"
            description="Tidak ada pesanan yang sesuai dengan kriteria filter saat ini."
        />
    @endif
</x-layouts.app>

