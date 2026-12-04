<x-layouts.app title="Verifikasi Pembayaran">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Verifikasi Pembayaran</h1>
            <p class="text-sm text-slate-500 mt-0.5">Pemeriksaan manual bukti transfer bank & QRIS dari pelanggan</p>
        </div>
    </div>

    <!-- Status Tabs -->
    <div class="flex items-center gap-2 mb-6 border-b border-slate-200 pb-2">
        <a
            href="{{ route('admin.payments.index', ['status' => 'menunggu_verifikasi']) }}"
            class="px-3.5 py-1.5 text-xs font-semibold rounded-lg {{ $status === 'menunggu_verifikasi' ? 'bg-amber-100 text-amber-800' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}"
        >
            Menunggu Verifikasi
        </a>
        <a
            href="{{ route('admin.payments.index', ['status' => 'terverifikasi']) }}"
            class="px-3.5 py-1.5 text-xs font-semibold rounded-lg {{ $status === 'terverifikasi' ? 'bg-emerald-100 text-emerald-800' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}"
        >
            Terverifikasi
        </a>
        <a
            href="{{ route('admin.payments.index', ['status' => 'ditolak']) }}"
            class="px-3.5 py-1.5 text-xs font-semibold rounded-lg {{ $status === 'ditolak' ? 'bg-rose-100 text-rose-800' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}"
        >
            Ditolak
        </a>
        <a
            href="{{ route('admin.payments.index', ['status' => 'all']) }}"
            class="px-3.5 py-1.5 text-xs font-semibold rounded-lg {{ $status === 'all' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}"
        >
            Semua
        </a>
    </div>

    @if ($proofs->isNotEmpty())
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-semibold uppercase tracking-wider">
                        <tr>
                            <th class="px-5 py-3">No. Pesanan</th>
                            <th class="px-5 py-3">Pelanggan</th>
                            <th class="px-5 py-3">Metode</th>
                            <th class="px-5 py-3 text-right">Nominal Tagihan</th>
                            <th class="px-5 py-3">Waktu Unggah</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-center">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @foreach ($proofs as $proof)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-5 py-3.5 font-mono font-bold text-slate-900 whitespace-nowrap">
                                    <a href="{{ route('admin.payments.show', $proof) }}" class="text-blue-600 hover:text-blue-800">
                                        #{{ $proof->order?->order_number }}
                                    </a>
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <div class="font-medium text-slate-900">{{ $proof->order?->user?->name ?? 'Pelanggan' }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $proof->order?->user?->email }}</div>
                                </td>
                                <td class="px-5 py-3.5 uppercase font-semibold text-slate-800 whitespace-nowrap">
                                    {{ str_replace('_', ' ', $proof->payment_method) }}
                                </td>
                                <td class="px-5 py-3.5 text-right font-bold text-slate-900 whitespace-nowrap">
                                    Rp {{ number_format($proof->order?->total_price ?? 0, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-3.5 text-slate-500 whitespace-nowrap">
                                    {{ $proof->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <x-status-badge :status="$proof->status" type="payment" />
                                </td>
                                <td class="px-5 py-3.5 text-center whitespace-nowrap">
                                    <x-button href="{{ route('admin.payments.show', $proof) }}" variant="secondary" size="sm">
                                        Periksa Bukti
                                    </x-button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($proofs->hasPages())
                <div class="px-5 py-3 border-t border-slate-100">
                    {{ $proofs->links() }}
                </div>
            @endif
        </div>
    @else
        <x-empty-state
            icon="credit-card"
            title="Tidak ada data bukti pembayaran"
            description="Tidak ada bukti pembayaran dengan status ini."
        />
    @endif
</x-layouts.app>

