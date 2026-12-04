<x-layouts.app :title="'Verifikasi Bukti #' . $proof->order?->order_number">
    <div class="mb-6">
        <a href="{{ route('admin.payments.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 mb-2">
            <x-icon name="arrow-left" class="w-4 h-4" />
            <span>Kembali ke Antrean Pembayaran</span>
        </a>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Pemeriksaan Bukti Pembayaran</h1>
                    <x-status-badge :status="$proof->status" type="payment" />
                </div>
                <p class="text-xs text-slate-500 mt-1">
                    Pesanan <strong class="font-mono text-slate-800">#{{ $proof->order?->order_number }}</strong> &bull; Diunggah {{ $proof->created_at->format('d F Y, H:i') }} WIB
                </p>
            </div>

            <!-- Approval / Rejection Actions -->
            @if ($proof->status === 'menunggu_verifikasi')
                <div class="flex items-center gap-2">
                    <form method="POST" action="{{ route('admin.payments.approve', $proof) }}">
                        @csrf
                        <x-button type="submit" variant="primary" size="md" class="bg-emerald-600 hover:bg-emerald-700 focus:ring-emerald-500">
                            <x-icon name="check-circle" class="w-4 h-4" />
                            <span>Setujui Pembayaran</span>
                        </x-button>
                    </form>

                    <button
                        type="button"
                        onclick="document.getElementById('rejectModal').classList.remove('hidden')"
                        class="px-4 py-2 text-sm font-semibold rounded-lg border border-rose-300 text-rose-700 bg-white hover:bg-rose-50"
                    >
                        Tolak Bukti
                    </button>
                </div>
            @endif
        </div>
    </div>

    <!-- Official Verification Warning -->
    <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 mb-6 text-xs text-amber-900 flex items-start gap-3">
        <div class="shrink-0 text-amber-600 mt-0.5">
            <x-icon name="alert-triangle" class="w-5 h-5" />
        </div>
        <div>
            <strong class="font-semibold block mb-0.5">Penting: Verifikasi Mutasi Rekening Toko</strong>
            Unggahan berkas pelanggan bukan jaminan mutlak dana telah masuk. Pastikan selalu mencocokkan nominal dan nama pengirim dengan mutasi riil pada rekening bank atau dashboard QRIS toko sebelum menyetujui.
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left: Proof Preview / Download (2 Cols) -->
        <div class="lg:col-span-2 space-y-6">
            <x-card title="Berkas Bukti Transfer">
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-3 bg-slate-50 rounded-lg border border-slate-200 text-xs">
                        <div>
                            <span class="font-semibold text-slate-800">{{ $proof->original_name }}</span>
                            <span class="text-slate-400 block text-[11px]">{{ number_format($proof->file_size / 1024, 1) }} KB &bull; {{ $proof->mime_type }}</span>
                        </div>
                        <a
                            href="{{ route('orders.proofs.download', [$proof->order, $proof]) }}"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md bg-blue-600 text-white font-medium hover:bg-blue-700"
                        >
                            <x-icon name="download" class="w-3.5 h-3.5" />
                            <span>Unduh Asli</span>
                        </a>
                    </div>

                    <!-- Image / PDF Preview Container -->
                    <div class="rounded-xl border border-slate-200 overflow-hidden bg-slate-100 flex items-center justify-center min-h-[350px]">
                        @if (str_starts_with($proof->mime_type, 'image/'))
                            <img
                                src="{{ route('orders.proofs.download', [$proof->order, $proof, 'view' => 'inline']) }}"
                                alt="Pratinjau Bukti Transfer"
                                class="max-h-[600px] w-auto object-contain"
                            >
                        @else
                            <div class="text-center p-8">
                                <x-icon name="file-text" class="w-12 h-12 text-slate-400 mx-auto mb-2" />
                                <p class="text-sm font-semibold text-slate-700">Berkas Bukti Format PDF</p>
                                <p class="text-xs text-slate-500 mt-1 mb-4">Klik tombol di bawah untuk membuka atau mengunduh dokumen</p>
                                <x-button href="{{ route('orders.proofs.download', [$proof->order, $proof]) }}" variant="secondary" size="sm">
                                    Unduh Dokumen PDF
                                </x-button>
                            </div>
                        @endif
                    </div>
                </div>
            </x-card>
        </div>

        <!-- Right: Order & Customer Snapshot (1 Col) -->
        <div class="space-y-6">
            <x-card title="Ringkasan Pesanan Terkait">
                <div class="space-y-3 text-xs text-slate-600">
                    <div>
                        <span class="text-slate-400 block text-[11px]">Nomor Pesanan:</span>
                        <a href="{{ route('admin.orders.show', $proof->order) }}" class="font-mono text-sm font-bold text-blue-600 hover:text-blue-800">
                            #{{ $proof->order?->order_number }}
                        </a>
                    </div>

                    <div>
                        <span class="text-slate-400 block text-[11px]">Total Tagihan:</span>
                        <span class="text-xl font-extrabold text-blue-600 block">
                            Rp {{ number_format($proof->order?->total_price ?? 0, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="pt-2 border-t border-slate-100">
                        <span class="text-slate-400 block text-[11px]">Pelanggan:</span>
                        <strong class="text-slate-900 text-sm block">{{ $proof->order?->user?->name }}</strong>
                        <span class="text-slate-500">{{ $proof->order?->user?->email }}</span>
                        <span class="text-slate-500 block">Telp: {{ $proof->order?->user?->customerProfile?->phone ?? '-' }}</span>
                    </div>

                    <div class="pt-2 border-t border-slate-100">
                        <span class="text-slate-400 block text-[11px]">Metode Pembayaran:</span>
                        <span class="font-semibold text-slate-800 uppercase">{{ str_replace('_', ' ', $proof->payment_method) }}</span>
                    </div>

                    @if ($proof->verifier)
                        <div class="pt-2 border-t border-slate-100">
                            <span class="text-slate-400 block text-[11px]">Pemeriksa:</span>
                            <span class="text-slate-800">{{ $proof->verifier->name }} ({{ $proof->verified_at?->format('d/m/Y H:i') }})</span>
                        </div>
                    @endif

                    @if ($proof->rejection_reason)
                        <div class="p-3 bg-rose-50 border border-rose-200 rounded-lg text-rose-800">
                            <strong>Alasan Ditolak:</strong> {{ $proof->rejection_reason }}
                        </div>
                    @endif
                </div>
            </x-card>
        </div>
    </div>

    <!-- Reject Modal -->
    <div id="rejectModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl max-w-md w-full p-6 shadow-xl">
            <h3 class="text-base font-bold text-slate-900 mb-2">Tolak Bukti Pembayaran</h3>
            <p class="text-xs text-slate-600 mb-4">
                Masukkan alasan penolakan yang jelas agar pelanggan dapat memperbaiki atau mengunggah ulang bukti pembayaran yang benar.
            </p>

            <form method="POST" action="{{ route('admin.payments.reject', $proof) }}">
                @csrf
                <textarea
                    name="rejection_reason"
                    required
                    rows="3"
                    class="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-rose-500 mb-4"
                    placeholder="Contoh: Nominal transfer tidak sesuai dengan total tagihan, atau mutasi rekening tidak ditemukan."
                ></textarea>

                <div class="flex items-center justify-end gap-2">
                    <button
                        type="button"
                        onclick="document.getElementById('rejectModal').classList.add('hidden')"
                        class="px-3.5 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-100 rounded-lg"
                    >
                        Tutup
                    </button>
                    <x-button type="submit" variant="danger" size="sm">
                        Ya, Tolak Bukti
                    </x-button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>

