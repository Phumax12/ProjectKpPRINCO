<x-layouts.app title="Admin Dashboard">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Dashboard Administrator</h1>
            <p class="text-sm text-slate-500 mt-0.5">Ringkasan operasional percetakan, transaksi, dan stok bahan</p>
        </div>
        <div class="flex items-center gap-2">
            <x-button href="{{ route('admin.orders.index') }}" variant="secondary" size="sm">
                Semua Pesanan
            </x-button>
            <x-button href="{{ route('admin.reports.index') }}" variant="primary" size="sm">
                <x-icon name="bar-chart-2" class="w-4 h-4" />
                <span>Lihat Laporan</span>
            </x-button>
        </div>
    </div>

    <!-- Alert Banners: Pending Payments & Low Stock -->
    @if ($pendingPaymentsCount > 0)
        <div class="mb-6 p-4 rounded-xl bg-amber-50 border border-amber-200 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                    <x-icon name="alert-triangle" class="w-5 h-5" />
                </div>
                <div>
                    <h4 class="text-sm font-bold text-amber-900">Ada {{ $pendingPaymentsCount }} Pembayaran Menunggu Verifikasi</h4>
                    <p class="text-xs text-amber-700 mt-0.5">Periksa bukti transfer dan cocokkan dengan rekening sebelum memproses pesanan.</p>
                </div>
            </div>
            <x-button href="{{ route('admin.payments.index') }}" variant="primary" size="sm" class="shrink-0 bg-amber-600 hover:bg-amber-700 focus:ring-amber-500">
                Periksa Sekarang
            </x-button>
        </div>
    @endif

    @if ($lowStockItems->isNotEmpty())
        <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200">
            <div class="flex items-center justify-between gap-2 mb-2">
                <div class="flex items-center gap-2 text-rose-800 font-bold text-xs uppercase tracking-wider">
                    <x-icon name="alert-circle" class="w-4 h-4 text-rose-600" />
                    <span>Peringatan Stok Kritis ({{ $lowStockItems->count() }} item mencapai atau di bawah batas minimum)</span>
                </div>
                <a href="{{ route('admin.inventory.index', ['low_stock' => 1]) }}" class="text-xs font-semibold text-rose-700 hover:text-rose-900">
                    Kelola Stok &rarr;
                </a>
            </div>
            <div class="flex flex-wrap gap-2">
                @foreach ($lowStockItems as $lItem)
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs rounded-lg bg-white border border-rose-200 text-rose-800 font-medium">
                        <strong>{{ $lItem->name }}</strong>: {{ $lItem->current_stock }} {{ $lItem->unit }} (Min: {{ $lItem->min_stock }})
                    </span>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Revenue & Sales Statistics Cards (Real Data) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="p-5 rounded-xl bg-white border border-slate-200 shadow-xs">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 block mb-1">Pendapatan Terverifikasi</span>
            <div class="text-2xl font-extrabold text-blue-600">
                Rp {{ number_format($totalSalesVerified, 0, ',', '.') }}
            </div>
            <span class="text-[11px] text-slate-400 mt-1 block">Dana nyata dari pesanan terverifikasi</span>
        </div>

        <div class="p-5 rounded-xl bg-white border border-slate-200 shadow-xs">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 block mb-1">Penjualan Hari Ini</span>
            <div class="text-2xl font-extrabold text-emerald-600">
                Rp {{ number_format($salesToday, 0, ',', '.') }}
            </div>
            <span class="text-[11px] text-slate-400 mt-1 block">Transaksi hari ini</span>
        </div>

        <div class="p-5 rounded-xl bg-white border border-slate-200 shadow-xs">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 block mb-1">Pesanan Menunggu & Proses</span>
            <div class="text-2xl font-extrabold text-amber-600">
                {{ $statusCounts['menunggu'] + $statusCounts['diproses'] }}
            </div>
            <span class="text-[11px] text-slate-400 mt-1 block">{{ $statusCounts['menunggu'] }} menunggu, {{ $statusCounts['diproses'] }} diproses</span>
        </div>

        <div class="p-5 rounded-xl bg-white border border-slate-200 shadow-xs">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 block mb-1">Pelanggan Terdaftar</span>
            <div class="text-2xl font-extrabold text-slate-900">
                {{ $totalCustomers }}
            </div>
            <span class="text-[11px] text-slate-400 mt-1 block">Akun pelanggan aktif</span>
        </div>
    </div>

    <!-- Status Grid Breakdown -->
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 mb-8">
        <div class="p-3.5 rounded-lg bg-amber-50/70 border border-amber-200 text-center">
            <span class="text-[11px] font-bold text-amber-800 uppercase block">Menunggu</span>
            <span class="text-xl font-extrabold text-amber-900 mt-0.5 block">{{ $statusCounts['menunggu'] }}</span>
        </div>
        <div class="p-3.5 rounded-lg bg-blue-50/70 border border-blue-200 text-center">
            <span class="text-[11px] font-bold text-blue-800 uppercase block">Diproses</span>
            <span class="text-xl font-extrabold text-blue-900 mt-0.5 block">{{ $statusCounts['diproses'] }}</span>
        </div>
        <div class="p-3.5 rounded-lg bg-emerald-50/70 border border-emerald-200 text-center">
            <span class="text-[11px] font-bold text-emerald-800 uppercase block">Selesai</span>
            <span class="text-xl font-extrabold text-emerald-900 mt-0.5 block">{{ $statusCounts['selesai'] }}</span>
        </div>
        <div class="p-3.5 rounded-lg bg-slate-100 border border-slate-200 text-center">
            <span class="text-[11px] font-bold text-slate-700 uppercase block">Diambil</span>
            <span class="text-xl font-extrabold text-slate-800 mt-0.5 block">{{ $statusCounts['diambil'] }}</span>
        </div>
        <div class="p-3.5 rounded-lg bg-rose-50/70 border border-rose-200 text-center col-span-2 sm:col-span-1">
            <span class="text-[11px] font-bold text-rose-800 uppercase block">Batal</span>
            <span class="text-xl font-extrabold text-rose-900 mt-0.5 block">{{ $statusCounts['batal'] }}</span>
        </div>
    </div>

    <!-- Recent Orders Section -->
    <x-card title="Pesanan Terbaru" subtitle="Daftar pesanan cetak yang baru masuk">
        @if ($recentOrders->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-semibold uppercase tracking-wider">
                        <tr>
                            <th class="px-4 py-2.5">No. Pesanan</th>
                            <th class="px-4 py-2.5">Pelanggan</th>
                            <th class="px-4 py-2.5">Layanan</th>
                            <th class="px-4 py-2.5">Status Pesanan</th>
                            <th class="px-4 py-2.5">Pembayaran</th>
                            <th class="px-4 py-2.5 text-right">Total</th>
                            <th class="px-4 py-2.5 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @foreach ($recentOrders as $order)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-4 py-3 font-mono font-bold text-slate-900 whitespace-nowrap">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-600 hover:text-blue-800">
                                        #{{ $order->order_number }}
                                    </a>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="font-medium text-slate-900">{{ $order->user?->name ?? 'Anonim' }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $order->user?->email }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    @foreach ($order->items as $item)
                                        <div class="font-medium text-slate-800">{{ $item->service_name_snapshot }}</div>
                                    @endforeach
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <x-status-badge :status="$order->status" type="order" />
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <x-status-badge :status="$order->payment_status" type="payment" />
                                </td>
                                <td class="px-4 py-3 text-right font-bold text-slate-900 whitespace-nowrap">
                                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-center whitespace-nowrap">
                                    <x-button href="{{ route('admin.orders.show', $order) }}" variant="secondary" size="sm">
                                        Buka
                                    </x-button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <x-empty-state
                icon="package"
                title="Belum ada pesanan"
                description="Pesanan dari pelanggan akan muncul di sini secara otomatis."
            />
        @endif
    </x-card>
</x-layouts.app>

