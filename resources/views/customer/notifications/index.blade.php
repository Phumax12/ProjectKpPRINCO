<x-layouts.app title="Notifikasi Saya">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Notifikasi</h1>
            <p class="text-sm text-slate-500 mt-0.5">Pembaruan status pesanan dan verifikasi pembayaran Anda</p>
        </div>
        @if ($notifications->where('read_at', null)->isNotEmpty())
            <form method="POST" action="{{ route('customer.notifications.read_all') }}">
                @csrf
                <x-button type="submit" variant="secondary" size="sm">
                    Tandai Semua Sudah Dibaca
                </x-button>
            </form>
        @endif
    </div>

    @if ($notifications->isNotEmpty())
        <div class="bg-white rounded-xl border border-slate-200 divide-y divide-slate-100 overflow-hidden shadow-xs">
            @foreach ($notifications as $notif)
                <div class="p-4 flex items-start justify-between gap-4 {{ $notif->read_at ? 'bg-white' : 'bg-blue-50/50' }}">
                    <div class="flex items-start gap-3">
                        <div class="mt-0.5 w-8 h-8 rounded-full flex items-center justify-center shrink-0 {{ $notif->read_at ? 'bg-slate-100 text-slate-500' : 'bg-blue-100 text-blue-600' }}">
                            <x-icon name="bell" class="w-4 h-4" />
                        </div>
                        <div>
                            <h4 class="text-xs font-bold text-slate-900">{{ $notif->title }}</h4>
                            <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">{{ $notif->message }}</p>
                            <span class="text-[10px] text-slate-400 mt-1 block">{{ $notif->created_at->format('d/m/Y H:i') }} ({{ $notif->created_at->diffForHumans() }})</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        @if ($notif->link)
                            <a href="{{ route('customer.notifications.read', $notif) }}" class="px-3 py-1 text-xs font-semibold rounded bg-blue-50 text-blue-700 hover:bg-blue-100">
                                Buka
                            </a>
                        @elseif (!$notif->read_at)
                            <form method="POST" action="{{ route('customer.notifications.read', $notif) }}">
                                @csrf
                                <button type="submit" class="text-[11px] text-slate-500 hover:text-slate-800">
                                    Tandai dibaca
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        @if ($notifications->hasPages())
            <div class="mt-4">
                {{ $notifications->links() }}
            </div>
        @endif
    @else
        <x-empty-state
            icon="bell"
            title="Belum ada notifikasi"
            description="Semua pemberitahuan tentang pesanan Anda akan muncul di sini."
        />
    @endif
</x-layouts.app>

