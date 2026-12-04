<x-layouts.app title="Daftar Layanan Percetakan">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Katalog Layanan PRINT.CO</h1>
        <p class="text-sm text-slate-500 mt-1">Daftar tarif resmi layanan cetak, fotokopi, scan, jilid, dan finishing</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse ($services as $srv)
            <div class="p-5 rounded-xl bg-white border border-slate-200 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-700 uppercase tracking-wider">
                            {{ $srv->category }}
                        </span>
                        <span class="text-xs text-slate-500">per {{ $srv->unit }}</span>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">{{ $srv->name }}</h3>
                    <p class="text-xs text-slate-600 leading-relaxed mb-4">{{ $srv->description }}</p>

                    @if ($srv->activeOptions->isNotEmpty())
                        <div class="pt-3 border-t border-slate-100 mb-4">
                            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block mb-2">Pilihan & Opsi Tambahan:</span>
                            <div class="space-y-1.5">
                                @foreach ($srv->activeOptions as $opt)
                                    <div class="flex items-center justify-between text-xs py-1 px-2 rounded bg-slate-50 border border-slate-100">
                                        <span class="text-slate-700 font-medium">{{ $opt->option_name }}</span>
                                        <span class="text-slate-500">
                                            @if ($opt->additional_price > 0)
                                                +Rp {{ number_format($opt->additional_price, 0, ',', '.') }}
                                            @else
                                                Termasuk
                                            @endif
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-between mt-4">
                    <div>
                        <span class="text-[10px] text-slate-400 block uppercase">Harga Dasar</span>
                        <span class="text-lg font-bold text-blue-600">Rp {{ number_format($srv->base_price, 0, ',', '.') }}</span>
                    </div>
                    @auth
                        @if (auth()->user()->isCustomer())
                            <x-button href="{{ route('customer.orders.create', ['service_id' => $srv->id]) }}" variant="primary" size="sm">
                                Buat Pesanan
                            </x-button>
                        @endif
                    @else
                        <x-button href="{{ route('login') }}" variant="secondary" size="sm">
                            Masuk & Pesan
                        </x-button>
                    @endauth
                </div>
            </div>
        @empty
            <div class="col-span-full">
                <x-empty-state title="Belum ada layanan tersedia" description="Silakan hubungi administrator toko." />
            </div>
        @endforelse
    </div>
</x-layouts.app>

