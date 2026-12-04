<x-layouts.app :title="'Riwayat Mutasi: ' . $item->name">
    <div class="mb-6">
        <a href="{{ route('admin.inventory.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 mb-2">
            <x-icon name="arrow-left" class="w-4 h-4" />
            <span>Kembali ke Inventori</span>
        </a>
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Riwayat Mutasi Stok</h1>
                <p class="text-sm text-slate-500 mt-0.5">
                    Item: <strong class="text-slate-800">{{ $item->name }}</strong> (SKU: {{ $item->sku }}) &bull; Stok Sekarang: <strong class="text-blue-600">{{ (float) $item->current_stock }} {{ $item->unit }}</strong>
                </p>
            </div>
        </div>
    </div>

    @if ($movements->isNotEmpty())
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-semibold uppercase tracking-wider">
                        <tr>
                            <th class="px-5 py-3">Waktu</th>
                            <th class="px-5 py-3">Tipe Mutasi</th>
                            <th class="px-5 py-3 text-right">Jumlah</th>
                            <th class="px-5 py-3 text-right">Saldo Sebelum</th>
                            <th class="px-5 py-3 text-right">Saldo Sesudah</th>
                            <th class="px-5 py-3">Alasan / Referensi</th>
                            <th class="px-5 py-3">Pelaku</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @foreach ($movements as $mov)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3 text-slate-500 whitespace-nowrap">
                                    {{ $mov->created_at->format('d/m/Y H:i:s') }}
                                </td>
                                <td class="px-5 py-3 whitespace-nowrap">
                                    @if ($mov->type === 'in')
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-bold text-[11px]">
                                            <x-icon name="arrow-right" class="w-3 h-3 rotate-45 text-emerald-600" />
                                            <span>Masuk</span>
                                        </span>
                                    @elseif ($mov->type === 'out')
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-rose-50 text-rose-700 font-bold text-[11px]">
                                            <x-icon name="arrow-right" class="w-3 h-3 -rotate-45 text-rose-600" />
                                            <span>Keluar</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 font-bold text-[11px]">
                                            <span>Penyesuaian</span>
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-3 text-right font-extrabold whitespace-nowrap {{ $mov->type === 'in' ? 'text-emerald-600' : ($mov->type === 'out' ? 'text-rose-600' : 'text-blue-600') }}">
                                    {{ $mov->type === 'in' ? '+' : ($mov->type === 'out' ? '-' : '') }}{{ (float) $mov->quantity }} {{ $item->unit }}
                                </td>
                                <td class="px-5 py-3 text-right text-slate-500 whitespace-nowrap">
                                    {{ (float) $mov->before_stock }}
                                </td>
                                <td class="px-5 py-3 text-right font-bold text-slate-900 whitespace-nowrap">
                                    {{ (float) $mov->after_stock }}
                                </td>
                                <td class="px-5 py-3">
                                    <div class="text-slate-800 font-medium">{{ $mov->reason }}</div>
                                    @if ($mov->order)
                                        <a href="{{ route('admin.orders.show', $mov->order) }}" class="text-blue-600 hover:text-blue-800 text-[11px] font-mono">
                                            #{{ $mov->order->order_number }}
                                        </a>
                                    @endif
                                </td>
                                <td class="px-5 py-3 whitespace-nowrap text-slate-600">
                                    {{ $mov->user?->name ?? 'Sistem' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($movements->hasPages())
                <div class="px-5 py-3 border-t border-slate-100">
                    {{ $movements->links() }}
                </div>
            @endif
        </div>
    @else
        <x-empty-state
            icon="history"
            title="Belum ada riwayat mutasi"
            description="Perubahan stok masuk, pemakaian, dan penyesuaian akan tercatat di sini."
        />
    @endif
</x-layouts.app>

