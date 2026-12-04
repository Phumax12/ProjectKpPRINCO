<x-layouts.app :title="'Pelanggan: ' . $customer->name">
    <div class="mb-6">
        <a href="{{ route('admin.customers.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 mb-2">
            <x-icon name="arrow-left" class="w-4 h-4" />
            <span>Kembali ke Daftar Pelanggan</span>
        </a>
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">{{ $customer->name }}</h1>
                <p class="text-sm text-slate-500 mt-0.5">Riwayat lengkap transaksi dan data kontak pelanggan</p>
            </div>
        </div>
    </div>

    <!-- Customer Overview Card -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="p-5 rounded-xl bg-white border border-slate-200">
            <span class="text-xs text-slate-400 uppercase font-semibold block mb-1">Kontak & Alamat</span>
            <p class="text-sm font-semibold text-slate-900">{{ $customer->email }}</p>
            <p class="text-xs text-slate-600 mt-0.5">Telp: {{ $customer->customerProfile?->phone ?? '-' }}</p>
            <p class="text-xs text-slate-500 mt-1">{{ $customer->customerProfile?->address ?? 'Alamat belum diisi' }}</p>
        </div>

        <div class="p-5 rounded-xl bg-white border border-slate-200">
            <span class="text-xs text-slate-400 uppercase font-semibold block mb-1">Total Belanja Terverifikasi</span>
            <span class="text-2xl font-extrabold text-blue-600 block">
                Rp {{ number_format($totalSpent, 0, ',', '.') }}
            </span>
            <span class="text-[11px] text-slate-400 mt-1 block">Dari transaksi sukses non-batal</span>
        </div>

        <div class="p-5 rounded-xl bg-white border border-slate-200">
            <span class="text-xs text-slate-400 uppercase font-semibold block mb-1">Total Pesanan</span>
            <span class="text-2xl font-extrabold text-slate-900 block">
                {{ $orders->total() }} pesanan
            </span>
            <span class="text-[11px] text-slate-400 mt-1 block">Terdaftar sejak {{ $customer->created_at->format('d M Y') }}</span>
        </div>
    </div>

    <!-- Orders Table -->
    <x-card title="Riwayat Pesanan Pelanggan Ini">
        @if ($orders->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-semibold uppercase tracking-wider">
                        <tr>
                            <th class="px-5 py-3">No. Pesanan</th>
                            <th class="px-5 py-3">Layanan</th>
                            <th class="px-5 py-3">Tanggal</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3">Pembayaran</th>
                            <th class="px-5 py-3 text-right">Total</th>
                            <th class="px-5 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @foreach ($orders as $order)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3 font-mono font-bold text-slate-900">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-600 hover:text-blue-800">
                                        #{{ $order->order_number }}
                                    </a>
                                </td>
                                <td class="px-5 py-3">
                                    @foreach ($order->items as $item)
                                        <div>{{ $item->service_name_snapshot }}</div>
                                    @endforeach
                                </td>
                                <td class="px-5 py-3 text-slate-500 whitespace-nowrap">
                                    {{ $order->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-5 py-3 whitespace-nowrap">
                                    <x-status-badge :status="$order->status" type="order" />
                                </td>
                                <td class="px-5 py-3 whitespace-nowrap">
                                    <x-status-badge :status="$order->payment_status" type="payment" />
                                </td>
                                <td class="px-5 py-3 text-right font-bold text-slate-900 whitespace-nowrap">
                                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-3 text-center whitespace-nowrap">
                                    <x-button href="{{ route('admin.orders.show', $order) }}" variant="secondary" size="sm">
                                        Lihat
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
        @else
            <p class="text-xs text-slate-500 text-center py-6">Pelanggan ini belum pernah melakukan pemesanan.</p>
        @endif
    </x-card>
</x-layouts.app>

