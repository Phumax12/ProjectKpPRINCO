<x-layouts.app title="Riwayat Pesanan Saya">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Pesanan Saya</h1>
            <p class="text-sm text-slate-500 mt-0.5">Daftar semua pesanan cetak dan fotokopi yang telah Anda buat</p>
        </div>
        <div>
            <x-button href="{{ route('customer.orders.create') }}" variant="primary" size="md">
                <x-icon name="plus" class="w-4 h-4" />
                <span>Buat Pesanan Baru</span>
            </x-button>
        </div>
    </div>

    <!-- Filter Bar -->
    <x-card class="mb-6 p-4">
        <form method="GET" action="{{ route('customer.orders.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nomor pesanan..."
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
                    <a href="{{ route('customer.orders.index') }}" class="p-1.5 text-slate-400 hover:text-slate-600" title="Reset filter">
                        <x-icon name="x" class="w-4 h-4" />
                    </a>
                @endif
            </div>
        </form>
    </x-card>

    <!-- Orders Table (Desktop) / Cards (Mobile) -->
    @if ($orders->isNotEmpty())
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-xs">
            <!-- Desktop Table -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-semibold uppercase tracking-wider">
                        <tr>
                            <th class="px-5 py-3">No. Pesanan</th>
                            <th class="px-5 py-3">Layanan</th>
                            <th class="px-5 py-3">Tanggal</th>
                            <th class="px-5 py-3">Status Pesanan</th>
                            <th class="px-5 py-3">Pembayaran</th>
                            <th class="px-5 py-3 text-right">Total</th>
                            <th class="px-5 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @foreach ($orders as $order)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-5 py-3.5 font-mono font-bold text-slate-900">
                                    <a href="{{ route('customer.orders.show', $order) }}" class="text-blue-600 hover:text-blue-800">
                                        #{{ $order->order_number }}
                                    </a>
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
                                    <div class="flex items-center justify-center gap-1.5">
                                        @if ($order->payment_status === 'belum_dibayar' || $order->payment_status === 'ditolak')
                                            <a href="{{ route('customer.payments.create', $order) }}" class="px-2.5 py-1 text-xs font-semibold rounded bg-blue-50 text-blue-700 hover:bg-blue-100">
                                                Bayar
                                            </a>
                                        @endif
                                        <a href="{{ route('customer.orders.show', $order) }}" class="p-1 text-slate-500 hover:text-slate-800" title="Lihat detail">
                                            <x-icon name="eye" class="w-4 h-4" />
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Mobile Cards -->
            <div class="md:hidden divide-y divide-slate-100">
                @foreach ($orders as $order)
                    <div class="p-4 space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="font-mono text-xs font-bold text-slate-900">#{{ $order->order_number }}</span>
                            <span class="text-[11px] text-slate-400">{{ $order->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                        <div class="flex flex-wrap gap-1.5">
                            <x-status-badge :status="$order->status" type="order" />
                            <x-status-badge :status="$order->payment_status" type="payment" />
                        </div>
                        <div class="text-xs text-slate-700">
                            @foreach ($order->items as $item)
                                <span>{{ $item->service_name_snapshot }} ({{ $item->page_count }} hal &times; {{ $item->quantity }})</span>
                            @endforeach
                        </div>
                        <div class="flex items-center justify-between pt-2">
                            <span class="text-sm font-bold text-slate-900">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                            <div class="flex gap-2">
                                @if ($order->payment_status === 'belum_dibayar' || $order->payment_status === 'ditolak')
                                    <x-button href="{{ route('customer.payments.create', $order) }}" variant="primary" size="sm">
                                        Bayar
                                    </x-button>
                                @endif
                                <x-button href="{{ route('customer.orders.show', $order) }}" variant="secondary" size="sm">
                                    Detail
                                </x-button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if ($orders->hasPages())
                <div class="px-5 py-3 border-t border-slate-100">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>
    @else
        <x-empty-state
            icon="file-text"
            title="Tidak ada pesanan ditemukan"
            description="Tidak ada pesanan yang sesuai dengan filter atau Anda belum membuat pesanan."
        >
            <x-button href="{{ route('customer.orders.create') }}" variant="primary" size="sm">
                Buat Pesanan Sekarang
            </x-button>
        </x-empty-state>
    @endif
</x-layouts.app>

