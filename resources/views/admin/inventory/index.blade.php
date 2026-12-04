<x-layouts.app title="Inventori Kertas & ATK">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Inventori Kertas & ATK</h1>
            <p class="text-sm text-slate-500 mt-0.5">Kelola persediaan bahan baku, batas minimum, dan pencatatan mutasi</p>
        </div>
        <div>
            <x-button href="{{ route('admin.inventory.create') }}" variant="primary" size="md">
                <x-icon name="plus" class="w-4 h-4" />
                <span>Tambah Item Bahan</span>
            </x-button>
        </div>
    </div>

    @if ($lowStockCount > 0)
        <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                    <x-icon name="alert-circle" class="w-5 h-5" />
                </div>
                <div>
                    <h4 class="text-sm font-bold text-rose-900">Perhatian: Ada {{ $lowStockCount }} Item Stok Kritis</h4>
                    <p class="text-xs text-rose-700 mt-0.5">Stok berada pada atau di bawah batas minimum yang ditentukan.</p>
                </div>
            </div>
            <a
                href="{{ request('low_stock') ? route('admin.inventory.index') : route('admin.inventory.index', ['low_stock' => 1]) }}"
                class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-rose-600 text-white hover:bg-rose-700"
            >
                {{ request('low_stock') ? 'Tampilkan Semua' : 'Filter Kritis' }}
            </a>
        </div>
    @endif

    <!-- Filters -->
    <x-card class="mb-6 p-4">
        <form method="GET" action="{{ route('admin.inventory.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari SKU atau nama bahan..."
                    class="w-full px-3 py-1.5 text-xs rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>
            <div>
                <select name="category" class="w-full px-3 py-1.5 text-xs rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Semua Kategori --</option>
                    <option value="kertas" {{ request('category') === 'kertas' ? 'selected' : '' }}>Kertas</option>
                    <option value="atk" {{ request('category') === 'atk' ? 'selected' : '' }}>ATK & Jilid</option>
                </select>
            </div>
            <div>
                <label class="flex items-center gap-2 text-xs text-slate-700 pt-2 cursor-pointer">
                    <input type="checkbox" name="low_stock" value="1" {{ request('low_stock') ? 'checked' : '' }} class="rounded border-slate-300 text-blue-600">
                    <span>Hanya Stok Kritis &le; Minimum</span>
                </label>
            </div>
            <div class="flex items-center gap-2">
                <x-button type="submit" variant="secondary" size="sm" class="w-full">
                    <x-icon name="filter" class="w-3.5 h-3.5" />
                    <span>Filter</span>
                </x-button>
                @if (request()->hasAny(['search', 'category', 'low_stock']))
                    <a href="{{ route('admin.inventory.index') }}" class="p-1.5 text-slate-400 hover:text-slate-600" title="Reset filter">
                        <x-icon name="x" class="w-4 h-4" />
                    </a>
                @endif
            </div>
        </form>
    </x-card>

    @if ($items->isNotEmpty())
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-semibold uppercase tracking-wider">
                        <tr>
                            <th class="px-5 py-3">SKU</th>
                            <th class="px-5 py-3">Nama Bahan</th>
                            <th class="px-5 py-3">Kategori</th>
                            <th class="px-5 py-3">Satuan</th>
                            <th class="px-5 py-3 text-right">Stok Saat Ini</th>
                            <th class="px-5 py-3 text-right">Stok Minimum</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-center">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @foreach ($items as $item)
                            @php
                                $isLow = $item->isLowStock();
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition-colors {{ $isLow ? 'bg-rose-50/30' : '' }}">
                                <td class="px-5 py-3.5 font-mono font-bold text-slate-800 whitespace-nowrap">
                                    {{ $item->sku }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="font-bold text-slate-900 text-sm">{{ $item->name }}</div>
                                </td>
                                <td class="px-5 py-3.5 uppercase font-semibold text-slate-600 whitespace-nowrap">
                                    {{ $item->category }}
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    {{ $item->unit }}
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <span class="text-base font-extrabold {{ $isLow ? 'text-rose-600' : 'text-slate-900' }}">
                                        {{ (float) $item->current_stock }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right text-slate-500 whitespace-nowrap">
                                    {{ (float) $item->min_stock }}
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    @if ($isLow)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-800 font-bold text-[11px]">
                                            <x-icon name="alert-triangle" class="w-3 h-3 text-rose-600" />
                                            <span>Kritis</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-semibold text-[11px]">
                                            <span>Aman</span>
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-center whitespace-nowrap">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <button
                                            type="button"
                                            onclick="openAdjustModal({{ $item->id }}, '{{ addslashes($item->name) }}', '{{ $item->unit }}', {{ $item->current_stock }})"
                                            class="px-2.5 py-1 text-xs font-semibold rounded bg-blue-50 text-blue-700 hover:bg-blue-100"
                                        >
                                            Stok Masuk / Sesuaikan
                                        </button>
                                        <a href="{{ route('admin.inventory.movements', $item) }}" class="p-1 text-slate-500 hover:text-slate-800" title="Riwayat Mutasi">
                                            <x-icon name="history" class="w-4 h-4" />
                                        </a>
                                        <a href="{{ route('admin.inventory.edit', $item) }}" class="p-1 text-slate-500 hover:text-slate-800" title="Edit Item">
                                            <x-icon name="edit-2" class="w-4 h-4" />
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($items->hasPages())
                <div class="px-5 py-3 border-t border-slate-100">
                    {{ $items->links() }}
                </div>
            @endif
        </div>
    @else
        <x-empty-state
            icon="boxes"
            title="Tidak ada item inventori ditemukan"
            description="Tambahkan item persediaan kertas dan ATK percetakan."
        >
            <x-button href="{{ route('admin.inventory.create') }}" variant="primary" size="sm">
                Tambah Item Baru
            </x-button>
        </x-empty-state>
    @endif

    <!-- Modal Adjust Stock -->
    <div id="adjustModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl max-w-md w-full p-6 shadow-xl">
            <h3 class="text-base font-bold text-slate-900 mb-1" id="adjustItemName">Penyesuaian Stok</h3>
            <p class="text-xs text-slate-500 mb-4" id="adjustCurrentStock">Stok saat ini: -</p>

            <form id="adjustForm" method="POST" action="">
                @csrf
                <div class="space-y-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Tipe Mutasi</label>
                        <select name="type" required class="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 bg-white">
                            <option value="in">Stok Masuk (Menambahkan ke stok saat ini)</option>
                            <option value="adjustment">Penyesuaian Fisik (Mengubah total stok ke angka baru)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Jumlah (<span id="adjustUnitLabel">satuan</span>)</label>
                        <input
                            type="number"
                            name="quantity"
                            required
                            min="0.01"
                            step="0.01"
                            class="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 bg-white"
                            placeholder="Contoh: 500"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Alasan Perubahan (Wajib)</label>
                        <textarea
                            name="reason"
                            required
                            rows="2"
                            class="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 bg-white"
                            placeholder="Contoh: Pembelian rim kertas baru dari supplier / Opname fisik bulanan"
                        ></textarea>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 pt-4 mt-4 border-t border-slate-100">
                    <button
                        type="button"
                        onclick="document.getElementById('adjustModal').classList.add('hidden')"
                        class="px-3.5 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-100 rounded-lg"
                    >
                        Tutup
                    </button>
                    <x-button type="submit" variant="primary" size="sm">
                        Simpan Mutasi Stok
                    </x-button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openAdjustModal(itemId, name, unit, current) {
            document.getElementById('adjustItemName').textContent = 'Stok Masuk / Penyesuaian: ' + name;
            document.getElementById('adjustCurrentStock').textContent = `Stok saat ini: ${current} ${unit}`;
            document.getElementById('adjustUnitLabel').textContent = unit;
            document.getElementById('adjustForm').action = `/admin/inventory/${itemId}/adjust`;
            document.getElementById('adjustModal').classList.remove('hidden');
        }
    </script>
</x-layouts.app>

