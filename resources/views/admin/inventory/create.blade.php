<x-layouts.app title="Tambah Item Inventori">
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('admin.inventory.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 mb-2">
                <x-icon name="arrow-left" class="w-4 h-4" />
                <span>Kembali ke Inventori</span>
            </a>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Tambah Item Bahan Baru</h1>
            <p class="text-sm text-slate-500 mt-0.5">Daftarkan bahan kertas atau ATK ke persediaan toko</p>
        </div>

        <x-card>
            <form method="POST" action="{{ route('admin.inventory.store') }}" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="sku" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Kode SKU</label>
                        <input
                            type="text"
                            id="sku"
                            name="sku"
                            value="{{ old('sku') }}"
                            required
                            class="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 bg-white font-mono focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Contoh: KRT-HVS-A4-70"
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
                            <option value="kertas" {{ old('category') === 'kertas' ? 'selected' : '' }}>Kertas (per lembar)</option>
                            <option value="atk" {{ old('category') === 'atk' ? 'selected' : '' }}>ATK & Perlengkapan Jilid</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Nama Item Bahan</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        class="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Contoh: Kertas HVS A4 70gr"
                    >
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="unit" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Satuan</label>
                        <input
                            type="text"
                            id="unit"
                            name="unit"
                            value="{{ old('unit', 'lembar') }}"
                            required
                            class="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="lembar, buah, pak"
                        >
                    </div>

                    <div>
                        <label for="current_stock" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Stok Awal</label>
                        <input
                            type="number"
                            id="current_stock"
                            name="current_stock"
                            value="{{ old('current_stock', 0) }}"
                            min="0"
                            step="0.01"
                            required
                            class="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >
                    </div>

                    <div>
                        <label for="min_stock" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Batas Minimum</label>
                        <input
                            type="number"
                            id="min_stock"
                            name="min_stock"
                            value="{{ old('min_stock', 50) }}"
                            min="0"
                            step="0.01"
                            required
                            class="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2">
                    <x-button href="{{ route('admin.inventory.index') }}" variant="secondary" size="md">
                        Batal
                    </x-button>
                    <x-button type="submit" variant="primary" size="md">
                        Simpan Item Bahan
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>
</x-layouts.app>

