<x-layouts.app :title="'Pesanan #' . $order->order_number">
    <div class="mb-6">
        <a href="{{ route('employee.orders.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 mb-2">
            <x-icon name="arrow-left" class="w-4 h-4" />
            <span>Kembali ke Antrean Pesanan</span>
        </a>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2.5">
                    <h1 class="text-2xl font-bold text-slate-900 tracking-tight font-mono">#{{ $order->order_number }}</h1>
                    <x-status-badge :status="$order->status" type="order" />
                    <x-status-badge :status="$order->payment_status" type="payment" />
                </div>
                <p class="text-xs text-slate-500 mt-1">
                    Pelanggan: <strong class="text-slate-800">{{ $order->user?->name }}</strong> (Telp: {{ $order->user?->customerProfile?->phone ?? '-' }})
                </p>
            </div>

            <!-- Transition Actions for Employee -->
            <div class="flex items-center gap-2">
                @if ($order->status === 'menunggu')
                    <form method="POST" action="{{ route('employee.orders.update_status', $order) }}">
                        @csrf
                        <input type="hidden" name="target_status" value="diproses">
                        <x-button type="submit" variant="primary" size="md">
                            <x-icon name="layers" class="w-4 h-4" />
                            <span>Mulai Proses Cetak</span>
                        </x-button>
                    </form>
                @elseif ($order->status === 'diproses')
                    <form method="POST" action="{{ route('employee.orders.update_status', $order) }}">
                        @csrf
                        <input type="hidden" name="target_status" value="selesai">
                        <x-button type="submit" variant="primary" size="md" class="bg-emerald-600 hover:bg-emerald-700">
                            <x-icon name="check-circle" class="w-4 h-4" />
                            <span>Tandai Selesai Dicetak</span>
                        </x-button>
                    </form>
                @elseif ($order->status === 'selesai')
                    <form method="POST" action="{{ route('employee.orders.update_status', $order) }}">
                        @csrf
                        <input type="hidden" name="target_status" value="diambil">
                        <x-button type="submit" variant="primary" size="md" class="bg-slate-800 hover:bg-slate-900">
                            <x-icon name="package" class="w-4 h-4" />
                            <span>Serahkan ke Pelanggan</span>
                        </x-button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left: Items & Specs (2 Cols) -->
        <div class="lg:col-span-2 space-y-6">
            <x-card title="Spesifikasi Dokumen yang Dicetak">
                <div class="space-y-4">
                    @foreach ($order->items as $item)
                        <div class="p-4 rounded-lg bg-slate-50 border border-slate-200">
                            <div class="flex items-start justify-between gap-2 mb-2">
                                <div>
                                    <h4 class="text-sm font-bold text-slate-900">{{ $item->service_name_snapshot }}</h4>
                                    <p class="text-xs text-slate-700 font-semibold mt-0.5">
                                        {{ $item->page_count }} halaman &times; {{ $item->quantity }} eksemplar
                                    </p>
                                </div>
                            </div>

                            @if (!empty($item->selected_options) && is_array($item->selected_options))
                                <div class="pt-2 border-t border-slate-200 mt-2">
                                    <span class="text-[11px] font-semibold text-slate-600 block mb-1">Opsi yang Diinginkan Pelanggan:</span>
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach ($item->selected_options as $opt)
                                            <span class="text-xs px-2.5 py-1 bg-white border border-slate-300 font-medium rounded text-slate-800">
                                                {{ $opt['option_name'] }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach

                    @if ($order->notes)
                        <div class="p-3 bg-amber-50 border border-amber-200 rounded-lg text-xs text-amber-900">
                            <strong>Instruksi Khusus dari Pelanggan:</strong> {{ $order->notes }}
                        </div>
                    @endif
                </div>
            </x-card>

            <!-- Files to Print -->
            <x-card title="Berkas yang Harus Dicetak">
                <div class="space-y-2">
                    @forelse ($order->files as $file)
                        <div class="flex items-center justify-between p-3.5 rounded-lg border border-slate-200 bg-white">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-9 h-9 rounded bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                                    <x-icon name="file-text" class="w-5 h-5" />
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-slate-900 truncate">{{ $file->original_name }}</p>
                                    <p class="text-[11px] text-slate-500">{{ number_format($file->file_size / 1024, 1) }} KB &bull; {{ $file->mime_type }}</p>
                                </div>
                            </div>

                            <a
                                href="{{ route('orders.files.download', [$order, $file]) }}"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-md bg-blue-600 text-white hover:bg-blue-700"
                            >
                                <x-icon name="download" class="w-4 h-4" />
                                <span>Unduh Berkas</span>
                            </a>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">Tidak ada berkas.</p>
                    @endforelse
                </div>
            </x-card>

            <!-- Material Requirements -->
            <x-card title="Bahan yang Diperlukan">
                <div class="space-y-2">
                    @forelse ($order->materials as $mat)
                        <div class="p-3 rounded-lg border border-slate-200 bg-slate-50/50 flex items-center justify-between text-xs">
                            <div>
                                <span class="font-bold text-slate-900">{{ $mat->inventoryItem?->name }}</span>
                                <span class="text-slate-500 block">Kebutuhan: <strong>{{ (float) $mat->quantity }} {{ $mat->inventoryItem?->unit }}</strong></span>
                            </div>
                            <div>
                                @if ($mat->is_deducted)
                                    <span class="text-emerald-700 font-semibold flex items-center gap-1">
                                        <x-icon name="check" class="w-3.5 h-3.5" />
                                        <span>Stok telah dipotong</span>
                                    </span>
                                @else
                                    <span class="text-slate-500">
                                        Stok saat ini: {{ (float) $mat->inventoryItem?->current_stock }} {{ $mat->inventoryItem?->unit }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">Tidak ada kebutuhan bahan inventori khusus.</p>
                    @endforelse
                </div>
            </x-card>
        </div>

        <!-- Right: Payment & Customer Info (1 Col) -->
        <div class="space-y-6">
            <x-card title="Status Pembayaran">
                <div class="space-y-3 text-xs">
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500">Total:</span>
                        <span class="text-base font-bold text-slate-900">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                    </div>

                    <div class="flex justify-between items-center pt-2 border-t border-slate-100">
                        <span class="text-slate-500">Status Pembayaran:</span>
                        <x-status-badge :status="$order->payment_status" type="payment" />
                    </div>

                    @if ($order->paymentProofs->isNotEmpty())
                        <div class="pt-2 border-t border-slate-100">
                            <a href="{{ route('employee.payments.show', $order->paymentProofs->first()) }}" class="text-blue-600 hover:text-blue-800 font-semibold block text-center py-1">
                                Buka Bukti Pembayaran &rarr;
                            </a>
                        </div>
                    @endif
                </div>
            </x-card>

            <x-card title="Kontak Pelanggan">
                <div class="space-y-1 text-xs text-slate-700">
                    <p class="font-bold text-slate-900">{{ $order->user?->name }}</p>
                    <p class="text-slate-500">{{ $order->user?->email }}</p>
                    <p class="mt-2 text-slate-700">Telp / WA: <strong>{{ $order->user?->customerProfile?->phone ?? '-' }}</strong></p>
                    <p class="text-slate-500">{{ $order->user?->customerProfile?->address ?? '-' }}</p>
                </div>
            </x-card>
        </div>
    </div>
</x-layouts.app>

