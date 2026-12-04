<x-layouts.app title="Tambah Layanan Baru">
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('admin.services.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 mb-2">
                <x-icon name="arrow-left" class="w-4 h-4" />
                <span>Kembali ke Daftar Layanan</span>
            </a>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Tambah Layanan Baru</h1>
            <p class="text-sm text-slate-500 mt-0.5">Definisikan nama, tarif dasar, dan kategori layanan</p>
        </div>

        <x-card>
            <form method="POST" action="{{ route('admin.services.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Nama Layanan</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        class="w-full px-3.5 py-2 text-sm rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Contoh: Cetak Brosur Full Color"
                    >
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="category" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Kategori</label>
                        <select
                            id="category"
                            name="category"
                            required
                            class="w-full px-3.5 py-2 text-sm rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >
                            <option value="print" {{ old('category') === 'print' ? 'selected' : '' }}>Print (Cetak Digital)</option>
                            <option value="fotokopi" {{ old('category') === 'fotokopi' ? 'selected' : '' }}>Fotokopi</option>
                            <option value="scan" {{ old('category') === 'scan' ? 'selected' : '' }}>Scan</option>
                            <option value="jilid" {{ old('category') === 'jilid' ? 'selected' : '' }}>Jilid Dokumen</option>
                            <option value="laminasi" {{ old('category') === 'laminasi' ? 'selected' : '' }}>Laminasi</option>
                            <option value="lainnya" {{ old('category') === 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                    </div>

                    <div>
                        <label for="unit" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Satuan Penjualan</label>
                        <input
                            type="text"
                            id="unit"
                            name="unit"
                            value="{{ old('unit', 'lembar') }}"
                            required
                            class="w-full px-3.5 py-2 text-sm rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Contoh: lembar, dokumen, buku"
                        >
                    </div>
                </div>

                <div>
                    <label for="base_price" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Tarif Dasar (Rp)</label>
                    <input
                        type="number"
                        id="base_price"
                        name="base_price"
                        value="{{ old('base_price', 0) }}"
                        min="0"
                        step="100"
                        required
                        class="w-full px-3.5 py-2 text-sm rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                    <span class="text-[11px] text-slate-500 mt-1 block">Tarif dasar sebelum penambahan biaya opsi</span>
                </div>

                <div>
                    <label for="description" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Deskripsi Layanan</label>
                    <textarea
                        id="description"
                        name="description"
                        rows="3"
                        class="w-full px-3.5 py-2 text-sm rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Deskripsi singkat mengenai layanan dan hasil cetak..."
                    >{{ old('description') }}</textarea>
                </div>

                <div class="flex items-center gap-2 pt-2">
                    <input
                        type="checkbox"
                        id="is_active"
                        name="is_active"
                        value="1"
                        checked
                        class="rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                    >
                    <label for="is_active" class="text-xs text-slate-700 font-medium cursor-pointer">Layanan aktif dan langsung tampil untuk pemesanan</label>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2">
                    <x-button href="{{ route('admin.services.index') }}" variant="secondary" size="md">
                        Batal
                    </x-button>
                    <x-button type="submit" variant="primary" size="md">
                        Simpan & Lanjutkan ke Opsi
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>
</x-layouts.app>

