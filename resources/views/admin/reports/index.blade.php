<x-layouts.app title="Laporan & Statistik Bisnis">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Laporan & Analitik Operasional</h1>
            <p class="text-sm text-slate-500 mt-0.5">Analisis pendapatan riil, pergerakan stok, dan performa layanan percetakan</p>
        </div>
    </div>

    <!-- Date Range Filter -->
    <x-card class="mb-6 p-4">
        <form method="GET" action="{{ route('admin.reports.index') }}" class="flex flex-wrap items-center gap-3">
            <div class="flex items-center gap-2 text-xs">
                <span class="text-slate-600 font-semibold">Periode:</span>
                <input
                    type="date"
                    name="start_date"
                    value="{{ $startDate }}"
                    class="px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                <span class="text-slate-400">s/d</span>
                <input
                    type="date"
                    name="end_date"
                    value="{{ $endDate }}"
                    class="px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>
            <x-button type="submit" variant="primary" size="sm">
                <x-icon name="filter" class="w-3.5 h-3.5" />
                <span>Terapkan Periode</span>
            </x-button>
            <a href="{{ route('admin.reports.index') }}" class="text-xs text-slate-500 hover:text-slate-800 ml-auto">
                Reset ke 30 Hari Terakhir
            </a>
        </form>
    </x-card>

    <!-- Revenue Breakdown Cards (Clear Definitions) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="p-5 rounded-xl bg-white border border-slate-200 shadow-xs">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 block mb-1">Pendapatan Terverifikasi</span>
            <div class="text-2xl font-extrabold text-emerald-600">
                Rp {{ number_format($verifiedRevenue, 0, ',', '.') }}
            </div>
            <span class="text-[11px] text-slate-400 mt-1 block">Dana sah diterima & disetujui</span>
        </div>

        <div class="p-5 rounded-xl bg-white border border-slate-200 shadow-xs">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 block mb-1">Menunggu Verifikasi</span>
            <div class="text-2xl font-extrabold text-amber-600">
                Rp {{ number_format($pendingVerificationRevenue, 0, ',', '.') }}
            </div>
            <span class="text-[11px] text-slate-400 mt-1 block">Bukti diunggah, belum diverifikasi</span>
        </div>

        <div class="p-5 rounded-xl bg-white border border-slate-200 shadow-xs">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 block mb-1">Pesanan Belum Dibayar</span>
            <div class="text-2xl font-extrabold text-slate-700">
                Rp {{ number_format($unpaidRevenue, 0, ',', '.') }}
            </div>
            <span class="text-[11px] text-slate-400 mt-1 block">Pesanan aktif belum transfer</span>
        </div>

        <div class="p-5 rounded-xl bg-white border border-slate-200 shadow-xs">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 block mb-1">Total Pesanan Periode Ini</span>
            <div class="text-2xl font-extrabold text-slate-900">
                {{ $totalOrdersCount }}
            </div>
            <span class="text-[11px] text-slate-400 mt-1 block">{{ $completedOrdersCount }} selesai &bull; {{ $cancelledOrdersCount }} dibatalkan</span>
        </div>
    </div>

    <!-- Daily Trend Visual & Table -->
    <div class="mb-6">
        <x-card title="Tren Penjualan Harian" subtitle="Berdasarkan transaksi yang terverifikasi dan tidak dibatalkan">
            @if ($dailySales->isNotEmpty())
                <!-- Bar Chart Representation using real DB values -->
                @php
                    $maxRevenue = $dailySales->max('daily_revenue') ?: 1;
                @endphp
                <div class="mb-6 pt-4">
                    <div class="h-40 flex items-end gap-2 border-b border-slate-200 pb-2 overflow-x-auto">
                        @foreach ($dailySales as $day)
                            @php
                                $heightPct = max(8, round(($day->daily_revenue / $maxRevenue) * 100));
                            @endphp
                            <div class="flex-1 min-w-[36px] flex flex-col items-center gap-1 group">
                                <div class="text-[9px] text-slate-500 font-semibold opacity-0 group-hover:opacity-100 transition-opacity">
                                    Rp {{ number_format($day->daily_revenue / 1000, 0) }}k
                                </div>
                                <div
                                    class="w-full bg-blue-600 rounded-t-sm hover:bg-blue-700 transition-all duration-150"
                                    style="height: {{ $heightPct }}%;"
                                    title="{{ Carbon\Carbon::parse($day->order_date)->format('d M Y') }}: Rp {{ number_format($day->daily_revenue, 0, ',', '.') }} ({{ $day->total_orders }} pesanan)"
                                ></div>
                                <span class="text-[10px] text-slate-400 whitespace-nowrap">
                                    {{ Carbon\Carbon::parse($day->order_date)->format('d/m') }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Table Breakdown -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 uppercase font-semibold">
                            <tr>
                                <th class="px-4 py-2.5">Tanggal</th>
                                <th class="px-4 py-2.5 text-center">Jumlah Pesanan</th>
                                <th class="px-4 py-2.5 text-right">Pendapatan Sah (Terverifikasi)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @foreach ($dailySales as $day)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-2 font-medium">{{ Carbon\Carbon::parse($day->order_date)->format('d F Y') }}</td>
                                    <td class="px-4 py-2 text-center">{{ $day->total_orders }} pesanan</td>
                                    <td class="px-4 py-2 text-right font-bold text-blue-600">Rp {{ number_format($day->daily_revenue, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <x-empty-state
                    icon="bar-chart-2"
                    title="Tidak ada transaksi pada periode ini"
                    description="Pilih rentang tanggal lain untuk melihat data laporan penjualan."
                />
            @endif
        </x-card>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Top Selling Services -->
        <x-card title="Layanan Paling Sering Dipesan" subtitle="Diurutkan berdasarkan total kuantitas pemesanan">
            @if ($topServices->isNotEmpty())
                <div class="divide-y divide-slate-100 text-xs">
                    @foreach ($topServices as $idx => $ts)
                        <div class="py-3 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-6 h-6 rounded-full bg-slate-100 text-slate-700 font-bold flex items-center justify-center text-xs">
                                    {{ $idx + 1 }}
                                </div>
                                <div>
                                    <span class="font-bold text-slate-900 block text-sm">{{ $ts->service_name_snapshot }}</span>
                                    <span class="text-slate-500">{{ $ts->total_qty }} set dipesan</span>
                                </div>
                            </div>
                            <span class="font-bold text-slate-900 text-sm">
                                Rp {{ number_format($ts->total_amount, 0, ',', '.') }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-slate-500 py-6 text-center">Belum ada data layanan pada periode ini.</p>
            @endif
        </x-card>

        <!-- Inventory Movements Summary -->
        <x-card title="Ringkasan Pergerakan Inventori" subtitle="Total pemakaian dan pemasukan bahan pada periode terpilih">
            <div class="space-y-4 text-xs">
                <div class="p-4 rounded-lg bg-slate-50 border border-slate-200 flex items-center justify-between">
                    <div>
                        <span class="font-bold text-slate-900 block text-sm">Total Bahan Masuk</span>
                        <span class="text-slate-500">Pemasukan stok baru dari supplier</span>
                    </div>
                    <span class="text-base font-extrabold text-emerald-600">+{{ $movementStats['in'] }} unit/lembar</span>
                </div>

                <div class="p-4 rounded-lg bg-slate-50 border border-slate-200 flex items-center justify-between">
                    <div>
                        <span class="font-bold text-slate-900 block text-sm">Total Bahan Keluar (Produksi)</span>
                        <span class="text-slate-500">Pemakaian langsung untuk pesanan cetak</span>
                    </div>
                    <span class="text-base font-extrabold text-rose-600">-{{ $movementStats['out'] }} unit/lembar</span>
                </div>

                <div class="p-4 rounded-lg bg-slate-50 border border-slate-200 flex items-center justify-between">
                    <div>
                        <span class="font-bold text-slate-900 block text-sm">Penyesuaian Fisik (Opname)</span>
                        <span class="text-slate-500">Koreksi stok manual tercatat</span>
                    </div>
                    <span class="text-base font-bold text-slate-700">{{ $movementStats['adjustments'] }} kali</span>
                </div>
            </div>
        </x-card>
    </div>

    <!-- Employee Activities Summary -->
    <x-card title="Aktivitas Staf Pegawai" subtitle="Jumlah tindakan operasional yang ditangani pegawai dalam periode ini">
        @if ($employeeActivities->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                @foreach ($employeeActivities as $ea)
                    <div class="p-4 rounded-lg bg-white border border-slate-200">
                        <h4 class="text-sm font-bold text-slate-900">{{ $ea->user?->name ?? 'Pegawai' }}</h4>
                        <p class="text-xs text-slate-500 mb-2">{{ $ea->user?->email }}</p>
                        <span class="text-lg font-extrabold text-blue-600">{{ $ea->total_actions }} tindakan</span>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-xs text-slate-500 text-center py-4">Belum ada rekaman tindakan pegawai pada periode ini.</p>
        @endif
    </x-card>
</x-layouts.app>

