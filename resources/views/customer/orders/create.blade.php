<x-layouts.app title="Buat Pesanan Baru">
    <div class="mb-6">
        <a href="{{ route('customer.dashboard') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800 mb-2">
            <x-icon name="arrow-left" class="w-4 h-4" />
            <span>Kembali ke Dashboard</span>
        </a>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Formulir Pemesanan Cetak</h1>
        <p class="text-sm text-slate-500 mt-0.5">Unggah berkas dokumen Anda dan sesuaikan spesifikasi cetak</p>
    </div>

    <form id="orderForm" method="POST" action="{{ route('customer.orders.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        @csrf

        <!-- Left / Form Inputs (2 Columns on Large Screens) -->
        <div class="lg:col-span-2 space-y-6">
            <!-- 1. Upload File Section -->
            <x-card title="1. Unggah Berkas Dokumen" subtitle="Format yang didukung: PDF, DOCX, JPG, JPEG, PNG (Maksimal 20 MB)">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Pilih Berkas</label>
                    <div class="relative border-2 border-dashed border-slate-300 rounded-xl p-6 text-center hover:border-blue-400 bg-slate-50/50 transition-colors">
                        <input
                            type="file"
                            id="fileInput"
                            name="file"
                            required
                            accept=".pdf,.docx,.doc,.jpg,.jpeg,.png"
                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                            onchange="handleFileSelect(this)"
                        >
                        <div class="flex flex-col items-center pointer-events-none">
                            <div class="w-12 h-12 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center mb-2">
                                <x-icon name="upload" class="w-6 h-6" />
                            </div>
                            <p id="fileNameDisplay" class="text-sm font-semibold text-slate-800">Klik atau seret berkas ke area ini</p>
                            <p id="fileSizeDisplay" class="text-xs text-slate-500 mt-1">PDF, DOCX, JPG, PNG (Maks. 20 MB)</p>
                        </div>
                    </div>
                    <p class="text-xs text-slate-500 mt-2 flex items-center gap-1.5">
                        <x-icon name="shield" class="w-4 h-4 text-slate-400" />
                        <span>Berkas Anda disimpan secara privat dan hanya dapat diakses oleh Anda dan staf percetakan.</span>
                    </p>
                </div>
            </x-card>

            <!-- 2. Service & Options -->
            <x-card title="2. Pilih Layanan & Spesifikasi">
                <div class="space-y-4">
                    <!-- Service Select -->
                    <div>
                        <label for="service_id" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Jenis Layanan</label>
                        <select
                            id="service_id"
                            name="service_id"
                            required
                            class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                            onchange="handleServiceChange()"
                        >
                            <option value="">-- Pilih Layanan Percetakan --</option>
                            @foreach ($services as $srv)
                                <option
                                    value="{{ $srv->id }}"
                                    data-price="{{ $srv->base_price }}"
                                    data-category="{{ $srv->category }}"
                                    data-unit="{{ $srv->unit }}"
                                    {{ (old('service_id') == $srv->id || request('service_id') == $srv->id) ? 'selected' : '' }}
                                >
                                    {{ $srv->name }} (Rp {{ number_format($srv->base_price, 0, ',', '.') }}/{{ $srv->unit }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Dynamic Options Container -->
                    <div id="optionsContainer" class="space-y-3 pt-3 border-t border-slate-100 hidden">
                        <span class="text-xs font-bold text-slate-800 uppercase tracking-wider block">Pilihan Spesifikasi Tambahan</span>
                        <div id="optionsList" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <!-- Populated via JavaScript -->
                        </div>
                    </div>

                    <!-- Quantity & Page Count -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-3 border-t border-slate-100">
                        <div>
                            <label for="page_count" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                                Jumlah Halaman Dokumen
                            </label>
                            <input
                                type="number"
                                id="page_count"
                                name="page_count"
                                value="{{ old('page_count', 1) }}"
                                min="1"
                                max="10000"
                                required
                                class="w-full px-3.5 py-2 text-sm rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                                oninput="triggerPriceCalculation()"
                            >
                            <span class="text-[11px] text-slate-500 mt-1 block">Halaman yang ditagihkan untuk dicetak</span>
                        </div>

                        <div>
                            <label for="quantity" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                                Jumlah Salinan / Eksemplar
                            </label>
                            <input
                                type="number"
                                id="quantity"
                                name="quantity"
                                value="{{ old('quantity', 1) }}"
                                min="1"
                                max="1000"
                                required
                                class="w-full px-3.5 py-2 text-sm rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                                oninput="triggerPriceCalculation()"
                            >
                            <span class="text-[11px] text-slate-500 mt-1 block">Berapa set dokumen yang ingin dicetak</span>
                        </div>
                    </div>

                    <!-- Notes -->
                    <div class="pt-3 border-t border-slate-100">
                        <label for="notes" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Catatan Tambahan untuk Petugas (Opsional)</label>
                        <textarea
                            id="notes"
                            name="notes"
                            rows="2"
                            class="w-full px-3.5 py-2 text-sm rounded-lg border border-slate-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Contoh: Cetak mulai halaman 3 sampai 15 saja, atau jilid rapi sisi kiri."
                        >{{ old('notes') }}</textarea>
                    </div>
                </div>
            </x-card>
        </div>

        <!-- Right / Live Estimation Summary (1 Column) -->
        <div class="space-y-6">
            <x-card title="Ringkasan Estimasi Biaya" class="sticky top-20">
                <div class="space-y-3 text-xs text-slate-600">
                    <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                        <span>Layanan Terpilih:</span>
                        <strong id="summaryService" class="text-slate-900 font-semibold">-</strong>
                    </div>

                    <div class="flex items-center justify-between">
                        <span>Harga Satuan (Dasar + Opsi):</span>
                        <span id="summaryUnitPrice" class="font-medium text-slate-800">Rp 0</span>
                    </div>

                    <div class="flex items-center justify-between">
                        <span>Halaman:</span>
                        <span id="summaryPages" class="font-medium text-slate-800">1</span>
                    </div>

                    <div class="flex items-center justify-between">
                        <span>Jumlah Salinan:</span>
                        <span id="summaryQuantity" class="font-medium text-slate-800">1</span>
                    </div>

                    <div id="summaryOptionsBreakdown" class="pt-2 border-t border-slate-100 space-y-1 hidden">
                        <span class="font-semibold text-slate-700 block">Rincian Opsi:</span>
                        <div id="summaryOptionsList" class="space-y-1 text-slate-500"></div>
                    </div>

                    <div class="pt-3 border-t border-slate-200 flex items-baseline justify-between text-base">
                        <span class="font-bold text-slate-900">Total Biaya:</span>
                        <span id="summaryTotal" class="font-extrabold text-blue-600 text-lg">Rp 0</span>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-slate-100">
                    <x-button type="submit" variant="primary" class="w-full py-2.5">
                        <x-icon name="check" class="w-4 h-4" />
                        <span>Konfirmasi & Buat Pesanan</span>
                    </x-button>
                    <p class="text-[11px] text-slate-400 text-center mt-2">
                        Total dihitung ulang di server untuk menjamin akurasi.
                    </p>
                </div>
            </x-card>
        </div>
    </form>

    <!-- Client-Side Data & Script for Dynamic Options and Live Recalculation -->
    <script>
        const servicesData = @json($services);

        function handleFileSelect(input) {
            if (input.files && input.files[0]) {
                const file = input.files[0];
                const sizeMb = (file.size / (1024 * 1024)).toFixed(2);
                if (file.size > 20 * 1024 * 1024) {
                    alert('Ukuran berkas melebihi batas 20 MB! Silakan pilih berkas yang lebih kecil.');
                    input.value = '';
                    document.getElementById('fileNameDisplay').textContent = 'Klik atau seret berkas ke area ini';
                    document.getElementById('fileSizeDisplay').textContent = 'PDF, DOCX, JPG, PNG (Maks. 20 MB)';
                    return;
                }
                document.getElementById('fileNameDisplay').textContent = file.name;
                document.getElementById('fileSizeDisplay').textContent = `${sizeMb} MB — Berkas siap diunggah`;
            }
        }

        function handleServiceChange() {
            const serviceId = document.getElementById('service_id').value;
            const optionsContainer = document.getElementById('optionsContainer');
            const optionsList = document.getElementById('optionsList');

            optionsList.innerHTML = '';

            if (!serviceId) {
                optionsContainer.classList.add('hidden');
                triggerPriceCalculation();
                return;
            }

            const service = servicesData.find(s => s.id == serviceId);
            if (!service || !service.active_options || service.active_options.length === 0) {
                optionsContainer.classList.add('hidden');
                triggerPriceCalculation();
                return;
            }

            optionsContainer.classList.remove('hidden');

            // Group options by option_type
            const grouped = {};
            service.active_options.forEach(opt => {
                if (!grouped[opt.option_type]) grouped[opt.option_type] = [];
                grouped[opt.option_type].push(opt);
            });

            for (const [type, opts] of Object.entries(grouped)) {
                const groupDiv = document.createElement('div');
                groupDiv.className = 'p-3 rounded-lg border border-slate-200 bg-slate-50/50';

                const title = document.createElement('label');
                title.className = 'block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5';
                title.textContent = formatOptionType(type);
                groupDiv.appendChild(title);

                const select = document.createElement('select');
                select.name = 'options[]';
                select.className = 'w-full px-2.5 py-1.5 text-xs rounded border border-slate-300 bg-white focus:outline-none focus:ring-1 focus:ring-blue-500';
                select.onchange = triggerPriceCalculation;

                // Add default empty option if optional or list options
                opts.forEach((opt, idx) => {
                    const optionEl = document.createElement('option');
                    optionEl.value = opt.id;
                    const addText = parseFloat(opt.additional_price) > 0 ? ` (+Rp ${parseInt(opt.additional_price).toLocaleString('id-ID')})` : '';
                    optionEl.textContent = `${opt.option_name}${addText}`;
                    select.appendChild(optionEl);
                });

                groupDiv.appendChild(select);
                optionsList.appendChild(groupDiv);
            }

            triggerPriceCalculation();
        }

        function formatOptionType(type) {
            const map = {
                'paper_size': 'Ukuran Kertas',
                'color_type': 'Pilihan Warna',
                'paper_type': 'Jenis Kertas',
                'side_type': 'Sisi Cetak',
                'finishing': 'Finishing / Jilid',
                'resolution': 'Resolusi Scan'
            };
            return map[type] || type.replace('_', ' ');
        }

        let calcTimeout = null;

        function triggerPriceCalculation() {
            clearTimeout(calcTimeout);
            calcTimeout = setTimeout(fetchPriceCalculation, 150);
        }

        async function fetchPriceCalculation() {
            const serviceId = document.getElementById('service_id').value;
            const pageCount = parseInt(document.getElementById('page_count').value) || 1;
            const quantity = parseInt(document.getElementById('quantity').value) || 1;

            if (!serviceId) {
                document.getElementById('summaryService').textContent = '-';
                document.getElementById('summaryUnitPrice').textContent = 'Rp 0';
                document.getElementById('summaryTotal').textContent = 'Rp 0';
                document.getElementById('summaryOptionsBreakdown').classList.add('hidden');
                return;
            }

            const selectedOptions = Array.from(document.querySelectorAll('select[name="options[]"]'))
                .map(s => parseInt(s.value))
                .filter(v => !isNaN(v));

            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            try {
                const response = await fetch("{{ route('customer.orders.calculate_price') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        service_id: serviceId,
                        page_count: pageCount,
                        quantity: quantity,
                        options: selectedOptions
                    })
                });

                const json = await response.json();
                if (json.success) {
                    const data = json.data;
                    document.getElementById('summaryService').textContent = data.service_name;
                    document.getElementById('summaryUnitPrice').textContent = 'Rp ' + parseInt(data.unit_price).toLocaleString('id-ID');
                    document.getElementById('summaryPages').textContent = data.page_count;
                    document.getElementById('summaryQuantity').textContent = data.quantity;
                    document.getElementById('summaryTotal').textContent = 'Rp ' + parseInt(data.subtotal).toLocaleString('id-ID');

                    const optionsDiv = document.getElementById('summaryOptionsBreakdown');
                    const optionsList = document.getElementById('summaryOptionsList');
                    if (data.options && data.options.length > 0) {
                        optionsDiv.classList.remove('hidden');
                        optionsList.innerHTML = data.options.map(o => `
                            <div class="flex justify-between">
                                <span>${o.option_name}</span>
                                <span>+Rp ${parseInt(o.additional_price).toLocaleString('id-ID')}</span>
                            </div>
                        `).join('');
                    } else {
                        optionsDiv.classList.add('hidden');
                    }
                }
            } catch (err) {
                console.error('Calculation error:', err);
            }
        }

        // Initialize on load if pre-selected
        document.addEventListener('DOMContentLoaded', () => {
            if (document.getElementById('service_id').value) {
                handleServiceChange();
            }
        });
    </script>
</x-layouts.app>

