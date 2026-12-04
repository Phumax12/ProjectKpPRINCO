<x-layouts.app title="Layanan Fotokopi & Percetakan Digital">
    <!-- Hero Section -->
    <div class="py-12 md:py-16 text-center">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-blue-50 border border-blue-200 text-blue-700 text-xs font-semibold mb-6">
            <x-icon name="printer" class="w-4 h-4 text-blue-600" />
            <span>Percetakan & Fotokopi Cepat, Berkualitas, & Terpercaya</span>
        </div>
        <h1 class="text-3xl sm:text-5xl font-extrabold text-slate-900 tracking-tight max-w-3xl mx-auto leading-tight">
            Cetak Dokumen & Berkas Tanpa Antre di <span class="text-blue-600">PRINT.CO</span>
        </h1>
        <p class="text-slate-600 text-base sm:text-lg max-w-2xl mx-auto mt-4 leading-relaxed">
            Kirim berkas secara online, pilih spesifikasi cetak, pantau progres pekerjaan, dan bayar dengan transfer bank atau QRIS.
        </p>

        <div class="flex flex-wrap items-center justify-center gap-3 mt-8">
            @auth
                @if (auth()->user()->isCustomer())
                    <x-button href="{{ route('customer.orders.create') }}" variant="primary" size="lg">
                        <x-icon name="file-up" class="w-5 h-5" />
                        <span>Mulai Buat Pesanan</span>
                    </x-button>
                    <x-button href="{{ route('customer.dashboard') }}" variant="secondary" size="lg">
                        <span>Buka Dashboard Saya</span>
                    </x-button>
                @elseif (auth()->user()->isAdmin())
                    <x-button href="{{ route('admin.dashboard') }}" variant="primary" size="lg">
                        <span>Buka Admin Panel</span>
                    </x-button>
                @else
                    <x-button href="{{ route('employee.dashboard') }}" variant="primary" size="lg">
                        <span>Buka Dashboard Pegawai</span>
                    </x-button>
                @endif
            @else
                <x-button href="{{ route('register') }}" variant="primary" size="lg">
                    <span>Daftar Akun Pelanggan</span>
                </x-button>
                <x-button href="{{ route('login') }}" variant="secondary" size="lg">
                    <span>Masuk ke Akun</span>
                </x-button>
            @endauth
        </div>
    </div>

    <!-- Workflow Steps: How It Works -->
    <div class="my-12">
        <div class="text-center mb-8">
            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Alur Pemesanan Mudah & Cepat</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">4 langkah sederhana dari berkas digital hingga cetakan siap diambil</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="p-5 rounded-xl bg-white border border-slate-200">
                <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-sm mb-3">
                    1
                </div>
                <h3 class="text-sm font-semibold text-slate-900 mb-1">Unggah Berkas</h3>
                <p class="text-xs text-slate-500 leading-relaxed">Unggah file dokumen Anda dalam format PDF, DOCX, JPG, atau PNG (maksimal 20 MB per berkas).</p>
            </div>

            <div class="p-5 rounded-xl bg-white border border-slate-200">
                <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-sm mb-3">
                    2
                </div>
                <h3 class="text-sm font-semibold text-slate-900 mb-1">Pilih Opsi Cetak</h3>
                <p class="text-xs text-slate-500 leading-relaxed">Tentukan jenis kertas, warna/hitam putih, jilid, laminasi, dan jumlah salinan dengan kalkulasi harga transparan.</p>
            </div>

            <div class="p-5 rounded-xl bg-white border border-slate-200">
                <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-sm mb-3">
                    3
                </div>
                <h3 class="text-sm font-semibold text-slate-900 mb-1">Bayar Transfer / QRIS</h3>
                <p class="text-xs text-slate-500 leading-relaxed">Lakukan pembayaran via bank transfer atau QRIS, lalu unggah bukti transfer untuk diverifikasi petugas.</p>
            </div>

            <div class="p-5 rounded-xl bg-white border border-slate-200">
                <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-sm mb-3">
                    4
                </div>
                <h3 class="text-sm font-semibold text-slate-900 mb-1">Ambil Cetakan</h3>
                <p class="text-xs text-slate-500 leading-relaxed">Pantau status pesanan hingga selesai. Kunjungi toko dan tunjukkan nomor pesanan untuk pengambilan.</p>
            </div>
        </div>
    </div>

    <!-- Active Services Catalog -->
    <div class="my-12">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Daftar Layanan Percetakan</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">Harga transparan dan terstandar</p>
            </div>
            @auth
                @if (auth()->user()->isCustomer())
                    <x-button href="{{ route('customer.orders.create') }}" variant="outline" size="sm">
                        <span>Pesan Sekarang</span>
                    </x-button>
                @endif
            @endauth
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse ($services as $srv)
                <div class="p-5 rounded-xl bg-white border border-slate-200 flex flex-col justify-between hover:border-blue-300 transition-colors">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700 uppercase tracking-wider">
                                {{ $srv->category }}
                            </span>
                            <span class="text-xs text-slate-500">per {{ $srv->unit }}</span>
                        </div>
                        <h3 class="text-base font-bold text-slate-900 mb-1.5">{{ $srv->name }}</h3>
                        <p class="text-xs text-slate-600 leading-relaxed mb-4">{{ $srv->description }}</p>

                        @if ($srv->activeOptions->isNotEmpty())
                            <div class="pt-3 border-t border-slate-100 mb-4">
                                <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block mb-1.5">Opsi Tersedia:</span>
                                <div class="flex flex-wrap gap-1">
                                    @foreach ($srv->activeOptions->take(6) as $opt)
                                        <span class="text-[11px] px-2 py-0.5 bg-slate-50 border border-slate-200 rounded text-slate-700">
                                            {{ $opt->option_name }}
                                            @if ($opt->additional_price > 0)
                                                <span class="text-blue-600 font-medium">(+Rp {{ number_format($opt->additional_price, 0, ',', '.') }})</span>
                                            @endif
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            <span class="text-[10px] text-slate-400 block uppercase">Mulai Dari</span>
                            <span class="text-base font-bold text-blue-600">Rp {{ number_format($srv->base_price, 0, ',', '.') }}</span>
                        </div>
                        @auth
                            @if (auth()->user()->isCustomer())
                                <x-button href="{{ route('customer.orders.create', ['service_id' => $srv->id]) }}" variant="secondary" size="sm">
                                    Pilih
                                </x-button>
                            @endif
                        @else
                            <x-button href="{{ route('login') }}" variant="secondary" size="sm">
                                Pesan
                            </x-button>
                        @endauth
                    </div>
                </div>
            @empty
                <div class="col-span-full">
                    <x-empty-state title="Belum ada layanan aktif" description="Layanan percetakan akan segera ditambahkan." />
                </div>
            @endforelse
        </div>
    </div>
</x-layouts.app>

