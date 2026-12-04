<x-layouts.app :title="'Edit Layanan: ' . $service->name">
    <div class="mb-6">
        <a href="{{ route('admin.services.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 mb-2">
            <x-icon name="arrow-left" class="w-4 h-4" />
            <span>Kembali ke Katalog Layanan</span>
        </a>
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">{{ $service->name }}</h1>
                <p class="text-sm text-slate-500 mt-0.5">Edit harga dasar, spesifikasi opsi tambahan, dan konsumsi bahan baku</p>
            </div>
            <div>
                @if ($service->is_active)
                    <span class="px-2.5 py-1 text-xs rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 font-semibold">Aktif</span>
                @else
                    <span class="px-2.5 py-1 text-xs rounded-full bg-slate-100 text-slate-600 border border-slate-200">Nonaktif</span>
                @endif
            </div>
        </div>
    </div>

    <div class="space-y-6">
        <!-- 1. Edit Service Base Info -->
        <x-card title="Informasi Dasar Layanan">
            <form method="POST" action="{{ route('admin.services.update', $service) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Nama Layanan</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $service->name) }}"
                            required
                            class="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >
                    </div>

                    <div>
                        <label for="category" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Kategori</label>
                        <select
                            id="category"
                            name="category"
                            required
                            class="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >
                            <option value="print" {{ $service->category === 'print' ? 'selected' : '' }}>Print</option>
                            <option value="fotokopi" {{ $service->category === 'fotokopi' ? 'selected' : '' }}>Fotokopi</option>
                            <option value="scan" {{ $service->category === 'scan' ? 'selected' : '' }}>Scan</option>
                            <option value="jilid" {{ $service->category === 'jilid' ? 'selected' : '' }}>Jilid</option>
                            <option value="laminasi" {{ $service->category === 'laminasi' ? 'selected' : '' }}>Laminasi</option>
                            <option value="lainnya" {{ $service->category === 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="base_price" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Tarif Dasar (Rp)</label>
                        <input
                            type="number"
                            id="base_price"
                            name="base_price"
                            value="{{ old('base_price', $service->base_price) }}"
                            min="0"
                            step="50"
                            required
                            class="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >
                    </div>

                    <div>
                        <label for="unit" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Satuan</label>
                        <input
                            type="text"
                            id="unit"
                            name="unit"
                            value="{{ old('unit', $service->unit) }}"
                            required
                            class="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >
                    </div>
                </div>

                <div>
                    <label for="description" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Deskripsi</label>
                    <textarea
                        id="description"
                        name="description"
                        rows="2"
                        class="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >{{ old('description', $service->description) }}</textarea>
                </div>

                <div class="flex items-center gap-2">
                    <input
                        type="checkbox"
                        id="is_active"
                        name="is_active"
                        value="1"
                        {{ $service->is_active ? 'checked' : '' }}
                        class="rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                    >
                    <label for="is_active" class="text-xs text-slate-700 font-medium cursor-pointer">Layanan Aktif</label>
                </div>

                <div class="pt-3 border-t border-slate-100 flex justify-end">
                    <x-button type="submit" variant="primary" size="sm">
                        Simpan Perubahan Layanan
                    </x-button>
                </div>
            </form>
        </x-card>

        <!-- 2. Manage Options -->
        <x-card title="Opsi & Penambahan Tarif" subtitle="Kombinasi ukuran kertas, warna, jilid, atau laminasi yang mempengaruhi harga">
            <!-- Add Option Form -->
            <form method="POST" action="{{ route('admin.services.options.store', $service) }}" class="mb-4 p-3 bg-slate-50 border border-slate-200 rounded-lg grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
                @csrf
                <div>
                    <label class="block text-[11px] font-semibold text-slate-700 mb-1">Tipe Opsi</label>
                    <select name="option_type" required class="w-full px-2.5 py-1.5 text-xs rounded border border-slate-300 bg-white">
                        <option value="paper_size">Ukuran Kertas</option>
                        <option value="color_type">Warna / Tinta</option>
                        <option value="paper_type">Jenis Kertas</option>
                        <option value="side_type">Sisi Cetak</option>
                        <option value="finishing">Finishing / Jilid</option>
                        <option value="resolution">Resolusi</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-semibold text-slate-700 mb-1">Nama Opsi</label>
                    <input
                        type="text"
                        name="option_name"
                        required
                        placeholder="Contoh: A4, Full Color, HVS 80gr"
                        class="w-full px-2.5 py-1.5 text-xs rounded border border-slate-300 bg-white"
                    >
                </div>

                <div>
                    <label class="block text-[11px] font-semibold text-slate-700 mb-1">Tambahan Biaya (Rp)</label>
                    <input
                        type="number"
                        name="additional_price"
                        value="0"
                        min="0"
                        step="50"
                        required
                        class="w-full px-2.5 py-1.5 text-xs rounded border border-slate-300 bg-white"
                    >
                </div>

                <div>
                    <x-button type="submit" variant="primary" size="sm" class="w-full">
                        <x-icon name="plus" class="w-3.5 h-3.5" />
                        <span>Tambah Opsi</span>
                    </x-button>
                </div>
            </form>

            <!-- Options Table -->
            @if ($service->options->isNotEmpty())
                <div class="overflow-x-auto border border-slate-200 rounded-lg">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-semibold uppercase">
                            <tr>
                                <th class="px-4 py-2.5">Tipe Opsi</th>
                                <th class="px-4 py-2.5">Nama Opsi</th>
                                <th class="px-4 py-2.5 text-right">Tambahan Harga</th>
                                <th class="px-4 py-2.5 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @foreach ($service->options as $opt)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-2.5 font-semibold text-slate-800">
                                        {{ str_replace('_', ' ', $opt->option_type) }}
                                    </td>
                                    <td class="px-4 py-2.5">{{ $opt->option_name }}</td>
                                    <td class="px-4 py-2.5 text-right font-medium text-blue-600">
                                        +Rp {{ number_format($opt->additional_price, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-2.5 text-center">
                                        <form method="POST" action="{{ route('admin.services.options.destroy', [$service, $opt]) }}" onsubmit="return confirm('Hapus opsi ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-600 hover:text-rose-800 p-1">
                                                <x-icon name="trash-2" class="w-3.5 h-3.5" />
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-xs text-slate-500 italic">Belum ada opsi spesifikasi tambahan untuk layanan ini.</p>
            @endif
        </x-card>

        <!-- 3. Material Consumption Mapping -->
        <x-card title="Pemetaan Bahan Baku (Inventori Kertas & ATK)" subtitle="Menghubungkan layanan dengan stok bahan yang otomatis dipotong saat pesanan diproses">
            <form method="POST" action="{{ route('admin.services.materials.sync', $service) }}" class="mb-4 p-3 bg-slate-50 border border-slate-200 rounded-lg grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
                @csrf
                <div>
                    <label class="block text-[11px] font-semibold text-slate-700 mb-1">Pilih Item Bahan di Inventori</label>
                    <select name="inventory_item_id" required class="w-full px-2.5 py-1.5 text-xs rounded border border-slate-300 bg-white">
                        @foreach ($inventoryItems as $inv)
                            <option value="{{ $inv->id }}">{{ $inv->name }} ({{ $inv->sku }}) - Stok: {{ $inv->current_stock }} {{ $inv->unit }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-semibold text-slate-700 mb-1">Pengali Pemakaian per Unit</label>
                    <input
                        type="number"
                        name="multiplier"
                        value="1.0"
                        min="0.001"
                        step="0.001"
                        required
                        class="w-full px-2.5 py-1.5 text-xs rounded border border-slate-300 bg-white"
                        placeholder="1.0"
                    >
                    <span class="text-[10px] text-slate-400 block mt-0.5">Misal: 1 lembar kertas per halaman cetak</span>
                </div>

                <div>
                    <x-button type="submit" variant="primary" size="sm" class="w-full">
                        <x-icon name="plus" class="w-3.5 h-3.5" />
                        <span>Simpan Bahan</span>
                    </x-button>
                </div>
            </form>

            @if ($service->materials->isNotEmpty())
                <div class="overflow-x-auto border border-slate-200 rounded-lg">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-semibold uppercase">
                            <tr>
                                <th class="px-4 py-2.5">Bahan Inventori</th>
                                <th class="px-4 py-2.5">SKU</th>
                                <th class="px-4 py-2.5 text-center">Pengali Konsumsi</th>
                                <th class="px-4 py-2.5 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @foreach ($service->materials as $mat)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-2.5 font-bold text-slate-800">{{ $mat->inventoryItem?->name }}</td>
                                    <td class="px-4 py-2.5 font-mono text-slate-500">{{ $mat->inventoryItem?->sku }}</td>
                                    <td class="px-4 py-2.5 text-center font-medium">{{ (float) $mat->multiplier }} &times; per {{ $service->unit }}</td>
                                    <td class="px-4 py-2.5 text-center">
                                        <form method="POST" action="{{ route('admin.services.materials.destroy', [$service, $mat]) }}" onsubmit="return confirm('Hapus pemetaan bahan ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-600 hover:text-rose-800 p-1">
                                                <x-icon name="trash-2" class="w-3.5 h-3.5" />
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-xs text-slate-500 italic">Belum ada bahan baku yang terhubung dengan layanan ini.</p>
            @endif
        </x-card>
    </div>
</x-layouts.app>

