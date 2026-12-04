<x-layouts.app title="Dashboard Operasional Pegawai">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Dashboard Operasional Percetakan</h1>
            <p class="text-sm text-slate-500 mt-0.5">Antrean produksi cetak, verifikasi bukti pembayaran, dan pengecekan stok</p>
        </div>
        <div class="flex items-center gap-2">
            <x-button href="{{ route('employee.orders.index') }}" variant="primary" size="sm">
                <span>Lihat Semua Antrean</span>
            </x-button>
        </div>
    </div>

    <!-- Alert Banners -->
    @if ($pendingPaymentsCount > 0)
        <div class="mb-6 p-4 rounded-xl bg-amber-50 border border-amber-200 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                    <x-icon name="alert-triangle" class="w-5 h-5" />
                </div>
                <div>
                    <h4 class="text-sm font-bold text-amber-900">{{ $pendingPaymentsCount }} Bukti Pembayaran Perlu Diperiksa</h4>
                    <p class="text-xs text-amber-700 mt-0.5">Periksa bukti transfer pelanggan sebelum mencetak dokumen.</p>
                </div>
            </div>
            <x-button href="{{ route('employee.payments.index') }}" variant="primary" size="sm" class="shrink-0 bg-amber-600 hover:bg-amber-700">
                Periksa Bukti
            </x-button>
        </div>
    @endif

    @if ($lowStockItems->isNotEmpty())
        <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200">
            <div class="flex items-center justify-between gap-2 mb-2">
                <div class="flex items-center gap-2 text-rose-800 font-bold text-xs uppercase tracking-wider">
                    <x-icon name="alert-circle" class="w-4 h-4 text-rose-600" />
                    <span>Peringatan Stok Kritis ({{ $lowStockItems->count() }} item menipis)</span>
                </div>
                <a href="{{ route('employee.inventory.index', ['low_stock' => 1]) }}" class="text-xs font-semibold text-rose-700 hover:text-rose-900">
                    Buka Inventori &rarr;
                </a>
            </div>
            <div class="flex flex-wrap gap-2">
                @foreach ($lowStockItems as $lItem)
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs rounded-lg bg-white border border-rose-200 text-rose-800 font-medium">
                        <strong>{{ $lItem->name }}</strong>: {{ $lItem->current_stock }} {{ $lItem->unit }}
                    </span>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Operasional Counters -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="p-5 rounded-xl bg-white border border-slate-200 shadow-xs">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 block mb-1">Menunggu Diproses</span>
            <div class="text-2xl font-extrabold text-amber-600">{{ $waitingCount }}</div>
            <span class="text-[11px] text-slate-400 mt-1 block">Pesanan baru yang siap dikerjakan</span>
        </div>

        <div class="p-5 rounded-xl bg-white border border-slate-200 shadow-xs">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 block mb-1">Sedang Dalam Mesin / Cetak</span>
            <div class="text-2xl font-extrabold text-blue-600">{{ $processingCount }}</div>
            <span class="text-[11px] text-slate-400 mt-1 block">Pesanan dalam pengerjaan</span>
        </div>

        <div class="p-5 rounded-xl bg-white border border-slate-200 shadow-xs">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 block mb-1">Selesai Hari Ini</span>
            <div class="text-2xl font-extrabold text-emerald-600">{{ $completedTodayCount }}</div>
            <span class="text-[11px] text-slate-400 mt-1 block">Pesanan siap diambil pelanggan</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Waiting Orders Queue -->
        <x-card title="Antrean Pesanan Menunggu" subtitle="Pesanan yang baru masuk dan menunggu mulai pengerjaan">
            @if ($waitingOrders->isNotEmpty())
                <div class="divide-y divide-slate-100">
                    @foreach ($waitingOrders as $order)
                        <div class="py-3 flex items-center justify-between gap-3 text-xs">
                            <div>
                                <div class="flex items-center gap-2 mb-1">
                                    <a href="{{ route('employee.orders.show', $order) }}" class="font-mono font-bold text-blue-600 hover:text-blue-800">
                                        #{{ $order->order_number }}
                                    </a>
                                    <x-status-badge :status="$order->payment_status" type="payment" />
                                </div>
                                <p class="font-medium text-slate-800">{{ $order->user?->name }}</p>
                                <p class="text-slate-500 text-[11px]">
                                    @foreach ($order->items as $i)
                                        {{ $i->service_name_snapshot }} ({{ $i->page_count }} hal &times; {{ $i->quantity }})
                                    @endforeach
                                </p>
                            </div>

                            <x-button href="{{ route('employee.orders.show', $order) }}" variant="secondary" size="sm">
                                Periksa & Mulai
                            </x-button>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-slate-500 py-6 text-center">Tidak ada antrean pesanan menunggu.</p>
            @endif
        </x-card>

        <!-- In-Progress Orders -->
        <x-card title="Sedang Diproses" subtitle="Pekerjaan cetak yang sedang berlangsung">
            @if ($processingOrders->isNotEmpty())
                <div class="divide-y divide-slate-100">
                    @foreach ($processingOrders as $order)
                        <div class="py-3 flex items-center justify-between gap-3 text-xs">
                            <div>
                                <div class="flex items-center gap-2 mb-1">
                                    <a href="{{ route('employee.orders.show', $order) }}" class="font-mono font-bold text-blue-600 hover:text-blue-800">
                                        #{{ $order->order_number }}
                                    </a>
                                    <span class="text-[10px] text-slate-400">Mulai: {{ $order->processed_at?->format('H:i') }}</span>
                                </div>
                                <p class="font-medium text-slate-800">{{ $order->user?->name }}</p>
                                <p class="text-slate-500 text-[11px]">
                                    @foreach ($order->items as $i)
                                        {{ $i->service_name_snapshot }}
                                    @endforeach
                                </p>
                            </div>

                            <form method="POST" action="{{ route('employee.orders.update_status', $order) }}">
                                @csrf
                                <input type="hidden" name="target_status" value="selesai">
                                <x-button type="submit" variant="primary" size="sm" class="bg-emerald-600 hover:bg-emerald-700">
                                    Selesai
                                </x-button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-slate-500 py-6 text-center">Tidak ada pekerjaan yang sedang diproses.</p>
            @endif
        </x-card>
    </div>
</x-layouts.app>

