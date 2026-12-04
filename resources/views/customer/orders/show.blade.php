<x-layouts.app :title="'Pesanan #' . $order->order_number">
    <div class="mb-6">
        <a href="{{ route('customer.orders.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 mb-2">
            <x-icon name="arrow-left" class="w-4 h-4" />
            <span>Kembali ke Daftar Pesanan</span>
        </a>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <h1 class="text-2xl font-bold text-slate-900 tracking-tight font-mono">#{{ $order->order_number }}</h1>
                    <x-status-badge :status="$order->status" type="order" />
                    <x-status-badge :status="$order->payment_status" type="payment" />
                </div>
                <p class="text-xs text-slate-500 mt-1">Dibuat pada {{ $order->created_at->format('d F Y, H:i') }} WIB</p>
            </div>

            <!-- Header Action: Pay or Cancel -->
            <div class="flex items-center gap-2">
                @if ($order->payment_status === 'belum_dibayar' || $order->payment_status === 'ditolak')
                    <x-button href="{{ route('customer.payments.create', $order) }}" variant="primary" size="md">
                        <x-icon name="credit-card" class="w-4 h-4" />
                        <span>Unggah Bukti Bayar</span>
                    </x-button>
                @endif

                @if ($order->status === 'menunggu')
                    <button
                        type="button"
                        onclick="document.getElementById('cancelModal').classList.remove('hidden')"
                        class="px-3.5 py-2 text-xs font-semibold rounded-lg border border-rose-300 text-rose-700 bg-white hover:bg-rose-50"
                    >
                        Batalkan Pesanan
                    </button>
                @endif
            </div>
        </div>
    </div>

    <!-- Rejection Alert if payment was rejected -->
    @if ($order->payment_status === 'ditolak')
        @php
            $latestProof = $order->paymentProofs->first();
        @endphp
        <x-alert type="danger" title="Bukti Pembayaran Ditolak" class="mb-6">
            <p>{{ $latestProof->rejection_reason ?? 'Bukti pembayaran tidak sesuai atau tidak valid.' }}</p>
            <div class="mt-3">
                <x-button href="{{ route('customer.payments.create', $order) }}" variant="danger" size="sm">
                    Unggah Bukti Pembayaran Baru
                </x-button>
            </div>
        </x-alert>
    @endif

    <!-- Workflow Progress Bar -->
    @if ($order->status !== 'batal')
        @php
            $steps = [
                ['key' => 'menunggu', 'label' => 'Pesanan Dibuat', 'time' => $order->created_at],
                ['key' => 'diproses', 'label' => 'Sedang Diproses', 'time' => $order->processed_at],
                ['key' => 'selesai', 'label' => 'Selesai Dicetak', 'time' => $order->completed_at],
                ['key' => 'diambil', 'label' => 'Telah Diambil', 'time' => $order->picked_up_at],
            ];

            $stepIndexes = ['menunggu' => 0, 'diproses' => 1, 'selesai' => 2, 'diambil' => 3];
            $currentIdx = $stepIndexes[$order->status] ?? 0;
        @endphp

        <div class="bg-white rounded-xl border border-slate-200 p-5 mb-6">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block mb-4">Progres Pengerjaan:</span>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach ($steps as $idx => $step)
                    @php
                        $isCompleted = $idx <= $currentIdx;
                        $isCurrent = $idx === $currentIdx;
                    @endphp
                    <div class="flex items-start gap-3">
                        <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold shrink-0 {{ $isCompleted ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-400' }}">
                            @if ($isCompleted)
                                <x-icon name="check" class="w-4 h-4" />
                            @else
                                {{ $idx + 1 }}
                            @endif
                        </div>
                        <div>
                            <span class="text-xs font-semibold block {{ $isCurrent ? 'text-blue-600' : ($isCompleted ? 'text-slate-800' : 'text-slate-400') }}">
                                {{ $step['label'] }}
                            </span>
                            @if ($step['time'])
                                <span class="text-[10px] text-slate-400 block">{{ $step['time']->format('d/m H:i') }}</span>
                            @else
                                <span class="text-[10px] text-slate-300 block">-</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <div class="bg-rose-50 border border-rose-200 rounded-xl p-4 mb-6 text-xs text-rose-800">
            <strong>Pesanan Dibatalkan</strong> pada {{ $order->cancelled_at?->format('d F Y, H:i') ?? '-' }}.
            @if ($order->cancelled_reason)
                <p class="mt-1">Alasan: {{ $order->cancelled_reason }}</p>
            @endif
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left: Items & Files (2 Cols) -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Order Items -->
            <x-card title="Rincian Dokumen & Layanan">
                <div class="space-y-4">
                    @foreach ($order->items as $item)
                        <div class="p-4 rounded-lg bg-slate-50 border border-slate-200">
                            <div class="flex items-start justify-between gap-2 mb-2">
                                <div>
                                    <h4 class="text-sm font-bold text-slate-900">{{ $item->service_name_snapshot }}</h4>
                                    <p class="text-xs text-slate-500">
                                        {{ $item->page_count }} halaman &times; {{ $item->quantity }} salinan / eksemplar
                                    </p>
                                </div>
                                <span class="text-sm font-bold text-slate-900">
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </span>
                            </div>

                            @if (!empty($item->selected_options) && is_array($item->selected_options))
                                <div class="pt-2 border-t border-slate-200 mt-2">
                                    <span class="text-[11px] font-semibold text-slate-600 block mb-1">Opsi Terpilih:</span>
                                    <div class="flex flex-wrap gap-1">
                                        @foreach ($item->selected_options as $opt)
                                            <span class="text-[11px] px-2 py-0.5 bg-white border border-slate-200 rounded text-slate-700">
                                                {{ $opt['option_name'] }}
                                                @if (isset($opt['additional_price']) && $opt['additional_price'] > 0)
                                                    <span class="text-blue-600">(+Rp {{ number_format($opt['additional_price'], 0, ',', '.') }})</span>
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
                            <strong>Catatan untuk percetakan:</strong> {{ $order->notes }}
                        </div>
                    @endif
                </div>
            </x-card>

            <!-- Attached Files -->
            <x-card title="Berkas yang Diunggah">
                <div class="space-y-2">
                    @forelse ($order->files as $file)
                        <div class="flex items-center justify-between p-3 rounded-lg border border-slate-200 bg-white hover:bg-slate-50">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-8 h-8 rounded bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                                    <x-icon name="file-text" class="w-4 h-4" />
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs font-semibold text-slate-800 truncate">{{ $file->original_name }}</p>
                                    <p class="text-[11px] text-slate-400">
                                        {{ number_format($file->file_size / 1024, 1) }} KB &bull; {{ $file->created_at->format('d/m/Y H:i') }}
                                    </p>
                                </div>
                            </div>

                            <a
                                href="{{ route('orders.files.download', [$order, $file]) }}"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium rounded-md bg-slate-100 hover:bg-blue-50 hover:text-blue-700 text-slate-700 shrink-0"
                            >
                                <x-icon name="download" class="w-3.5 h-3.5" />
                                <span>Unduh</span>
                            </a>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">Tidak ada berkas terlampir.</p>
                    @endforelse
                </div>
            </x-card>

            <!-- Payment Proofs History -->
            @if ($order->paymentProofs->isNotEmpty())
                <x-card title="Riwayat Bukti Pembayaran">
                    <div class="divide-y divide-slate-100 text-xs">
                        @foreach ($order->paymentProofs as $proof)
                            <div class="py-3 flex items-start justify-between gap-3">
                                <div>
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="font-semibold text-slate-800 uppercase">{{ str_replace('_', ' ', $proof->payment_method) }}</span>
                                        <x-status-badge :status="$proof->status" type="payment" />
                                    </div>
                                    <p class="text-slate-500">{{ $proof->original_name }} ({{ number_format($proof->file_size / 1024, 1) }} KB)</p>
                                    <span class="text-[10px] text-slate-400 block mt-0.5">Diunggah: {{ $proof->created_at->format('d/m/Y H:i') }}</span>

                                    @if ($proof->rejection_reason)
                                        <p class="text-rose-600 mt-1">Alasan ditolak: {{ $proof->rejection_reason }}</p>
                                    @endif
                                </div>

                                <a
                                    href="{{ route('orders.proofs.download', [$order, $proof]) }}"
                                    class="inline-flex items-center gap-1 px-2.5 py-1 text-xs rounded bg-slate-100 hover:bg-slate-200 text-slate-700"
                                >
                                    <x-icon name="eye" class="w-3.5 h-3.5" />
                                    <span>Lihat</span>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </x-card>
            @endif
        </div>

        <!-- Right: Price & Payment Summary (1 Col) -->
        <div class="space-y-6">
            <x-card title="Ringkasan Pembayaran">
                <div class="space-y-3 text-xs text-slate-600">
                    <div class="flex justify-between">
                        <span>Subtotal Item:</span>
                        <span class="font-semibold text-slate-800">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                    </div>

                    @if ($order->additional_fee > 0)
                        <div class="flex justify-between">
                            <span>Biaya Tambahan:</span>
                            <span class="font-semibold text-slate-800">Rp {{ number_format($order->additional_fee, 0, ',', '.') }}</span>
                        </div>
                    @endif

                    <div class="pt-3 border-t border-slate-200 flex justify-between items-baseline">
                        <span class="text-sm font-bold text-slate-900">Total Tagihan:</span>
                        <span class="text-xl font-extrabold text-blue-600">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                    </div>

                    <div class="pt-3 border-t border-slate-100">
                        <span class="text-[11px] text-slate-400 uppercase block mb-1">Status Pembayaran:</span>
                        <div class="flex items-center justify-between">
                            <x-status-badge :status="$order->payment_status" type="payment" />
                            @if ($order->payment_method)
                                <span class="text-xs font-semibold text-slate-700 uppercase">{{ str_replace('_', ' ', $order->payment_method) }}</span>
                            @endif
                        </div>
                    </div>
                </div>

                @if ($order->payment_status === 'belum_dibayar' || $order->payment_status === 'ditolak')
                    <div class="mt-6 pt-4 border-t border-slate-100">
                        <x-button href="{{ route('customer.payments.create', $order) }}" variant="primary" class="w-full py-2.5">
                            <x-icon name="upload" class="w-4 h-4" />
                            <span>Unggah Bukti Bayar</span>
                        </x-button>
                    </div>
                @endif
            </x-card>
        </div>
    </div>

    <!-- Modal Cancel Order -->
    <div id="cancelModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl max-w-md w-full p-6 shadow-xl">
            <h3 class="text-base font-bold text-slate-900 mb-2">Batalkan Pesanan Ini?</h3>
            <p class="text-xs text-slate-600 mb-4">
                Pesanan yang dibatalkan tidak akan diproses oleh percetakan. Masukkan alasan pembatalan Anda di bawah ini:
            </p>

            <form method="POST" action="{{ route('customer.orders.cancel', $order) }}">
                @csrf
                <textarea
                    name="reason"
                    required
                    rows="3"
                    class="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-rose-500 mb-4"
                    placeholder="Contoh: Salah kirim file / ingin mengganti spesifikasi cetak"
                ></textarea>

                <div class="flex items-center justify-end gap-2">
                    <button
                        type="button"
                        onclick="document.getElementById('cancelModal').classList.add('hidden')"
                        class="px-3.5 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-100 rounded-lg"
                    >
                        Tutup
                    </button>
                    <x-button type="submit" variant="danger" size="sm">
                        Ya, Batalkan Pesanan
                    </x-button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>

