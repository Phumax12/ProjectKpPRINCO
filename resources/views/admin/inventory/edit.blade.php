<x-layouts.app :title="'Edit Item: ' . $item->name">
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('admin.inventory.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 mb-2">
                <x-icon name="arrow-left" class="w-4 h-4" />
                <span>Kembali ke Inventori</span>
            </a>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Edit Item Inventori</h1>
            <p class="text-sm text-slate-500 mt-0.5">Ubah nama, satuan, dan ambang batas stok minimum</p>
        </div>

        <x-card>
            <form method="POST" action="{{ route('admin.inventory.update', $item) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="sku" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Kode SKU</label>
                        <input
                            type="text"
                            id="sku"
                            name="sku"
                            value="{{ old('sku', $item->sku) }}"
                            required
                            class="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 bg-white font-mono focus:outline-none focus:ring-2 focus:ring-blue-500"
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
                            <option value="kertas" {{ $item->category === 'kertas' ? 'selected' : '' }}>Kertas (per lembar)</option>
                            <option value="atk" {{ $item->category === 'atk' ? 'selected' : '' }}>ATK & Perlengkapan Jilid</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Nama Item Bahan</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $item->name) }}"
                        required
                        class="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="unit" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Satuan</label>
                        <input
                            type="text"
                            id="unit"
                            name="unit"
                            value="{{ old('unit', $item->unit) }}"
                            required
                            class="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >
                    </div>

                    <div>
                        <label for="min_stock" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Batas Minimum Peringatan</label>
                        <input
                            type="number"
                            id="min_stock"
                            name="min_stock"
                            value="{{ old('min_stock', $item->min_stock) }}"
                            min="0"
                            step="0.01"
                            required
                            class="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >
                    </div>
                </div>

                <div class="flex items-center gap-2 pt-2">
                    <input
                        type="checkbox"
                        id="is_active"
                        name="is_active"
                        value="1"
                        {{ $item->is_active ? 'checked' : '' }}
                        class="rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                    >
                    <label for="is_active" class="text-xs text-slate-700 font-medium cursor-pointer">Item Aktif</label>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2">
                    <x-button href="{{ route('admin.inventory.index') }}" variant="secondary" size="md">
                        Batal
                    </x-button>
                    <x-button type="submit" variant="primary" size="md">
                        Simpan Perubahan
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>
</x-layouts.app>

