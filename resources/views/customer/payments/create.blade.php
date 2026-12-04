<x-layouts.app :title="'Pembayaran Pesanan #' . $order->order_number">
    <div class="mb-6">
        <a href="{{ route('customer.orders.show', $order) }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 mb-2">
            <x-icon name="arrow-left" class="w-4 h-4" />
            <span>Kembali ke Rincian Pesanan</span>
        </a>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Pembayaran Pesanan</h1>
        <p class="text-sm text-slate-500 mt-0.5">Selesaikan pembayaran untuk pesanan <strong class="font-mono text-slate-800">#{{ $order->order_number }}</strong></p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left: Payment Instructions (2 Cols) -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Amount Card -->
            <div class="p-6 rounded-xl bg-blue-600 text-white shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <span class="text-xs text-blue-100 uppercase tracking-wider block">Total Tagihan Pembayaran</span>
                    <span class="text-3xl font-extrabold tracking-tight">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                </div>
                <div class="text-xs text-blue-100 sm:text-right">
                    <p>Nomor Pesanan: <strong class="text-white font-mono">#{{ $order->order_number }}</strong></p>
                    <p class="mt-0.5">Harap transfer sesuai nominal tepat di atas</p>
                </div>
            </div>

            <!-- Payment Methods Info Tabs -->
            <x-card title="Instruksi Pembayaran">
                <div class="space-y-6">
                    <!-- 1. Bank Transfer -->
                    <div>
                        <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider mb-3 flex items-center gap-2">
                            <x-icon name="credit-card" class="w-4 h-4 text-blue-600" />
                            <span>Pilihan 1: Transfer Bank</span>
                        </h4>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach ($bankAccounts as $bank)
                                <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50">
                                    <span class="text-xs font-bold text-blue-700 block">{{ $bank['bank'] }}</span>
                                    <div class="flex items-baseline justify-between mt-1 mb-1">
                                        <span class="font-mono text-base font-bold text-slate-900">{{ $bank['account_number'] }}</span>
                                        <button
                                            type="button"
                                            onclick="navigator.clipboard.writeText('{{ str_replace(' ', '', $bank['account_number']) }}'); alert('Nomor rekening disalin!');"
                                            class="text-[11px] font-semibold text-blue-600 hover:text-blue-800"
                                        >
                                            Salin
                                        </button>
                                    </div>
                                    <span class="text-[11px] text-slate-500 block">a.n. {{ $bank['account_name'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- 2. QRIS -->
                    <div class="pt-4 border-t border-slate-100">
                        <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider mb-3 flex items-center gap-2">
                            <x-icon name="qr-code" class="w-4 h-4 text-blue-600" />
                            <span>Pilihan 2: Pembayaran QRIS</span>
                        </h4>

                        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 flex flex-col sm:flex-row items-center gap-4">
                            <!-- Clean QR placeholder icon & merchant details -->
                            <div class="w-24 h-24 bg-white rounded-lg border border-slate-200 flex items-center justify-center p-2 shrink-0">
                                <x-icon name="qr-code" class="w-16 h-16 text-slate-800" />
                            </div>
                            <div class="text-xs text-slate-600 space-y-1 text-center sm:text-left">
                                <p class="font-bold text-slate-900 text-sm">{{ $qrisInfo['merchant_name'] ?? 'PRINT.CO QRIS' }}</p>
                                <p>NMID: <span class="font-mono">{{ $qrisInfo['nmid'] ?? 'ID1020039281928' }}</span></p>
                                <p class="text-[11px] text-slate-500">Mendukung BCA, Mandiri, BRI, BNI, GoPay, OVO, Dana, ShopeePay, LinkAja, dan seluruh aplikasi perbankan berstandar QRIS.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </x-card>
        </div>

        <!-- Right: Upload Proof Form (1 Col) -->
        <div class="space-y-6">
            <x-card title="Unggah Bukti Transfer">
                <form method="POST" action="{{ route('customer.payments.store', $order) }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div>
                        <label for="payment_method" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                            Metode yang Digunakan
                        </label>
                        <select
                            id="payment_method"
                            name="payment_method"
                            required
                            class="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >
                            <option value="bank_transfer" {{ old('payment_method', $order->payment_method) === 'bank_transfer' ? 'selected' : '' }}>
                                Transfer Bank
                            </option>
                            <option value="qris" {{ old('payment_method', $order->payment_method) === 'qris' ? 'selected' : '' }}>
                                QRIS
                            </option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                            Foto / Dokumen Bukti Transfer
                        </label>
                        <div class="relative border-2 border-dashed border-slate-300 rounded-xl p-4 text-center hover:border-blue-400 bg-slate-50/50 transition-colors">
                            <input
                                type="file"
                                id="proofInput"
                                name="proof_file"
                                required
                                accept=".jpg,.jpeg,.png,.pdf"
                                class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                                onchange="if(this.files && this.files[0]) document.getElementById('proofName').textContent = this.files[0].name;"
                            >
                            <div class="flex flex-col items-center pointer-events-none">
                                <x-icon name="upload" class="w-6 h-6 text-slate-400 mb-1" />
                                <p id="proofName" class="text-xs font-medium text-slate-700">Pilih berkas bukti pembayaran</p>
                                <p class="text-[10px] text-slate-400 mt-0.5">JPG, PNG, atau PDF (Maks. 20 MB)</p>
                            </div>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-100">
                        <x-button type="submit" variant="primary" class="w-full py-2.5">
                            <x-icon name="check" class="w-4 h-4" />
                            <span>Kirim Bukti Pembayaran</span>
                        </x-button>
                        <p class="text-[11px] text-slate-400 text-center mt-2">
                            Setelah dikirim, status akan menjadi "Menunggu Verifikasi" dan diperiksa petugas percetakan.
                        </p>
                    </div>
                </form>
            </x-card>
        </div>
    </div>
</x-layouts.app>

