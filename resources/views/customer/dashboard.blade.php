<x-layouts.app title="Dashboard Pelanggan">
    <!-- Welcome Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Halo, {{ $user->name }}</h1>
            <p class="text-sm text-slate-500 mt-1">Selamat datang di dashboard pemesanan percetakan PRINT.CO</p>
        </div>
        <div>
            <x-button href="{{ route('customer.orders.create') }}" variant="primary" size="md">
                <x-icon name="plus" class="w-4 h-4" />
                <span>Buat Pesanan Baru</span>
            </x-button>
        </div>
    </div>

    <!-- Overview Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="p-5 rounded-xl bg-white border border-slate-200">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 block mb-1">Pesanan Aktif</span>
            <div class="flex items-baseline justify-between">
                <span class="text-2xl font-bold text-slate-900">{{ $activeOrders->count() }}</span>
                <span class="text-xs text-blue-600 font-medium">Dalam proses / antrean</span>
            </div>
        </div>

        <div class="p-5 rounded-xl bg-white border border-slate-200">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 block mb-1">Menunggu Pembayaran</span>
            <div class="flex items-baseline justify-between">
                <span class="text-2xl font-bold text-amber-600">{{ $pendingPaymentsCount }}</span>
                @if ($pendingPaymentsCount > 0)
                    <span class="text-xs text-amber-700 font-medium">Perlu dibayar</span>
                @else
                    <span class="text-xs text-slate-400">Tidak ada tunggakan</span>
                @endif
            </div>
        </div>

        <div class="p-5 rounded-xl bg-white border border-slate-200">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 block mb-1">Pesanan Selesai</span>
            <div class="flex items-baseline justify-between">
                <span class="text-2xl font-bold text-emerald-600">{{ $completedOrdersCount }}</span>
                <span class="text-xs text-slate-400">Total riwayat</span>
            </div>
        </div>
    </div>

    <!-- Active Orders Section -->
    <div class="mb-8">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-bold text-slate-900">Pesanan Sedang Berjalan</h2>
            <a href="{{ route('customer.orders.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700">Lihat Semua Pesanan &rarr;</a>
        </div>

        @if ($activeOrders->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach ($activeOrders as $order)
                    <div class="p-5 rounded-xl bg-white border border-slate-200 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <span class="font-mono text-xs font-bold text-slate-800">#{{ $order->order_number }}</span>
                                <div class="flex items-center gap-1.5">
                                    <x-status-badge :status="$order->status" type="order" />
                                    <x-status-badge :status="$order->payment_status" type="payment" />
                                </div>
                            </div>

                            <div class="space-y-1 mb-4">
                                @foreach ($order->items as $item)
                                    <p class="text-sm font-medium text-slate-900">{{ $item->service_name_snapshot }}</p>
                                    <p class="text-xs text-slate-500">{{ $item->page_count }} halaman &times; {{ $item->quantity }} salinan</p>
                                @endforeach
                            </div>
                        </div>

                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                            <div>
                                <span class="text-[10px] text-slate-400 uppercase block">Total</span>
                                <span class="text-sm font-bold text-slate-900">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                @if ($order->payment_status === 'belum_dibayar' || $order->payment_status === 'ditolak')
                                    <x-button href="{{ route('customer.payments.create', $order) }}" variant="primary" size="sm">
                                        Bayar Sekarang
                                    </x-button>
                                @endif
                                <x-button href="{{ route('customer.orders.show', $order) }}" variant="secondary" size="sm">
                                    Rincian
                                </x-button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <x-empty-state
                icon="package"
                title="Tidak ada pesanan aktif"
                description="Anda belum memiliki pesanan yang sedang diproses saat ini."
            >
                <x-button href="{{ route('customer.orders.create') }}" variant="primary" size="sm">
                    Buat Pesanan Pertama Anda
                </x-button>
            </x-empty-state>
        @endif
    </div>

    <!-- Recent Notifications Section -->
    <div>
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-bold text-slate-900">Notifikasi Terbaru</h2>
            <a href="{{ route('customer.notifications.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700">Semua Notifikasi &rarr;</a>
        </div>

        @if ($notifications->isNotEmpty())
            <div class="bg-white rounded-xl border border-slate-200 divide-y divide-slate-100 overflow-hidden">
                @foreach ($notifications as $notif)
                    <div class="p-4 flex items-start justify-between gap-3 {{ $notif->read_at ? 'bg-white' : 'bg-blue-50/40' }}">
                        <div class="flex gap-3">
                            <div class="mt-0.5 text-blue-600">
                                <x-icon name="bell" class="w-4 h-4" />
                            </div>
                            <div>
                                <h4 class="text-xs font-semibold text-slate-900">{{ $notif->title }}</h4>
                                <p class="text-xs text-slate-600 mt-0.5">{{ $notif->message }}</p>
                                <span class="text-[10px] text-slate-400 mt-1 block">{{ $notif->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                        @if ($notif->link)
                            <a href="{{ route('customer.notifications.read', $notif) }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700 whitespace-nowrap">Lihat</a>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div class="p-4 rounded-xl bg-white border border-slate-200 text-center text-xs text-slate-500">
                Belum ada notifikasi baru.
            </div>
        @endif
    </div>
</x-layouts.app>

