<x-layouts.app :title="'Kelola Pesanan #' . $order->order_number">
    <div class="mb-6">
        <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 mb-2">
            <x-icon name="arrow-left" class="w-4 h-4" />
            <span>Kembali ke Daftar Pesanan</span>
        </a>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2.5">
                    <h1 class="text-2xl font-bold text-slate-900 tracking-tight font-mono">#{{ $order->order_number }}</h1>
                    <x-status-badge :status="$order->status" type="order" />
                    <x-status-badge :status="$order->payment_status" type="payment" />
                </div>
                <p class="text-xs text-slate-500 mt-1">
                    Dipesan oleh <strong class="text-slate-800">{{ $order->user?->name }}</strong> ({{ $order->user?->email }}) &bull; {{ $order->created_at->format('d F Y, H:i') }} WIB
                </p>
            </div>

            <!-- Operational Status Transition Actions -->
            <div class="flex flex-wrap items-center gap-2">
                @if ($order->status === 'menunggu')
                    <form method="POST" action="{{ route('admin.orders.update_status', $order) }}">
                        @csrf
                        <input type="hidden" name="target_status" value="diproses">
                        <x-button type="submit" variant="primary" size="md">
                            <x-icon name="layers" class="w-4 h-4" />
                            <span>Mulai Proses Pesanan</span>
                        </x-button>
                    </form>
                @elseif ($order->status === 'diproses')
                    <form method="POST" action="{{ route('admin.orders.update_status', $order) }}">
                        @csrf
                        <input type="hidden" name="target_status" value="selesai">
                        <x-button type="submit" variant="primary" size="md" class="bg-emerald-600 hover:bg-emerald-700 focus:ring-emerald-500">
                            <x-icon name="check-circle" class="w-4 h-4" />
                            <span>Tandai Selesai Dicetak</span>
                        </x-button>
                    </form>
                @elseif ($order->status === 'selesai')
                    <form method="POST" action="{{ route('admin.orders.update_status', $order) }}">
                        @csrf
                        <input type="hidden" name="target_status" value="diambil">
                        <x-button type="submit" variant="primary" size="md" class="bg-slate-800 hover:bg-slate-900 focus:ring-slate-700">
                            <x-icon name="package" class="w-4 h-4" />
                            <span>Tandai Telah Diambil</span>
                        </x-button>
                    </form>
                @endif

                @if ($order->status !== 'diambil' && $order->status !== 'batal')
                    <button
                        type="button"
                        onclick="document.getElementById('adminCancelModal').classList.remove('hidden')"
                        class="px-3.5 py-2 text-xs font-semibold rounded-lg border border-rose-300 text-rose-700 bg-white hover:bg-rose-50"
                    >
                        Batalkan Pesanan
                    </button>
                @endif
            </div>
        </div>
    </div>

    <!-- Cancellation Banner if Batal -->
    @if ($order->status === 'batal')
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 mb-6 text-xs text-rose-800">
            <strong>Pesanan Telah Dibatalkan</strong> pada {{ $order->cancelled_at?->format('d/m/Y H:i') ?? '-' }}.
            @if ($order->cancelled_reason)
                <p class="mt-1">Alasan pembatalan: {{ $order->cancelled_reason }}</p>
            @endif
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left: Customer, Items, Files, Materials (2 Cols) -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Order Items & Specs -->
            <x-card title="Rincian Berkas & Layanan Cetak">
                <div class="space-y-4">
                    @foreach ($order->items as $item)
                        <div class="p-4 rounded-lg bg-slate-50 border border-slate-200">
                            <div class="flex items-start justify-between gap-2 mb-2">
                                <div>
                                    <h4 class="text-sm font-bold text-slate-900">{{ $item->service_name_snapshot }}</h4>
                                    <p class="text-xs text-slate-500">
                                        {{ $item->page_count }} halaman &times; {{ $item->quantity }} eksemplar
                                    </p>
                                </div>
                                <span class="text-sm font-bold text-slate-900">
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </span>
                            </div>

                            @if (!empty($item->selected_options) && is_array($item->selected_options))
                                <div class="pt-2 border-t border-slate-200 mt-2">
                                    <span class="text-[11px] font-semibold text-slate-600 block mb-1">Pilihan Spesifikasi:</span>
                                    <div class="flex flex-wrap gap-1">
                                        @foreach ($item->selected_options as $opt)
                                            <span class="text-[11px] px-2 py-0.5 bg-white border border-slate-200 rounded text-slate-700">
                                                {{ $opt['option_name'] }}
                                                @if (isset($opt['additional_price']) && $opt['additional_price'] > 0)
                                                    <span class="text-blue-600 font-medium">(+Rp {{ number_format($opt['additional_price'], 0, ',', '.') }})</span>
                                                @endif
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach

                    @if ($order->notes)
                        <div class="p-3 bg-amber-50/50 border border-amber-200 rounded-lg text-xs text-amber-900">
                            <strong>Catatan Pelanggan:</strong> {{ $order->notes }}
                        </div>
                    @endif
                </div>
            </x-card>

            <!-- Customer Uploaded Files -->
            <x-card title="Berkas Cetak Pelanggan">
                <div class="space-y-2">
                    @forelse ($order->files as $file)
                        <div class="flex items-center justify-between p-3 rounded-lg border border-slate-200 bg-white">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-8 h-8 rounded bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                                    <x-icon name="file-text" class="w-4 h-4" />
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs font-semibold text-slate-800 truncate">{{ $file->original_name }}</p>
                                    <p class="text-[11px] text-slate-400">
                                        {{ number_format($file->file_size / 1024, 1) }} KB &bull; {{ $file->mime_type }}
                                    </p>
                                </div>
                            </div>

                            <a
                                href="{{ route('orders.files.download', [$order, $file]) }}"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium rounded-md bg-blue-50 hover:bg-blue-100 text-blue-700 shrink-0"
                            >
                                <x-icon name="download" class="w-3.5 h-3.5" />
                                <span>Unduh Berkas</span>
                            </a>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">Tidak ada berkas.</p>
                    @endforelse
                </div>
            </x-card>

            <!-- Materials & Inventory Consumption -->
            <x-card title="Kebutuhan Bahan & Pengurangan Stok" subtitle="Stok dikurangi secara otomatis saat pesanan masuk status Diproses">
                <div class="space-y-3">
                    @forelse ($order->materials as $mat)
                        <div class="p-3 rounded-lg border border-slate-200 bg-slate-50/50 flex items-center justify-between">
                            <div>
                                <span class="text-xs font-bold text-slate-800">{{ $mat->inventoryItem?->name }}</span>
                                <span class="text-[11px] text-slate-400 font-mono block">SKU: {{ $mat->inventoryItem?->sku }}</span>
                                <span class="text-[11px] text-slate-500">
                                    Kebutuhan: <strong class="text-slate-800">{{ $mat->quantity }} {{ $mat->inventoryItem?->unit }}</strong> &bull;
                                    Stok Saat Ini: <strong class="{{ $mat->inventoryItem?->isLowStock() ? 'text-rose-600' : 'text-slate-800' }}">{{ $mat->inventoryItem?->current_stock }} {{ $mat->inventoryItem?->unit }}</strong>
                                </span>
                            </div>

                            <div>
                                @if ($mat->is_deducted)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 font-semibold">
                                        <x-icon name="check" class="w-3.5 h-3.5" />
                                        <span>Stok Telah Dipotong</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs rounded-full bg-amber-50 text-amber-700 border border-amber-200 font-semibold">
                                        <x-icon name="clock" class="w-3.5 h-3.5" />
                                        <span>Menunggu Proses</span>
                                    </span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">Tidak ada kebutuhan bahan khusus yang tercatat.</p>
                    @endforelse
                </div>
            </x-card>
        </div>

        <!-- Right: Customer Info, Payment Status, History (1 Col) -->
        <div class="space-y-6">
            <!-- Customer Information Card -->
            <x-card title="Informasi Pelanggan">
                <div class="space-y-2 text-xs text-slate-600">
                    <div>
                        <span class="text-slate-400 block text-[11px]">Nama:</span>
                        <strong class="text-slate-900 text-sm">{{ $order->user?->name }}</strong>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[11px]">Email:</span>
                        <span class="text-slate-800">{{ $order->user?->email }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[11px]">No. Telepon / WA:</span>
                        <span class="text-slate-800">{{ $order->user?->customerProfile?->phone ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[11px]">Alamat:</span>
                        <span class="text-slate-800">{{ $order->user?->customerProfile?->address ?? '-' }}</span>
                    </div>
                </div>
            </x-card>

            <!-- Payment Details Card -->
            <x-card title="Status & Bukti Pembayaran">
                <div class="space-y-3 text-xs text-slate-600">
                    <div class="flex justify-between">
                        <span>Total Tagihan:</span>
                        <span class="text-base font-extrabold text-blue-600">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                    </div>

                    <div class="flex justify-between items-center pt-2 border-t border-slate-100">
                        <span>Status:</span>
                        <x-status-badge :status="$order->payment_status" type="payment" />
                    </div>

                    @if ($order->payment_method)
                        <div class="flex justify-between pt-1">
                            <span>Metode:</span>
                            <span class="font-semibold text-slate-800 uppercase">{{ str_replace('_', ' ', $order->payment_method) }}</span>
                        </div>
                    @endif

                    @if ($order->paymentProofs->isNotEmpty())
                        <div class="pt-3 border-t border-slate-100 space-y-2">
                            <span class="font-semibold text-slate-700 block">Bukti Pembayaran Terkini:</span>
                            @foreach ($order->paymentProofs as $proof)
                                <div class="p-2.5 rounded bg-slate-50 border border-slate-200 space-y-1.5">
                                    <div class="flex items-center justify-between">
                                        <x-status-badge :status="$proof->status" type="payment" />
                                        <a href="{{ route('orders.proofs.download', [$order, $proof]) }}" class="text-blue-600 hover:text-blue-800 text-[11px] font-semibold">
                                            Unduh
                                        </a>
                                    </div>
                                    <p class="text-[11px] text-slate-500">{{ $proof->original_name }} ({{ number_format($proof->file_size / 1024, 1) }} KB)</p>
                                    @if ($proof->verifier)
                                        <p class="text-[10px] text-slate-400">Diperiksa oleh: {{ $proof->verifier->name }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </x-card>
        </div>
    </div>

    <!-- Admin Cancel Modal with Stock Restore Options -->
    <div id="adminCancelModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl max-w-md w-full p-6 shadow-xl">
            <h3 class="text-base font-bold text-slate-900 mb-2">Batalkan Pesanan #{{ $order->order_number }}</h3>
            <p class="text-xs text-slate-600 mb-4">
                Sebagai admin, Anda dapat menentukan alasan pembatalan dan memilih apakah bahan yang telah dipotong dapat dikembalikan ke stok.
            </p>

            <form method="POST" action="{{ route('admin.orders.cancel', $order) }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Alasan Pembatalan</label>
                    <textarea
                        name="reason"
                        required
                        rows="2"
                        class="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-rose-500"
                        placeholder="Contoh: Permintaan pelanggan / stok rusak"
                    ></textarea>
                </div>

                @if ($order->materials->where('is_deducted', true)->isNotEmpty())
                    <div class="p-3 bg-amber-50 border border-amber-200 rounded-lg text-xs space-y-2">
                        <span class="font-bold text-amber-900 block">Pengembalian Bahan ke Stok:</span>
                        <p class="text-amber-800 text-[11px]">Bahan berikut telah dipotong saat diproses. Masukkan jumlah yang dapat dipulihkan/masih utuh:</p>
                        @foreach ($order->materials->where('is_deducted', true) as $idx => $m)
                            <div class="flex items-center justify-between gap-2 pt-1">
                                <span class="text-slate-800 text-xs">{{ $m->inventoryItem?->name }}:</span>
                                <input type="hidden" name="restore_items[{{ $idx }}][item_id]" value="{{ $m->inventory_item_id }}">
                                <input
                                    type="number"
                                    name="restore_items[{{ $idx }}][quantity]"
                                    value="{{ $m->quantity }}"
                                    min="0"
                                    max="{{ $m->quantity }}"
                                    step="0.01"
                                    class="w-24 px-2 py-1 text-xs border border-slate-300 rounded bg-white"
                                >
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                    <button
                        type="button"
                        onclick="document.getElementById('adminCancelModal').classList.add('hidden')"
                        class="px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-100 rounded-lg"
                    >
                        Tutup
                    </button>
                    <x-button type="submit" variant="danger" size="sm">
                        Konfirmasi Pembatalan
                    </x-button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>

